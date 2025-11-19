<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyResponse extends Model
{
    use HasFactory;

    protected $primaryKey = 'response_id';
    protected $table = 'survey_responses';

    protected $fillable = [
        'survey_id',
        'alumni_id',
    ];

    // Relasi Many-to-One dengan SurveyAlumni
    public function survey()
    {
        return $this->belongsTo(SurveyAlumni::class, 'survey_id', 'survey_id');
    }

    // Relasi Many-to-One dengan Alumni
    public function alumni()
    {
        return $this->belongsTo(Alumni::class, 'alumni_id', 'alumni_id');
    }

    // Relasi One-to-Many dengan SurveyAnswer
    public function answers()
    {
        return $this->hasMany(SurveyAnswer::class, 'response_id', 'response_id');
    }
}