<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;

    protected $primaryKey = 'admin_id';
    protected $table = 'admins';

    protected $fillable = [
        'user_id',
        'full_name',
        'email',
        'phone_number',
    ];

    // Relasi One-to-One terbalik dengan User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    // Relasi One-to-Many dengan Job
    public function jobs()
    {
        return $this->hasMany(Job::class, 'posted_by_admin_id', 'admin_id');
    }

    // Relasi One-to-Many dengan News
    public function news()
    {
        return $this->hasMany(News::class, 'published_by_admin_id', 'admin_id');
    }

    // Relasi One-to-Many dengan Event
    public function events()
    {
        return $this->hasMany(Event::class, 'created_by_admin_id', 'admin_id');
    }

    // Relasi One-to-Many dengan SurveyAlumni
    public function surveys()
    {
        return $this->hasMany(SurveyAlumni::class, 'admin_id', 'admin_id');
    }
}