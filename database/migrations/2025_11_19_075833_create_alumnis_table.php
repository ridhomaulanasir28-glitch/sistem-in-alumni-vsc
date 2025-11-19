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
        Schema::create('alumnis', function (Blueprint $table) {
            $table->id('alumni_id');
            $table->foreignId('user_id')->unique()->constrained('users', 'user_id')->onDelete('cascade')->onUpdate('cascade');
            $table->string('full_name', 100);
            $table->string('nim', 20)->unique()->nullable(); // Nomor Induk Mahasiswa/Siswa
            $table->year('graduation_year')->nullable();
            $table->foreignId('major_id')->nullable()->constrained('majors', 'major_id')->onDelete('set null')->onUpdate('cascade');
            $table->foreignId('batch_id')->nullable()->constrained('batches', 'batch_id')->onDelete('set null')->onUpdate('cascade');
            $table->string('email', 100)->unique();
            $table->string('phone_number', 20)->nullable();
            $table->text('address')->nullable();
            $table->text('bio')->nullable();
            $table->string('profile_picture_url', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumnis');
    }
};
