<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $primaryKey = 'event_id';
    protected $table = 'events';

    protected $fillable = [
        'title',
        'description',
        'date',
        'time',
        'location',
        'status',
        'created_by_admin_id',
    ];

    // Relasi Many-to-One dengan Admin
    public function createdByAdmin()
    {
        return $this->belongsTo(Admin::class, 'created_by_admin_id', 'admin_id');
    }

    // Relasi Many-to-Many dengan Alumni melalui Registrasi
    public function alumnis()
    {
        return $this->belongsToMany(Alumni::class, 'registrations', 'event_id', 'alumni_id')
                    ->using(Registration::class)
                    ->withPivot('status', 'created_at', 'updated_at');
    }

    // Relasi One-to-Many dengan Registrasi (sebagai pivot)
    public function registrations()
    {
        return $this->hasMany(Registration::class, 'event_id', 'event_id');
    }
}