<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    public const CONDITIONS = ['new', 'good', 'fair'];

    // user_id is set through $user->items()->create(), so it is not mass-assignable.
    protected $fillable = ['category_id', 'title', 'description', 'condition', 'area', 'image', 'is_available'];

    protected function casts(): array
    {
        return ['is_available' => 'boolean'];
    }

    public function owner()          { return $this->belongsTo(User::class, 'user_id'); }
    public function category()       { return $this->belongsTo(Category::class); }
    public function borrowRequests() { return $this->hasMany(BorrowRequest::class); }

    /** Keyword search on title + description. Usage: Item::search($request->q) */
    public function scopeSearch($query, ?string $term)
    {
        return $query->when($term, fn ($q) =>
            $q->where(fn ($w) => $w->where('title', 'like', "%{$term}%")
                                   ->orWhere('description', 'like', "%{$term}%")));
    }

    /** Uploaded photo URL or an inline placeholder (no extra file needed). */
    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="260"><rect width="400" height="260" fill="#e2e8f0"/>'
             . '<text x="50%" y="50%" font-size="22" fill="#64748b" text-anchor="middle" dominant-baseline="middle" font-family="Arial">No photo</text></svg>';
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
