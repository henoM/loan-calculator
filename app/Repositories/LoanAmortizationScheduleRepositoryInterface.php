<?php

namespace App\Repositories;

interface LoanAmortizationScheduleRepositoryInterface
{
    /**
     * @param int $loanId
     * @param array<int, array<string, mixed>> $entries
     */
    public function storeMany(int $loanId, array $entries): void;

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getByLoanId(int $loanId): array;
}

