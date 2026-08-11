<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Permission\Models\Permission as SpatiePermission;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use OwenIt\Auditing\Auditable;

class Permission extends SpatiePermission implements AuditableContract
{
    use HasFactory, SoftDeletes, Auditable;

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
