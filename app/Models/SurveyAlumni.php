<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyAlumni extends Model
{
    use HasFactory;

    protected $primaryKey = 'survey_id';
    protected $table = 'survey_alumni'; // Perhatikan nama tabel di sini

    protected $fillable = [
        'title',
        'description',
        'admin_id',
    ];

    // Relasi Many-to-One dengan Admin
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'admin_id');
    }

    // Relasi One-to-Many dengan SurveyQuestion
    public function questions()
    {
        return $this->hasMany(SurveyQuestion::class, 'survey_id', 'survey_id');
    }

    // Relasi One-to-Many dengan SurveyResponse
    public function responses()
    {
        return $this->hasMany(SurveyResponse::class, 'survey_id', 'survey_id');
    }
}