<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $primaryKey = 'news_id';
    protected $table = 'news';

    protected $fillable = [
        'title',
        'content',
        'published_by_admin_id',
    ];

    // Relasi Many-to-One dengan Admin
    public function publishedByAdmin()
    {
        return $this->belongsTo(Admin::class, 'published_by_admin_id', 'admin_id');
    }
}