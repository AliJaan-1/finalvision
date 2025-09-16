<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fabric extends Model
{

    protected $fillable = [
        'wo_number',
        'qty',
        'fabric_desc',
        'color',
        'category',
        'description',
        'design_stitch',
        'per_yd_panel',
        'rate',
        'total_amount_unit5',
        'total_panel',
        'delivery_date',
        'gate_pass',
        'type',
    ];
}
