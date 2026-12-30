<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Licence extends Model
{
    public $timestamps = false;

    protected $guarded = ['id'];

    protected $casts = ['valid_until' => 'date'];
}
