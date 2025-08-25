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
        Schema::create('financial_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('financial_report_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->integer('attendance')->nullable();
            $table->foreignId('worship_type_id')->nullable()->constrained('worship_types')->onDelete('set null');
            $table->foreignId('fellowship_type_id')->nullable()->constrained('fellowship_types')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('financial_events');
    }
};
