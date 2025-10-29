<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LedgerReportController;
use App\Http\Controllers\TransactionController;


Route::get('/ledger/report/{account}', [LedgerReportController::class, 'show']);


Route::get('/transactions/create', [TransactionController::class, 'createForm']);
Route::post('/transactions', [TransactionController::class, 'store']);