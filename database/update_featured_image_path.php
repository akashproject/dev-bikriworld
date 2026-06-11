<?php

// Bootstrap Laravel
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Starting featured_image path update...\n";

try {
    $affected = DB::table('items')
        ->where('featured_image', 'like', 'public/product/%')
        ->orWhere('featured_image', 'like', '/public/product/%')
        ->update([
            'featured_image' => DB::raw("
                CASE 
                    WHEN featured_image LIKE 'public/product/%' THEN REPLACE(featured_image, 'public/product/', 'public/item/')
                    WHEN featured_image LIKE '/public/product/%' THEN REPLACE(featured_image, '/public/product/', '/public/item/')
                    ELSE featured_image
                END
            ")
        ]);

    echo "Successfully updated {$affected} items' featured_image paths.\n";
} catch (\Exception $e) {
    echo "Error updating paths: " . $e->getMessage() . "\n";
}
