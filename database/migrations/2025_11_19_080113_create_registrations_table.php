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
        Schema::create('registrations', function (Blueprint $table) {
            $table->id('registration_id');
            $table->foreignId('event_id')->constrained('events', 'event_id')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('alumni_id')->constrained('alumnis', 'alumni_id')->onDelete('cascade')->onUpdate('cascade');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending'); // Opsional
            $table->timestamps();
            $table->unique(['event_id', 'alumni_id']); // Pastikan satu alumni hanya bisa daftar sekali per event
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
