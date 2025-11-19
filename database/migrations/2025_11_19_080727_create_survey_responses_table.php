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
        Schema::create('survey_responses', function (Blueprint $table) {
            $table->id('response_id');
            $table->foreignId('survey_id')->constrained('survey_alumnis', 'survey_id')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('alumni_id')->constrained('alumnis', 'alumni_id')->onDelete('cascade')->onUpdate('cascade');
            $table->timestamps(); // submitted_at menjadi created_at
            $table->unique(['survey_id', 'alumni_id']); // Satu alumni hanya bisa mengisi satu survey sekali
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('survey_responses');
    }
};
