<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class LedgerReportController extends Controller
{
    /**
     * Show a full ledger report for a specific account.
     *
     * URL: /ledger/report/{account}
     */
    public function show(Account $account)
    {
        // Calculate totals
        $totalDebit = $account->transactions()->where('type', 'debit')->sum('amount');
        $totalCredit = $account->transactions()->where('type', 'credit')->sum('amount');
        $currentBalance = $account->balance;

        // If the user requests JSON (like API)
        if (request()->wantsJson()) {
            return response()->json([
                'account_name' => $account->name,
                'total_debit' => $totalDebit,
                'total_credit' => $totalCredit,
                'current_balance' => $currentBalance,
            ]);
        }

        // Otherwise, show a nice Blade view
        return view('ledger.report', compact('account', 'totalDebit', 'totalCredit', 'currentBalance'));
    }
}
