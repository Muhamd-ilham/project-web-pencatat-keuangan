<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    protected $fillable = ['user_id', 'name', 'type', 'balance', 'account_number', 'is_active'];


    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
