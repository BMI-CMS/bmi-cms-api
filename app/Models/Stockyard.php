<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Stockyard extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'stockyard_id',
        'stockyard_name'
    ];
}
