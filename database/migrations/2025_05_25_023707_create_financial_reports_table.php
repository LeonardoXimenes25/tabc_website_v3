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
        Schema::create('financial_reports', function (Blueprint $table) {
            $table->id();
             $table->text('description');
            $table->date('start_date'); // Tanggal awal minggu
            $table->date('end_date');   // Tanggal akhir minggu

            // Status alur: draft -> submitted -> approved -> published
            $table->enum('status', ['draft', 'submitted', 'approved', 'published', 'archived'])->default('draft');

            // Waktu disetujui dan dicetak
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('published_at')->nullable();

            // Relasi user
            $table->foreignId('author_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('financial_reports');
    }
};
