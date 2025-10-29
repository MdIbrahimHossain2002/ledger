<?php
    namespace App\Observers;


use App\Models\Transaction;
use App\Services\LedgerService;


class TransactionObserver
{
public function created(Transaction $transaction)
{
app(LedgerService::class)->updateBalance($transaction);
}
}