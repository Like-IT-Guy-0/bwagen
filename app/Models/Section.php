<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\UuidTrait;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use OwenIt\Auditing\Auditable;

class Section extends Model implements AuditableContract
{
    use HasFactory, SoftDeletes, UuidTrait, Auditable;

    protected $fillable = [
        'stocks',
        'created_by',
        // Add other fields
    ];

    public function getStocks($limit = 8)
    {
        if (empty($this->stocks)) {
            return collect(); // Return empty collection if no stocks are defined
        }

        $stockIds = explode(",", $this->stocks);
        return Stock::select('id', 'make_id', 'model_id', 'title_image', 'engine_stock', 'registration_year', 'mileage', 'price', 'created_at', 'updated_at') // Main table columns
                    ->with([
                        'make:id,name', // Specify columns for the 'make' relation
                        'model:id,name' // Specify columns for the 'model' relation
                    ])
                    ->whereIn('id', $stockIds)
                    ->orderBy('updated_at', 'desc')
                    ->limit($limit)
                    ->get();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
