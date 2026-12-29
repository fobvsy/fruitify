<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('education_articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('topic', 100);
            $table->text('excerpt')->nullable();
            $table->text('fruit_guide')->nullable();
            $table->text('nutrition_info')->nullable();
            $table->text('selection_tips')->nullable();
            $table->longText('content');
            $table->string('thumbnail')->nullable();
            $table->string('status', 30)->default('published');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'published_at']);
            $table->index('topic');
        });

        Schema::create('education_article_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('education_article_id')
                ->constrained('education_articles')
                ->cascadeOnDelete();
            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['education_article_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('education_article_product');
        Schema::dropIfExists('education_articles');
    }
};
