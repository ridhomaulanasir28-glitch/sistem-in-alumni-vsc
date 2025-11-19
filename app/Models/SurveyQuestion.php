<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyQuestion extends Model
{
    use HasFactory;

    protected $primaryKey = 'question_id';
    protected $table = 'survey_questions';

    protected $fillable = [
        'survey_id',
        'question_text',
        'question_type',
        'order_number',
    ];

    // Relasi Many-to-One dengan SurveyAlumni
    public function survey()
    {
        return $this->belongsTo(SurveyAlumni::class, 'survey_id', 'survey_id');
    }

    // Relasi One-to-Many dengan SurveyOption
    public function options()
    {
        return $this->hasMany(SurveyOption::class, 'question_id', 'question_id');
    }

    // Relasi One-to-Many dengan SurveyAnswer
    public function answers()
    {
        return $this->hasMany(SurveyAnswer::class, 'question_id', 'question_id');
    }
}