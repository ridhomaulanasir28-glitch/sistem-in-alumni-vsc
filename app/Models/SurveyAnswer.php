<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyAnswer extends Model
{
    use HasFactory;

    protected $primaryKey = 'answer_id';
    protected $table = 'survey_answers';

    protected $fillable = [
        'response_id',
        'question_id',
        'answer_text',
        'selected_option_id',
        'selected_options_json',
    ];

    protected $casts = [
        'selected_options_json' => 'array', // Otomatis cast JSON ke array PHP
    ];

    // Relasi Many-to-One dengan SurveyResponse
    public function response()
    {
        return $this->belongsTo(SurveyResponse::class, 'response_id', 'response_id');
    }

    // Relasi Many-to-One dengan SurveyQuestion
    public function question()
    {
        return $this->belongsTo(SurveyQuestion::class, 'question_id', 'question_id');
    }

    // Relasi Many-to-One dengan SurveyOption (untuk jawaban tunggal)
    public function selectedOption()
    {
        return $this->belongsTo(SurveyOption::class, 'selected_option_id', 'option_id');
    }
}