<?php

namespace App\Http\Controllers;


use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Account;
use App\Services\LedgerService;
use Illuminate\Http\Request;


class TransactionController extends Controller
{
protected $ledger;


public function __construct(LedgerService $ledger)
{
$this->ledger = $ledger;
}


public function createForm()
{
$accounts = Account::orderBy('name')->get();
return view('transactions.create', compact('accounts'));
}


public function store(Request $request)
{
$data = $request->validate([
'account_id' => 'required|exists:accounts,id',
'type' => 'required|in:debit,credit',
'amount' => 'required|numeric|min:0.01',
'note' => 'nullable|string|max:255',
]);


// Create transaction
$transaction = Transaction::create($data);


// Update the balance via the service
$this->ledger->updateBalance($transaction);


return redirect()->back()->with('success', 'Transaction recorded successfully');
}
}
