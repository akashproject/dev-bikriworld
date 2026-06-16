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
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        Schema::table('variations', function (Blueprint $table) {
            // Safely drop foreign key only if it exists
            $foreignKeys = collect(DB::select("
                SELECT CONSTRAINT_NAME 
                FROM information_schema.TABLE_CONSTRAINTS 
                WHERE TABLE_SCHEMA = DATABASE() 
                AND TABLE_NAME = 'variations' 
                AND CONSTRAINT_TYPE = 'FOREIGN KEY'
            "))->pluck('CONSTRAINT_NAME')->toArray();

            if (in_array('variations_configuration_id_foreign', $foreignKeys)) {
                $table->dropForeign('variations_configuration_id_foreign');
            }

            // Safely rename column if old name still exists
            if (Schema::hasColumn('variations', 'configuration_id')) {
                $table->renameColumn('configuration_id', 'attribute_id');
            }

            // Add new foreign key only if not already exists
            if (!in_array('variations_attribute_id_foreign', $foreignKeys)) {
                $table->foreign('attribute_id')
                      ->references('id')
                      ->on('attributes')
                      ->onDelete('cascade');
            }
        });

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        Schema::table('variations', function (Blueprint $table) {
            $foreignKeys = collect(DB::select("
                SELECT CONSTRAINT_NAME 
                FROM information_schema.TABLE_CONSTRAINTS 
                WHERE TABLE_SCHEMA = DATABASE() 
                AND TABLE_NAME = 'variations' 
                AND CONSTRAINT_TYPE = 'FOREIGN KEY'
            "))->pluck('CONSTRAINT_NAME')->toArray();

            if (in_array('variations_attribute_id_foreign', $foreignKeys)) {
                $table->dropForeign('variations_attribute_id_foreign');
            }

            if (Schema::hasColumn('variations', 'attribute_id')) {
                $table->renameColumn('attribute_id', 'configuration_id');
            }

            if (!in_array('variations_configuration_id_foreign', $foreignKeys)) {
                $table->foreign('configuration_id')
                      ->references('id')
                      ->on('configurations')
                      ->onDelete('cascade');
            }
        });

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
};
