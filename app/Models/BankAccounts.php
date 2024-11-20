<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankAccounts extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'bank_accounts';

    protected $primaryKey = 'bank_account_id';

     /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
     protected $fillable = [
        'bank_account_name',
        'bank_account_type',
        'bank_id',
        'bank_account_first_balance',
        'is_active',
        'user_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'bank_account_name' => 'string',
        'bank_id' => 'integer',
        'user_id' => 'integer',
        'bank_account_type' => 'integer',
        'bank_account_first_balance' => 'float',
        'is_active' => 'boolean',
    ];


}
