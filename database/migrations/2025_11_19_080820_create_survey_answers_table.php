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
        Schema::create('survey_answers', function (Blueprint $table) {
            $table->id('answer_id');
            $table->foreignId('response_id')->constrained('survey_responses', 'response_id')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('question_id')->constrained('survey_questions', 'question_id')->onDelete('cascade')->onUpdate('cascade');
            $table->text('answer_text')->nullable(); // Untuk jawaban tipe 'text'
            $table->foreignId('selected_option_id')->nullable()->constrained('survey_options', 'option_id')->onDelete('set null')->onUpdate('cascade'); // Untuk jawaban tipe 'radio', 'dropdown'
            $table->json('selected_options_json')->nullable(); // Untuk jawaban tipe 'checkbox' (array JSON dari option_id)
            $table->timestamps(); // Menambahkan timestamps untuk konsistensi
            $table->unique(['response_id', 'question_id']); // Satu jawaban per pertanyaan per respons
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('survey_answers');
    }
};
