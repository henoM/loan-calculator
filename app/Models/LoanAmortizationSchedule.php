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
 * @property float $ending_balance
 */
class LoanAmortizationSchedule extends Model
{
    use HasFactory;

    protected $table = 'loan_amortization_schedules';

    protected $fillable = [
        'loan_id',
        'month_number',
        'starting_balance',
        'monthly_payment',
        'principal_component',
        'interest_component',
        'ending_balance',
    ];

    protected $casts = [
        'loan_id' => 'integer',
        'month_number' => 'integer',
        'starting_balance' => 'float',
        'monthly_payment' => 'float',
        'principal_component' => 'float',
        'interest_component' => 'float',
        'ending_balance' => 'float',
    ];
}

