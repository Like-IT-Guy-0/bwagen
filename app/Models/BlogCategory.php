<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\UuidTrait;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use OwenIt\Auditing\Auditable;

class BlogCategory extends Model implements AuditableContract
{
    use HasFactory, SoftDeletes, UuidTrait, Auditable;
    protected $fillable = [
        '*',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, $this->updated_by ? 'updated_by' : 'created_by');
    }

    public function blogs()
    {
        return $this->hasMany(Blog::class, 'category_id');
    }
}
