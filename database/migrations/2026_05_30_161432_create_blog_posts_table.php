<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();

            $table->string('title');

            $table->string('slug')->nullable()->unique();

            $table->string('featured_image')->nullable();

            $table->text('excerpt')->nullable();

            $table->longText('content');

            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();

            $table->boolean('status')->default(0);

            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blog_posts');
    }
};
