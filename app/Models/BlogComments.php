<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\UuidTrait;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use OwenIt\Auditing\Auditable;

class BlogComments extends Model implements AuditableContract
{
    use HasFactory, SoftDeletes, UuidTrait, Auditable;
    protected $fillable = [
        '*',
    ];

    public function comments()
    {
        return $this->hasMany(CommentsReply::class, 'comment_id')->orderByDesc('created_at');
    }

    public function user()
    {
        return $this->belongsTo(User::class, $this->updated_by ? 'updated_by' : 'created_by');
    }
}
