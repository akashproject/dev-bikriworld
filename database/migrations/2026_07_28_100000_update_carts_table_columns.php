<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            if (!Schema::hasColumn('carts', 'session_id')) {
                $table->string('session_id')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('carts', 'variant_id')) {
                $table->integer('variant_id')->nullable()->after('product_id');
            }
            if (!Schema::hasColumn('carts', 'discount')) {
                $table->decimal('discount', 10, 2)->default(0)->after('price');
            }
            if (!Schema::hasColumn('carts', 'options')) {
                $table->json('options')->nullable()->after('discount');
            }
            if (!Schema::hasColumn('carts', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        // Make user_id nullable using raw SQL for MySQL compatibility
        try {
            DB::statement('ALTER TABLE carts MODIFY user_id BIGINT UNSIGNED NULL;');
        } catch (\Exception $e) {
            // Fallback if alter fails or already modified
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            if (Schema::hasColumn('carts', 'session_id')) {
                $table->dropColumn('session_id');
            }
            if (Schema::hasColumn('carts', 'variant_id')) {
                $table->dropColumn('variant_id');
            }
            if (Schema::hasColumn('carts', 'discount')) {
                $table->dropColumn('discount');
            }
            if (Schema::hasColumn('carts', 'options')) {
                $table->dropColumn('options');
            }
            if (Schema::hasColumn('carts', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};
