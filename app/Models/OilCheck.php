<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OilCheck extends Model
{
    protected $fillable = [
        'current_odometer',
        'last_oil_change_date',
        'last_oil_change_odometer',
        'needs_oil_change',
    ];

    protected $casts = [
        'last_oil_change_date' => 'date',
        'needs_oil_change' => 'boolean',
    ];
}
