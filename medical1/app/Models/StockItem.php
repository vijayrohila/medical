<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockItem extends Model
{
    public $timestamps = false;

    protected $guarded = ['id'];

    protected $casts = ['expiry' => 'date', 'ptr' => 'decimal:2', 'ptc' => 'decimal:2'];

    /** Dosage form guessed from the name; plain names are treated as tablets. */
    public function form(): string
    {
        return match (true) {
            (bool) preg_match('/capsule/i', $this->name) => 'capsule',
            (bool) preg_match('/syrup|suspension|drops|solution/i', $this->name) => 'syrup',
            (bool) preg_match('/inhaler|spray/i', $this->name) => 'inhaler',
            (bool) preg_match('/ointment|cream|gel\b/i', $this->name) => 'tube',
            (bool) preg_match('/sachet|powder/i', $this->name) => 'sachet',
            default => 'tablet',
        };
    }
}
