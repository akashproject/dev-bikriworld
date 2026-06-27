<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Exception;

class BackupCleanSplit extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'backup:clean-split 
                            {--only-to-disk= : Only clean up backups on this disk}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up old split backups from destination disks based on retention policy';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting database backup cleanup for split zips...');

        // 1. Run standard Spatie backup clean command first for non-split backups
        $this->info('Running Spatie backup:clean...');
        $cleanOptions = [];
        if ($this->option('only-to-disk')) {
            $cleanOptions['--only-to-disk'] = $this->option('only-to-disk');
        }
        Artisan::call('backup:clean', $cleanOptions);

        // 2. Perform custom cleanup of split zip files
        $disks = config('backup.backup.destination.disks');
        if ($this->option('only-to-disk')) {
            $disks = [$this->option('only-to-disk')];
        }

        $backupName = config('backup.backup.name');

        foreach ($disks as $diskName) {
            $this->info("Cleaning up split backups on disk: {$diskName}");
            try {
                $this->cleanDisk($diskName, $backupName);
            } catch (Exception $e) {
                $this->error("Failed to clean disk {$diskName}: " . $e->getMessage());
            }
        }

        $this->info('Cleanup process completed successfully!');
        return Command::SUCCESS;
    }

    /**
     * Clean up a specific storage disk.
     *
     * @param string $diskName
     * @param string $backupName
     * @return void
     */
    protected function cleanDisk(string $diskName, string $backupName)
    {
        $disk = Storage::disk($diskName);
        
        if (!$disk->exists($backupName)) {
            $this->info("Backup directory {$backupName} does not exist on disk {$diskName}. Skipping.");
            return;
        }

        $files = $disk->allFiles($backupName);
        $groupedFiles = [];

        // Match files ending in .zip.partXXX or .zip
        // Pattern: /^(.*-)?(\d{4}-\d{2}-\d{2}-\d{2}-\d{2}-\d{2})\.zip(\.part\d+)?$/
        foreach ($files as $file) {
            $filename = basename($file);
            if (preg_match('/^(.*-)?(\d{4}-\d{2}-\d{2}-\d{2}-\d{2}-\d{2})\.zip(\.part\d+)?$/', $filename, $matches)) {
                $timestamp = $matches[2];
                $prefix = $matches[1] ?? '';
                $baseName = $prefix . $timestamp . '.zip';
                
                if (!isset($groupedFiles[$baseName])) {
                    $groupedFiles[$baseName] = [
                        'timestamp' => $timestamp,
                        'baseName' => $baseName,
                        'files' => [],
                        'size' => 0,
                        'lastModified' => 0,
                    ];
                }
                
                $groupedFiles[$baseName]['files'][] = $file;
                
                try {
                    $groupedFiles[$baseName]['size'] += $disk->size($file);
                } catch (Exception) {
                    // fall back or ignore
                }
                
                try {
                    $mtime = $disk->lastModified($file);
                    if ($mtime > $groupedFiles[$baseName]['lastModified']) {
                        $groupedFiles[$baseName]['lastModified'] = $mtime;
                    }
                } catch (Exception) {
                    // ignore
                }
            }
        }

        if (empty($groupedFiles)) {
            $this->info("No split backup files found on disk: {$diskName}");
            return;
        }

        $backups = collect($groupedFiles)->map(function ($data) {
            try {
                $date = Carbon::createFromFormat('Y-m-d-H-i-s', $data['timestamp']);
            } catch (Exception) {
                $date = Carbon::createFromTimestamp($data['lastModified']);
            }
            
            return (object) [
                'baseName' => $data['baseName'],
                'date' => $date,
                'files' => $data['files'],
                'size' => $data['size'],
                'exists' => true,
            ];
        })->sortByDesc('date')->values();

        // 1. Don't ever delete the newest backup
        $newestBackup = $backups->shift();
        $this->info("Keeping newest backup: {$newestBackup->baseName} (" . number_format($newestBackup->size / 1024 / 1024, 2) . " MB)");

        if ($backups->isEmpty()) {
            $this->info("No older backups to clean.");
            return;
        }

        // Get retention configs from backup.php
        $config = config('backup.cleanup.default_strategy');
        $keepAllDays = $config['keep_all_backups_for_days'] ?? 7;
        $keepDailyDays = $config['keep_daily_backups_for_days'] ?? 16;
        $keepWeeklyWeeks = $config['keep_weekly_backups_for_weeks'] ?? 8;
        $keepMonthlyMonths = $config['keep_monthly_backups_for_months'] ?? 4;
        $keepYearlyYears = $config['keep_yearly_backups_for_years'] ?? 2;
        $maxStorageMb = $config['delete_oldest_backups_when_using_more_megabytes_than'] ?? null;

        $now = Carbon::now();
        
        $dailyPeriodStart = $now->copy()->subDays($keepAllDays);
        $dailyPeriodEnd = $dailyPeriodStart->copy()->subDays($keepDailyDays);
        
        $weeklyPeriodStart = $dailyPeriodEnd->copy();
        $weeklyPeriodEnd = $weeklyPeriodStart->copy()->subWeeks($keepWeeklyWeeks);
        
        $monthlyPeriodStart = $weeklyPeriodEnd->copy();
        $monthlyPeriodEnd = $monthlyPeriodStart->copy()->subMonths($keepMonthlyMonths);
        
        $yearlyPeriodStart = $monthlyPeriodEnd->copy();
        $yearlyPeriodEnd = $yearlyPeriodStart->copy()->subYears($keepYearlyYears);

        // Helper to check if a backup belongs to a period
        $inPeriod = function ($date, $start, $end) {
            return $date->between($start, $end);
        };

        // Filter backups into periods
        $dailyBackups = $backups->filter(fn ($b) => $inPeriod($b->date, $dailyPeriodStart, $dailyPeriodEnd));
        $weeklyBackups = $backups->filter(fn ($b) => $inPeriod($b->date, $dailyPeriodEnd, $weeklyPeriodEnd));
        $monthlyBackups = $backups->filter(fn ($b) => $inPeriod($b->date, $weeklyPeriodEnd, $monthlyPeriodEnd));
        $yearlyBackups = $backups->filter(fn ($b) => $inPeriod($b->date, $monthlyPeriodEnd, $yearlyPeriodEnd));

        $toDelete = collect();

        // Thinning logic
        $thinPeriod = function ($periodBackups, $dateFormat) use (&$toDelete) {
            $grouped = $periodBackups->groupBy(fn ($b) => $b->date->format($dateFormat));
            foreach ($grouped as $group) {
                $sortedGroup = $group->sortByDesc('date');
                // Keep the newest backup in this thinned interval
                $sortedGroup->shift();
                // Add the rest to the deletion list
                foreach ($sortedGroup as $b) {
                    $toDelete->push($b);
                }
            }
        };

        $thinPeriod($dailyBackups, 'Ymd');
        $thinPeriod($weeklyBackups, 'YW');
        $thinPeriod($monthlyBackups, 'Ym');
        $thinPeriod($yearlyBackups, 'Y');

        // Backups older than the yearly period end
        $olderThanYearly = $backups->filter(fn ($b) => $b->date->lt($yearlyPeriodEnd));
        foreach ($olderThanYearly as $b) {
            $toDelete->push($b);
        }

        // Delete thinned out backups
        foreach ($toDelete as $backup) {
            foreach ($backup->files as $file) {
                $disk->delete($file);
            }
            $backup->exists = false;
            $this->info("Deleted thinned-out split backup: {$backup->baseName}");
        }

        // 3. Storage size check
        $remainingBackups = $backups->filter(fn ($b) => $b->exists);

        if ($maxStorageMb !== null) {
            $maxStorageBytes = $maxStorageMb * 1024 * 1024;
            $totalSize = $newestBackup->size + $remainingBackups->sum('size');
            
            // Delete oldest remaining backups first
            $oldestFirst = $remainingBackups->sortBy('date');
            
            foreach ($oldestFirst as $backup) {
                if ($totalSize <= $maxStorageBytes) {
                    break;
                }
                
                foreach ($backup->files as $file) {
                    $disk->delete($file);
                }
                $totalSize -= $backup->size;
                $this->info("Deleted backup exceeding storage limit: {$backup->baseName}");
            }
        }
    }
}
