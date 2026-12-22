<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FecApprovalMatrix extends Model
{
    use SoftDeletes;

    protected $table = 'fec_approval_matrix';

    protected $fillable = [
        'ch',
        'am',
        'rm',
    ];
}
