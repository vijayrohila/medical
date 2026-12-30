<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Store extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['photo_consent' => 'boolean', 'stock_updated_at' => 'datetime'];

    public function licences(): HasMany
    {
        return $this->hasMany(Licence::class);
    }

    /** The address the counter QR code points to. */
    public function publicUrl(): string
    {
        return $this->public_url ?: route('home');
    }

    public function stockIsStale(): bool
    {
        return ! $this->stock_updated_at || $this->stock_updated_at->lt(now()->subDays(7));
    }

    public function isHospital(): bool
    {
        return $this->type === 'hospital';
    }
}
