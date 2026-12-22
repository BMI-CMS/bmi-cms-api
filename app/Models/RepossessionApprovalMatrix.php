<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RepossessionApprovalMatrix extends Model
{
    use SoftDeletes;

    protected $table = 'repossession_approval_matrix';

    protected $fillable = [
        'company_id',
        'np',
        'dpd',
        'unit',
        'first_level_approved',
        'second_level_approved',
        'third_level_approved'
    ];
}
