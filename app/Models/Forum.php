<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Forum extends Model
{
    use HasFactory;

    protected $primaryKey = 'forum_id';
    protected $table = 'forums';

    protected $fillable = [
        'title',
        'description',
        'created_by_user_id',
    ];

    // Relasi Many-to-One dengan User (admin atau alumni)
    public function createdByUser()
    {
        return $this->belongsTo(User::class, 'created_by_user_id', 'user_id');
    }

    // Relasi One-to-Many dengan Post
    public function posts()
    {
        return $this->hasMany(Post::class, 'forum_id', 'forum_id');
    }
}