<?php

namespace App\Repositories;

use App\Models\ExtraRepaymentSchedule;

class ExtraRepaymentScheduleRepository implements ExtraRepaymentScheduleRepositoryInterface
{
    /**
     * @inheritDoc
     */
    public function storeMany(int $loanId, array $entries): void
    {
        $normalized = collect($entries)
            ->map(fn (array $entry): array => array_merge($entry, ['loan_id' => $loanId]))
            ->toArray();

        ExtraRepaymentSchedule::insert($normalized);
    }

    /**
     * @inheritDoc
     */
    public function getByLoanId(int $loanId): array
    {
        return ExtraRepaymentSchedule::query()
            ->where('loan_id', $loanId)
            ->orderBy('month_number')
            ->get([
                'month_number',
                'starting_balance',
                'monthly_payment',
                'principal_component',
                'interest_component',
                'extra_repayment',
                'ending_balance',
                'remaining_term_months',
            ])
            ->map(fn (ExtraRepaymentSchedule $item): array => $item->toArray())
            ->all();
    }
}

