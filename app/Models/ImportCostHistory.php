<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\UuidTrait;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use OwenIt\Auditing\Auditable;

class ImportCostHistory extends Model implements AuditableContract
{
    use HasFactory, UuidTrait, Auditable;

    protected $fillable = [
        'vehicle_price',
        'destination_country',
        'destination_port',
        'freight',
        'insurance',
        'customs_duty',
        'port_handling',
        'taxes',
        'total_landed_cost',
        'notes',
        'user_id',
    ];

    protected $casts = [
        'vehicle_price' => 'float',
        'freight' => 'float',
        'insurance' => 'float',
        'customs_duty' => 'float',
        'port_handling' => 'float',
        'taxes' => 'float',
        'total_landed_cost' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
