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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->date('transaction_date'); // renamed to avoid conflict
            $table->enum('type', ['osan tama', 'osan sai']);
            $table->string('category');
            $table->decimal('amount', 15, 2);
            $table->text('description')->nullable();
            // foreign key ke users
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            // foreign key ke laporan
            $table->foreignId('financialreport_id')->constrained('financial_reports')->cascadeOnDelete();
            $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
