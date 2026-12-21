<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
    'user_id',
    'wallet_id',
    'to_wallet_id',
    'category_id',
    'type',
    'amount',
    'transaction_date',
    'description',
];


    protected $casts = [
        'transaction_date' => 'date',
    ];

    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }

    public function toWallet()
    {
        return $this->belongsTo(Wallet::class, 'to_wallet_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
