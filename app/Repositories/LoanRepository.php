<?php

namespace App\Repositories;

use App\Models\Loan;

class LoanRepository implements LoanRepositoryInterface
{
    /**
     * @inheritDoc
     */
    public function create(array $data): Loan
    {
        return Loan::create($data);
    }

    /**
     * @inheritDoc
     */
    public function findOrFail(int $id): Loan
    {
        return Loan::findOrFail($id);
    }
}

