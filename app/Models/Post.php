<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $primaryKey = 'post_id';
    protected $table = 'posts';

    protected $fillable = [
        'forum_id',
        'user_id',
        'title',
        'content',
    ];

    // Relasi Many-to-One dengan Forum
    public function forum()
    {
        return $this->belongsTo(Forum::class, 'forum_id', 'forum_id');
    }

    // Relasi Many-to-One dengan User (admin atau alumni)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    // Relasi One-to-Many dengan Comment
    public function comments()
    {
        return $this->hasMany(Comment::class, 'post_id', 'post_id');
    }
}