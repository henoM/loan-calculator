<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property float $principal
 * @property float $annual_interest_rate
 * @property int $term_years
 * @property float|null $monthly_extra_payment
 * @property float $monthly_payment
 * @property float $effective_interest_rate
 */
class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'principal',
        'annual_interest_rate',
        'term_years',
        'monthly_extra_payment',
        'monthly_payment',
        'effective_interest_rate',
    ];

    protected $casts = [
        'principal' => 'float',
        'annual_interest_rate' => 'float',
        'term_years' => 'integer',
        'monthly_extra_payment' => 'float',
        'monthly_payment' => 'float',
        'effective_interest_rate' => 'float',
    ];
}

