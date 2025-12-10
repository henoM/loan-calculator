<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $loan_id
 * @property int $month_number
 * @property float $starting_balance
 * @property float $monthly_payment
 * @property float $principal_component
 * @property float $interest_component
 * @property float $extra_repayment
 * @property float $ending_balance
 * @property int $remaining_term_months
 */
class ExtraRepaymentSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'month_number',
        'starting_balance',
        'monthly_payment',
        'principal_component',
        'interest_component',
        'extra_repayment',
        'ending_balance',
        'remaining_term_months',
    ];

    protected $casts = [
        'loan_id' => 'integer',
        'month_number' => 'integer',
        'starting_balance' => 'float',
        'monthly_payment' => 'float',
        'principal_component' => 'float',
        'interest_component' => 'float',
        'extra_repayment' => 'float',
        'ending_balance' => 'float',
        'remaining_term_months' => 'integer',
    ];
}

