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
        Schema::create('survey_questions', function (Blueprint $table) {
             $table->id('question_id');
            $table->foreignId('survey_id')->constrained('survey_alumnis', 'survey_id')->onDelete('cascade')->onUpdate('cascade');
            $table->text('question_text');
            $table->enum('question_type', ['text', 'radio', 'checkbox', 'dropdown']);
            $table->integer('order_number');
            $table->timestamps(); // Menambahkan timestamps untuk konsistensi
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('survey_questions');
    }
};
