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
        Schema::create('fellowships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author_id')->constrained(
                table: 'users',
                indexName: 'fellowship_author_id'
            );

            $table->date('date')->nullable();

            $table->foreignId('fellowship_type_id')
                ->constrained('fellowship_types')
                ->cascadeOnDelete();

            $table->string('theme');
            $table->string('bible_verse');

    // === BARU: relasi ke worship_roles ===
            $table->foreignId('preacher_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('mc_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('musician_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fellowships');
    }
};
