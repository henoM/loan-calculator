<?php

use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

Route::post('/loans/calculate', [LoanController::class, 'store']);
Route::get('/loans/{loanId}', [LoanController::class, 'show']);
Route::get('/loans/{loanId}/amortization', [LoanController::class, 'amortization']);
Route::get('/loans/{loanId}/extra-repayments', [LoanController::class, 'extraRepayments']);

