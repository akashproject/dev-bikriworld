<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Spatie\Backup\Events\BackupZipWasCreated;
use Exception;

class BackupRunSplit extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'backup:run-split 
                            {--filename= : The filename of the backup}
                            {--db-name=* : Only backup the given databases}
                            {--only-to-disk= : Only backup to this disk}
                            {--disable-notifications : Do not send notifications}
                            {--timeout= : Timeout in seconds}
                            {--tries= : Number of attempts}
                            {--chunk-size=100 : Maximum size of each split file in MB}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Take database backup and break it into multiple zip files of maximum size';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting database backup with split zip...');

        $chunkSizeMb = (int) $this->option('chunk-size');
        if ($chunkSizeMb <= 0) {
            $this->error('Chunk size must be a positive integer.');
            return Command::FAILURE;
        }
        $chunkSizeBytes = $chunkSizeMb * 1024 * 1024;

        // Retrieve original disks from config
        $originalDisks = config('backup.backup.destination.disks');
        if ($this->option('only-to-disk')) {
            $originalDisks = [$this->option('only-to-disk')];
        }

        // Set destination disk to 'local' temporarily so the unsplit zip is written locally first
        config(['backup.backup.destination.disks' => ['local']]);

        $zipFilename = null;
        // Listen to the BackupZipWasCreated event to get the file name
        Event::listen(BackupZipWasCreated::class, function (BackupZipWasCreated $event) use (&$zipFilename) {
            $zipFilename = basename($event->pathToZip);
        });

        // Run the spatie backup command
        $backupOptions = [
            '--only-db' => true,
        ];

        if ($this->option('filename')) {
            $backupOptions['--filename'] = $this->option('filename');
        }
        if ($this->option('db-name')) {
            $backupOptions['--db-name'] = $this->option('db-name');
        }
        if ($this->option('disable-notifications')) {
            $backupOptions['--disable-notifications'] = true;
        }
        if ($this->option('timeout')) {
            $backupOptions['--timeout'] = $this->option('timeout');
        }
        if ($this->option('tries')) {
            $backupOptions['--tries'] = $this->option('tries');
        }

        $this->info('Running Spatie database backup...');
        $exitCode = Artisan::call('backup:run', $backupOptions);

        if ($exitCode !== 0 || !$zipFilename) {
            $this->error('Spatie backup command failed or did not generate a ZIP archive.');
            return Command::FAILURE;
        }

        $backupName = config('backup.backup.name');
        $localDisk = Storage::disk('local');
        $unsplitZipPath = $localDisk->path("{$backupName}/{$zipFilename}");

        if (!file_exists($unsplitZipPath)) {
            $this->error("Unsplit ZIP file not found at: {$unsplitZipPath}");
            return Command::FAILURE;
        }

        $fileSize = filesize($unsplitZipPath);
        $this->info("Backup ZIP file created successfully. Size: " . number_format($fileSize / 1024 / 1024, 2) . " MB");

        $splitFilePaths = [];

        if ($fileSize > $chunkSizeBytes) {
            $this->info("File size exceeds {$chunkSizeMb} MB. Splitting ZIP file...");

            $fileHandle = fopen($unsplitZipPath, 'rb');
            if (!$fileHandle) {
                $this->error('Failed to open unsplit ZIP file.');
                return Command::FAILURE;
            }

            $partNumber = 1;
            while (!feof($fileHandle)) {
                $chunk = fread($fileHandle, $chunkSizeBytes);
                if ($chunk === '' || $chunk === false) {
                    break;
                }

                $partName = "{$zipFilename}.part" . str_pad($partNumber, 3, '0', STR_PAD_LEFT);
                $partLocalPath = $localDisk->path("{$backupName}/{$partName}");

                // Ensure directory exists
                @mkdir(dirname($partLocalPath), 0755, true);

                if (file_put_contents($partLocalPath, $chunk) === false) {
                    $this->error("Failed to write split part: {$partName}");
                    fclose($fileHandle);
                    return Command::FAILURE;
                }

                $splitFilePaths[] = [
                    'partName' => $partName,
                    'localPath' => $partLocalPath,
                ];
                $this->info("Created chunk: {$partName}");
                $partNumber++;
            }
            fclose($fileHandle);
        } else {
            $this->info("File size is within limits. No split needed.");
        }

        // Upload to destination disks
        foreach ($originalDisks as $targetDisk) {
            if ($targetDisk === 'local') {
                // If local disk was in original, it is already on local disk
                continue;
            }

            $this->info("Uploading backup to disk: {$targetDisk}");
            $destDisk = Storage::disk($targetDisk);

            try {
                if (count($splitFilePaths) > 0) {
                    foreach ($splitFilePaths as $part) {
                        $this->info("Uploading part: {$part['partName']}");
                        $stream = fopen($part['localPath'], 'r');
                        $destDisk->putStream("{$backupName}/{$part['partName']}", $stream);
                        fclose($stream);
                    }
                } else {
                    $this->info("Uploading file: {$zipFilename}");
                    $stream = fopen($unsplitZipPath, 'r');
                    $destDisk->putStream("{$backupName}/{$zipFilename}", $stream);
                    fclose($stream);
                }
            } catch (Exception $e) {
                $this->error("Failed to upload to disk {$targetDisk}: " . $e->getMessage());
                // Continue to try other disks
            }
        }

        // Cleanup local disk
        if (count($splitFilePaths) > 0) {
            // Delete original unsplit zip file from local disk
            $localDisk->delete("{$backupName}/{$zipFilename}");

            // If local was NOT in the original target disks, delete the split files too
            if (!in_array('local', $originalDisks)) {
                foreach ($splitFilePaths as $part) {
                    $localDisk->delete("{$backupName}/{$part['partName']}");
                }
                $this->info("Cleaned up split parts from local disk.");
            }
        } else {
            // If local was NOT in the original target disks, delete the unsplit zip
            if (!in_array('local', $originalDisks)) {
                $localDisk->delete("{$backupName}/{$zipFilename}");
                $this->info("Cleaned up unsplit zip from local disk.");
            }
        }

        $this->info('Database backup split process completed successfully!');
        return Command::SUCCESS;
    }
}
