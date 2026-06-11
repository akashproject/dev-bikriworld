<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('items')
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
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('items')
            ->where('featured_image', 'like', 'public/item/%')
            ->orWhere('featured_image', 'like', '/public/item/%')
            ->update([
                'featured_image' => DB::raw("
                    CASE 
                        WHEN featured_image LIKE 'public/item/%' THEN REPLACE(featured_image, 'public/item/', 'public/product/')
                        WHEN featured_image LIKE '/public/item/%' THEN REPLACE(featured_image, '/public/item/', '/public/product/')
                        ELSE featured_image
                    END
                ")
            ]);
    }
};
