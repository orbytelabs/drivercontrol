<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Profits extends Model
{
    use HasFactory, SoftDeletes;

    protected $primaryKey='profits_id';

    protected $fillable =[

        'profit_date',
        'profit_value',
        'profit_time',
        'profit_app'

    ];

    protected $casts=[
        
        'profit_date' => 'date:d/m/Y',
        'profit_value' => 'float',
        'profit_time' => 'date:h:m',
        'profit_app' => 'integer'

    ];
}
