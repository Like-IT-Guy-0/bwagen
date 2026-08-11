<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\UuidTrait;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use OwenIt\Auditing\Auditable;

class Stock extends Model implements AuditableContract
{
    use HasFactory, SoftDeletes, UuidTrait, Auditable;
    protected $fillable = [
        '*',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function fcountry()
    {
        return $this->belongsTo(FieldSlug::class, 'country');
    }

    public function fcategory()
    {
        return $this->belongsTo(FieldSlug::class, 'category');
    }

    public function make()
    {
        return $this->belongsTo(Make::class, 'make_id');
    }

    public function model()
    {
        return $this->belongsTo(VModel::class, 'model_id');
    }

    public function package()
    {
        return $this->belongsTo(Package::class, 'package_id');
    }

    public function fcolor()
    {
        return $this->belongsTo(FieldSlug::class, 'color');
    }

    public function ffuel()
    {
        return $this->belongsTo(FieldSlug::class, 'fuel');
    }

    public function fsteering()
    {
        return $this->belongsTo(FieldSlug::class, 'steering');
    }

    public function ftransmission()
    {
        return $this->belongsTo(FieldSlug::class, 'transmission');
    }

    public function fdrive()
    {
        return $this->belongsTo(FieldSlug::class, 'drive');
    }

    public function fstock_action()
    {
        return $this->belongsTo(FieldSlug::class, 'stock_action');
    }
}
