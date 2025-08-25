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
        Schema::create('worships', function (Blueprint $table) {
            $table->id(); 
            $table->foreignId('author_id')->constrained('users')->index('worship_author_id');
            $table->foreignId('worship_type_id')->constrained('worship_types')->onDelete('cascade');
            $table->date('date')->nullable();
            $table->string('theme');         // Judul Ibadah
            $table->string('bible_verse');   // Nats

            // Foreign keys ke users untuk setiap role, nullable jika opsional
            $table->foreignId('preacher_id')->nullable()->constrained('users');
            $table->foreignId('liturgist_id')->nullable()->constrained('users');
            $table->foreignId('singer_id')->nullable()->constrained('users');
            $table->foreignId('musician_id')->nullable()->constrained('users');
            $table->foreignId('greeter_id')->nullable()->constrained('users');
            $table->foreignId('collector_id')->nullable()->constrained('users');
            $table->foreignId('offering_prayer_id')->nullable()->constrained('users');
            $table->foreignId('lcd_operator_id')->nullable()->constrained('users');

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
        Schema::dropIfExists('worships');
    }
};
