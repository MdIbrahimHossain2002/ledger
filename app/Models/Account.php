<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'balance'];

    /**
     * একাউন্টের সাথে সম্পর্কিত সব Transaction
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
