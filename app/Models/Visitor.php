<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    protected $table = 'shetabit_visits'; // Specify the table name if it doesn't follow Laravel's convention
    protected $fillable = ['*']; // Add other fields if necessary
}
