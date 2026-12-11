<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BorrowRequest extends Model
{
    // status is NOT fillable: only the controller changes it.
    protected $fillable = ['user_id', 'from_date', 'to_date', 'message'];

    protected function casts(): array
    {
        return ['from_date' => 'date', 'to_date' => 'date'];
    }

    public function item()     { return $this->belongsTo(Item::class); }
    public function borrower() { return $this->belongsTo(User::class, 'user_id'); }

    /** Bootstrap colour class for the status badge. */
    public function getBadgeAttribute(): string
    {
        return match ($this->status) {
            'accepted' => 'success',
            'rejected' => 'danger',
            'returned' => 'secondary',
            default    => 'warning',
        };
    }
}
