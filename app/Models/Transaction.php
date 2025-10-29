<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'account_id',
        'type',
        'amount',
        'note'
    ];

    /**
     * Transaction কোন account এর অন্তর্ভুক্ত তা বোঝায়
     */
    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}
