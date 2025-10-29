<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\Account;
use Illuminate\Support\Facades\DB;

class LedgerService
{
    /**
     * Update the account balance when a new transaction occurs.
     */
    public function updateBalance(Transaction $transaction)
    {
        DB::transaction(function () use ($transaction) {
            $account = Account::find($transaction->account_id);

            if (!$account) {
                throw new \Exception('Account not found');
            }

            if ($transaction->type === 'debit') {
                $account->balance -= $transaction->amount;
            } elseif ($transaction->type === 'credit') {
                $account->balance += $transaction->amount;
            }

            $account->save();
        });
    }
}
