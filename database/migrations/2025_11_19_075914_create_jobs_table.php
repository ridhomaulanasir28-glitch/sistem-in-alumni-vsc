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
        Schema::create('jobs', function (Blueprint $table) {
            $table->id('job_id');
            $table->string('title', 255);
            $table->string('company', 100);
            $table->text('description');
            $table->text('requirements')->nullable();
            $table->string('location', 100)->nullable();
            $table->string('email', 100)->nullable(); // Email kontak perusahaan
            $table->date('deadline')->nullable();
            $table->foreignId('posted_by_admin_id')->nullable()->constrained('admins', 'admin_id')->onDelete('set null')->onUpdate('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
