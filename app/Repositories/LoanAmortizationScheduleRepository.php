<?php

namespace App\Repositories;

use App\Models\LoanAmortizationSchedule;

class LoanAmortizationScheduleRepository implements LoanAmortizationScheduleRepositoryInterface
{
    /**
     * @inheritDoc
     */
    public function storeMany(int $loanId, array $entries): void
    {
        $normalized = collect($entries)
            ->map(fn (array $entry): array => array_merge($entry, ['loan_id' => $loanId]))
            ->toArray();

        LoanAmortizationSchedule::insert($normalized);
    }

    /**
     * @inheritDoc
     */
    public function getByLoanId(int $loanId): array
    {
        return LoanAmortizationSchedule::query()
            ->where('loan_id', $loanId)
            ->orderBy('month_number')
            ->get([
                'month_number',
                'starting_balance',
                'monthly_payment',
                'principal_component',
                'interest_component',
                'ending_balance',
            ])
            ->map(fn (LoanAmortizationSchedule $item): array => $item->toArray())
            ->all();
    }
}

