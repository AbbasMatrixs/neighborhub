<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    public const TYPES = [
        'announcement'   => 'Announcement',
        'recommendation' => 'Recommendation',
        'help'           => 'Help request',
        'lost_found'     => 'Lost & found',
    ];

    protected $fillable = ['title', 'body', 'type', 'image'];

    public function author()   { return $this->belongsTo(User::class, 'user_id'); }
    public function comments() { return $this->hasMany(Comment::class); }

    public function scopeSearch($query, ?string $term)
    {
        return $query->when($term, fn ($q) =>
            $q->where(fn ($w) => $w->where('title', 'like', "%{$term}%")
                                   ->orWhere('body', 'like', "%{$term}%")));
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}
