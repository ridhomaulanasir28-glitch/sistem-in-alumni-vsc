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
        Schema::create('users', function (Blueprint $table) {
             $table->id('user_id'); // Menggunakan id() untuk AUTO_INCREMENT PRIMARY KEY
            $table->string('username', 50)->unique();
            $table->string('password'); // Simpan hash password
            $table->enum('user_type', ['admin', 'alumni']);
            $table->rememberToken(); // Untuk fitur "ingat saya"
            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
