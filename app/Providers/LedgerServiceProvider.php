<?php
namespace App\Providers;


use Illuminate\Support\ServiceProvider;
use App\Services\LedgerService;


class LedgerServiceProvider extends ServiceProvider
{
public function register()
{
$this->app->singleton('ledger', function ($app) {
return new class {
protected $service;
public function __construct()
{
$this->service = $app->make(LedgerService::class);
}


public function addTransaction($accountId, $type, $amount, $note = null)
{
$transaction = \App\Models\Transaction::create([
'account_id' => $accountId,
'type' => $type,
'amount' => $amount,
'note' => $note,
]);


$this->service->updateBalance($transaction);


return $transaction;
}
};
});
}


public function boot() {}
}