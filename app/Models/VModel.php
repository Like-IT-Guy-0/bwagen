<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\UuidTrait;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use OwenIt\Auditing\Auditable;

class VModel extends Model implements AuditableContract
{
    use HasFactory, SoftDeletes, UuidTrait, Auditable;
    protected $table = "models";
    protected $fillable = [
        '*',
    ];

    public function make()
    {
        return $this->belongsTo(Make::class, 'make_id');
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class, 'model_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
