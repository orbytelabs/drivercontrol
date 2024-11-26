<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banks extends Model
{
    use HasFactory;

    protected $primaryKey='bank_id';
    
    protected $fillable = [
        'bank_name',
        'bank_icon',
    ];
}
