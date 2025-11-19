<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyOption extends Model
{
    use HasFactory;

    protected $primaryKey = 'option_id';
    protected $table = 'survey_options';

    protected $fillable = [
        'question_id',
        'option_text',
    ];

    // Relasi Many-to-One dengan SurveyQuestion
    public function question()
    {
        return $this->belongsTo(SurveyQuestion::class, 'question_id', 'question_id');
    }

    // Relasi One-to-Many dengan SurveyAnswer (untuk selected_option_id)
    public function surveyAnswers()
    {
        return $this->hasMany(SurveyAnswer::class, 'selected_option_id', 'option_id');
    }
}