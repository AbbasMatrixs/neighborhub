<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /** 'role' is deliberately NOT fillable: nobody can make themselves admin via a form. */
    protected $fillable = ['name', 'email', 'password', 'phone', 'area', 'avatar'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function items()    { return $this->hasMany(Item::class); }
    public function alerts()   { return $this->hasMany(Alert::class); }
    public function posts()    { return $this->hasMany(Post::class); }
    public function comments() { return $this->hasMany(Comment::class); }
    public function borrowRequests() { return $this->hasMany(BorrowRequest::class); }

    /** Uploaded avatar, or a generated initial-letter SVG so no external service is needed. */
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        $initial = strtoupper(mb_substr($this->name ?? '?', 0, 1));
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="80" height="80"><rect width="80" height="80" fill="#0f766e"/>'
             . '<text x="50%" y="54%" font-size="38" fill="#fff" text-anchor="middle" dominant-baseline="middle" font-family="Arial">'
             . $initial . '</text></svg>';
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
