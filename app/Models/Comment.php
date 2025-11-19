<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $primaryKey = 'comment_id';
    protected $table = 'comments';

    protected $fillable = [
        'post_id',
        'user_id',
        'content',
    ];

    // Relasi Many-to-One dengan Post
    public function post()
    {
        return $this->belongsTo(Post::class, 'post_id', 'post_id');
    }

    // Relasi Many-to-One dengan User (admin atau alumni)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}