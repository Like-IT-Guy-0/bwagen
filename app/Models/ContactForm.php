<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\UuidTrait;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use OwenIt\Auditing\Auditable;

class ContactForm extends Model implements AuditableContract
{
    use HasFactory, SoftDeletes, UuidTrait, Auditable;
    protected $fillable = [
        '*',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // public function make()
    // {
    //     return $this->belongsTo(Make::class, 'make_id');
    // }

    // public function model()
    // {
    //     return $this->belongsTo(VModel::class, 'model_id');
    // }

    // public function package()
    // {
    //     return $this->belongsTo(Package::class, 'package_id');
    // }
}
