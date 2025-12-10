<?php

namespace App\Repositories;

use App\Models\Loan;

interface LoanRepositoryInterface
{
    /**
     * Persist a loan record.
     *
     * @param array<string, mixed> $data
     */
    public function create(array $data): Loan;

    /**
     * Find a loan or fail.
     */
    public function findOrFail(int $id): Loan;
}

