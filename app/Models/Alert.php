<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    use HasFactory;

    public const TYPES = ['electricity', 'water', 'gas', 'road'];

    protected $fillable = ['type', 'title', 'description', 'area', 'status'];

    public function reporter() { return $this->belongsTo(User::class, 'user_id'); }

    /** Users who pressed "Same here". */
    public function confirmations()
    {
        return $this->belongsToMany(User::class, 'alert_confirmations')->withTimestamps();
    }

    public function isConfirmedBy(?User $user): bool
    {
        return $user && $this->confirmations()->where('users.id', $user->id)->exists();
    }

    public function scopeSearch($query, ?string $term)
    {
        return $query->when($term, fn ($q) =>
            $q->where(fn ($w) => $w->where('title', 'like', "%{$term}%")
                                   ->orWhere('description', 'like', "%{$term}%")));
    }

    public function getIconAttribute(): string
    {
        return match ($this->type) {
            'electricity' => 'bi-lightning-charge-fill',
            'water'       => 'bi-droplet-fill',
            'gas'         => 'bi-fire',
            default       => 'bi-cone-striped',
        };
    }
}
