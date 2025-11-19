<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Major extends Model
{
    use HasFactory;

    protected $primaryKey = 'major_id';
    protected $table = 'majors';

    protected $fillable = [
        'major_name',
    ];

    // Relasi One-to-Many dengan Alumni
    public function alumnis()
    {
        return $this->hasMany(Alumni::class, 'major_id', 'major_id');
    }
}