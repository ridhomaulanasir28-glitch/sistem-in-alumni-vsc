<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    use HasFactory;

    protected $primaryKey = 'alumni_id';
    protected $table = 'alumnis';

    protected $fillable = [
        'user_id',
        'full_name',
        'nim',
        'graduation_year',
        'major_id',
        'batch_id',
        'email',
        'phone_number',
        'address',
        'bio',
        'profile_picture_url',
    ];

    // Relasi One-to-One terbalik dengan User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    // Relasi Many-to-One dengan Major
    public function major()
    {
        return $this->belongsTo(Major::class, 'major_id', 'major_id');
    }

    // Relasi Many-to-One dengan Batch
    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id', 'batch_id');
    }

    // Relasi Many-to-Many dengan Event melalui Registrasi
    public function events()
    {
        return $this->belongsToMany(Event::class, 'registrations', 'alumni_id', 'event_id')
                    ->using(Registration::class) // Jika Anda memiliki model pivot
                    ->withPivot('status', 'created_at', 'updated_at'); // Kolom tambahan di tabel pivot
    }

    // Relasi One-to-Many dengan Registrasi (sebagai pivot)
    public function registrations()
    {
        return $this->hasMany(Registration::class, 'alumni_id', 'alumni_id');
    }

    // Relasi One-to-Many dengan SurveyResponse
    public function surveyResponses()
    {
        return $this->hasMany(SurveyResponse::class, 'alumni_id', 'alumni_id');
    }
}