<?php

namespace App\Http\Controllers;

use App\Http\Requests\CalculateLoanRequest;
use App\Services\LoanService;
use Illuminate\Http\JsonResponse;

class LoanController extends Controller
{
    public function __construct(private readonly LoanService $loanService)
    {
    }

    /**
     * Calculate a mortgage loan schedule and persist it.
     */
    public function store(CalculateLoanRequest $request): JsonResponse
    {
        $result = $this->loanService->calculateAndStore($request->validated());

        return response()->json($result);
    }

    /**
     * Get loan header.
     */
    public function show(int $loanId): JsonResponse
    {
        return response()->json([
            'header' => $this->loanService->getHeader($loanId),
        ]);
    }

    /**
     * Get amortization schedule.
     */
    public function amortization(int $loanId): JsonResponse
    {
        return response()->json([
            'amortization_schedule' => $this->loanService->getAmortizationSchedule($loanId),
        ]);
    }

    /**
     * Get extra repayment schedule.
     */
    public function extraRepayments(int $loanId): JsonResponse
    {
        return response()->json([
            'extra_repayment_schedule' => $this->loanService->getExtraRepaymentSchedule($loanId),
        ]);
    }
}

