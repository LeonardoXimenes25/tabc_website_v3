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
        Schema::create('song_comments', function (Blueprint $table) {
            $table->id();
             $table->foreignId('author_id')->constrained(
                table: 'users',
                indexName: 'songcomment_author_id'
            );
            $table->foreignId('song_id')->constrained(
                table: 'songs',
                indexName: 'comment_song_id'
            );
            $table->foreignId('parent_id')->nullable()->constrained(
                table: 'song_comments',
                indexName: 'commentsong_parent_id'
            );
            $table->text('body');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('song_comments');
    }
};
