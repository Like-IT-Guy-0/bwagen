<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImportRateSetting extends Model
{
    protected $fillable = [
        'freight_rate',
        'insurance_rate',
        'customs_duty_rate',
        'port_handling',
        'tax_rate',
    ];

    protected $casts = [
        'freight_rate' => 'float',
        'insurance_rate' => 'float',
        'customs_duty_rate' => 'float',
        'port_handling' => 'float',
        'tax_rate' => 'float',
    ];
}
