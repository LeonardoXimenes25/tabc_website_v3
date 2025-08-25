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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();

            // Relasi ke users pakai author_id (sesuai permintaanmu)
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
             
            // Data profil (semua nullable biar user bebas isi)
            $table->string('full_name', 50)->nullable();
            $table->string('phone', 15)->nullable();
            $table->string('address', 50)->nullable();
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['M', 'F'])->default('M');
            $table->string('photo', 100)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
