<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;

    protected $primaryKey = 'job_id';
    protected $table = 'jobs';

    protected $fillable = [
        'title',
        'company',
        'description',
        'requirements',
        'location',
        'email',
        'deadline',
        'posted_by_admin_id',
    ];

    // Relasi Many-to-One dengan Admin
    public function postedByAdmin()
    {
        return $this->belongsTo(Admin::class, 'posted_by_admin_id', 'admin_id');
    }
}