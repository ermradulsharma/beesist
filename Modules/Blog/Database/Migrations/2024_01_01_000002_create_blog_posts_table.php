<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('blog_posts', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->unsignedBigInteger('category_id');
            $blueprint->unsignedBigInteger('author_id');
            $blueprint->string('title');
            $blueprint->string('slug')->unique();
            $blueprint->longText('content');
            $blueprint->string('featured_image')->nullable();
            $blueprint->string('meta_title')->nullable();
            $blueprint->text('meta_description')->nullable();
            $blueprint->enum('status', ['published', 'draft', 'scheduled'])->default('draft');
            $blueprint->timestamp('published_at')->nullable();
            $blueprint->timestamps();

            $blueprint->foreign('category_id')->references('id')->on('blog_categories')->onDelete('cascade');
            $blueprint->foreign('author_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('blog_posts');
    }
};
