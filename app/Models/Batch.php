<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    use HasFactory;

    protected $primaryKey = 'batch_id';
    protected $table = 'batches';

    protected $fillable = [
        'batch_year',
    ];

    // Relasi One-to-Many dengan Alumni
    public function alumnis()
    {
        return $this->hasMany(Alumni::class, 'batch_id', 'batch_id');
    }
}