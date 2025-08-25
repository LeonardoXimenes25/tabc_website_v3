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
        Schema::create('user_worship_role', function (Blueprint $table) {
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('worship_role_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->primary(['author_id', 'worship_role_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_worship_role');
    }
};
