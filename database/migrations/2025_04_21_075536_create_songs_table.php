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
        Schema::create('songs', function (Blueprint $table) {
            $table->id();
            $table->string('title', 30);                    
            $table->string('slug', 40)->unique();
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('categorysong_id')->constrained('category_songs')->cascadeOnDelete();
            $table->string('image_cover', 100)->nullable();
            $table->text('body');
            $table->year('year')->nullable();
            $table->string('youtube_embed', 100)->nullable();
            $table->enum('status', ['draft','published','archived'])->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('songs');
    }
};
