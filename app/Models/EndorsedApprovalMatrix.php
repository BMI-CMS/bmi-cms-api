<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EndorsedApprovalMatrix extends Model
{
    use SoftDeletes;

    protected $table = 'early_endorsed_approaval_matrix';

    protected $fillable = [
        'reason',
        'ch',
        'am',
        'rm',
        'gh',
        'ro',
        'arm',
        'rcd_head',
        'eca_officer',
        'legal_officer',
        'cead_head'
    ];
}
