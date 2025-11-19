<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $primaryKey = 'user_id'; // Menentukan primary key
    protected $table = 'users'; // Menentukan nama tabel jika berbeda dari konvensi

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'password',
        'user_type',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime', // Jika Anda menambahkan fitur verifikasi email
        'password' => 'hashed',
    ];

    // Relasi One-to-One dengan Admin
    public function admin()
    {
        return $this->hasOne(Admin::class, 'user_id', 'user_id');
    }

    // Relasi One-to-One dengan Alumni
    public function alumni()
    {
        return $this->hasOne(Alumni::class, 'user_id', 'user_id');
    }

    // Relasi One-to-Many dengan Forum (jika user yang membuat forum)
    public function forums()
    {
        return $this->hasMany(Forum::class, 'created_by_user_id', 'user_id');
    }

    // Relasi One-to-Many dengan Post
    public function posts()
    {
        return $this->hasMany(Post::class, 'user_id', 'user_id');
    }

    // Relasi One-to-Many dengan Comment
    public function comments()
    {
        return $this->hasMany(Comment::class, 'user_id', 'user_id');
    }

    /**
     * Helper untuk mengecek role user
     */
    public function isAdmin()
    {
        return $this->user_type === 'admin';
    }

    public function isAlumni()
    {
        return $this->user_type === 'alumni';
    }
}