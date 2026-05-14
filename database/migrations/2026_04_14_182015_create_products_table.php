<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->string('sku',100)->unique();
            $table->json('tags')->nullable();
            $table->string('title')->nullable();
            $table->string('slug');
            $table->text('excerpt')->nullable();
            $table->text('description')->nullable();
            $table->text('specification')->nullable();
            $table->integer('mrp')->default(0);
            $table->string('featured_image')->nullable();
            $table->integer('review_count')->default(0);
            $table->decimal('rating',3,2)->default(0.00);
            $table->json('faqs')->nullable();
            $table->string('template',100)->default('default-template');
            $table->text('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('schema')->nullable();
            $table->string('robots',150)->default('index, follow');           
            $table->string('utm_campaign',100)->default('Google-Organic');
            $table->string('utm_source',100)->default('SEO');
            $table->string('lead_type',100)->default('DM');
            $table->enum('status', ['0', '1'])->default('1');
            $table->enum('enable_otp', ['0', '1'])->default('1');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
