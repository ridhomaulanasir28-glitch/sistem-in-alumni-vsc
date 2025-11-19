<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot; // Penting untuk model pivot

class Registration extends Pivot // Gunakan Pivot jika ini hanya tabel penghubung
{
    use HasFactory;

    protected $primaryKey = 'registration_id';
    protected $table = 'registrations';

    protected $fillable = [
        'event_id',
        'alumni_id',
        'status',
    ];

    // Relasi Many-to-One dengan Event
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id', 'event_id');
    }

    // Relasi Many-to-One dengan Alumni
    public function alumni()
    {
        return $this->belongsTo(Alumni::class, 'alumni_id', 'alumni_id');
    }
}