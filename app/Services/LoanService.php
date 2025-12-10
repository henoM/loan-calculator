<?php

namespace App\Services;

use App\Repositories\ExtraRepaymentScheduleRepositoryInterface;
use App\Repositories\LoanAmortizationScheduleRepositoryInterface;
use App\Repositories\LoanRepositoryInterface;
use Illuminate\Support\Collection;

class LoanService
{
    public function __construct(
        private readonly LoanRepositoryInterface $loanRepository,
        private readonly LoanAmortizationScheduleRepositoryInterface $amortizationScheduleRepository,
        private readonly ExtraRepaymentScheduleRepositoryInterface $extraRepaymentScheduleRepository,
    ) {
    }

    /**
     * Calculate loan schedules and persist them.
     *
     * @param array{principal: float, annual_interest_rate: float, term_years: int, monthly_extra_payment?: float|null} $payload
     * @return array{
     *     header: array<string, float|int|null>,
     *     amortization_schedule: array<int, array<string, float|int>>,
     *     extra_repayment_schedule: array<int, array<string, float|int>>
     * }
     */
    public function calculateAndStore(array $payload): array
    {
        $principal = (float) $payload['principal'];
        $annualRate = (float) $payload['annual_interest_rate'];
        $termYears = (int) $payload['term_years'];
        $extra = isset($payload['monthly_extra_payment']) ? (float) $payload['monthly_extra_payment'] : 0.0;

        $monthlyRate = ($annualRate / 12) / 100;
        $numberOfMonths = $termYears * 12;
        $monthlyPayment = $this->calculateMonthlyPayment($principal, $monthlyRate, $numberOfMonths);

        $amortizationSchedule = $this->buildAmortizationSchedule($principal, $monthlyRate, $monthlyPayment, $numberOfMonths);
        $extraRepaymentSchedule = $this->buildExtraRepaymentSchedule($principal, $monthlyRate, $monthlyPayment, $numberOfMonths, $extra);

        $totalInterestWithExtra = collect($extraRepaymentSchedule)->sum(fn (array $item): float => (float) $item['interest_component']);
        $monthsWithExtra = count($extraRepaymentSchedule);
        $effectiveInterestRate = $this->calculateEffectiveInterestRate($principal, $totalInterestWithExtra, $monthsWithExtra);

        $loan = $this->loanRepository->create([
            'principal' => $principal,
            'annual_interest_rate' => $annualRate,
            'term_years' => $termYears,
            'monthly_extra_payment' => $extra > 0 ? $extra : null,
            'monthly_payment' => $monthlyPayment,
            'effective_interest_rate' => $effectiveInterestRate,
        ]);

        $this->amortizationScheduleRepository->storeMany($loan->id, $amortizationSchedule);
        $this->extraRepaymentScheduleRepository->storeMany($loan->id, $extraRepaymentSchedule);

        return [
            'header' => [
                'loan_id' => $loan->id,
                'loan_amount' => $principal,
                'annual_interest_rate' => $annualRate,
                'loan_term_years' => $termYears,
                'monthly_payment' => $monthlyPayment,
                'monthly_extra_payment' => $extra,
                'effective_interest_rate' => $effectiveInterestRate,
            ],
            'amortization_schedule' => $amortizationSchedule,
            'extra_repayment_schedule' => $extraRepaymentSchedule,
        ];
    }

    /**
     * @return array<string, float|int|null>
     */
    public function getHeader(int $loanId): array
    {
        $loan = $this->loanRepository->findOrFail($loanId);

        return [
            'loan_id' => $loan->id,
            'loan_amount' => $loan->principal,
            'annual_interest_rate' => $loan->annual_interest_rate,
            'loan_term_years' => $loan->term_years,
            'monthly_payment' => $loan->monthly_payment,
            'monthly_extra_payment' => $loan->monthly_extra_payment ?? 0.0,
            'effective_interest_rate' => $loan->effective_interest_rate,
        ];
    }

    /**
     * @return array<int, array<string, float|int>>
     */
    public function getAmortizationSchedule(int $loanId): array
    {
        return $this->amortizationScheduleRepository->getByLoanId($loanId);
    }

    /**
     * @return array<int, array<string, float|int>>
     */
    public function getExtraRepaymentSchedule(int $loanId): array
    {
        return $this->extraRepaymentScheduleRepository->getByLoanId($loanId);
    }

    /**
     * @param float $principal
     * @param float $monthlyRate
     * @param int $months
     */
    private function calculateMonthlyPayment(float $principal, float $monthlyRate, int $months): float
    {
        if ($monthlyRate === 0.0) {
            return round($principal / $months, 2);
        }

        $denominator = 1 - (1 + $monthlyRate) ** (-$months);
        return round(($principal * $monthlyRate) / $denominator, 2);
    }

    /**
     * Build a standard amortization schedule.
     *
     * @param float $principal
     * @param float $monthlyRate
     * @param float $monthlyPayment
     * @param int $months
     * @return array<int, array<string, float|int>>
     */
    private function buildAmortizationSchedule(float $principal, float $monthlyRate, float $monthlyPayment, int $months): array
    {
        $schedule = [];
        $balance = $principal;

        for ($month = 1; $month <= $months; $month++) {
            if ($balance <= 0) {
                break;
            }

            $interest = round($balance * $monthlyRate, 2);
            $principalComponent = round($monthlyPayment - $interest, 2);
            if ($principalComponent < 0) {
                $principalComponent = 0;
            }

            $endingBalance = max(0, round($balance - $principalComponent, 2));

            $schedule[] = [
                'month_number' => $month,
                'starting_balance' => round($balance, 2),
                'monthly_payment' => $monthlyPayment,
                'principal_component' => $principalComponent,
                'interest_component' => $interest,
                'ending_balance' => $endingBalance,
            ];

            $balance = $endingBalance;
        }

        return $schedule;
    }

    /**
     * Build a schedule reflecting fixed extra repayments.
     *
     * @param float $principal
     * @param float $monthlyRate
     * @param float $monthlyPayment
     * @param int $originalMonths
     * @param float $extraPayment
     * @return array<int, array<string, float|int>>
     */
    private function buildExtraRepaymentSchedule(
        float $principal,
        float $monthlyRate,
        float $monthlyPayment,
        int $originalMonths,
        float $extraPayment
    ): array {
        $schedule = [];
        $balance = $principal;
        $month = 0;

        while ($balance > 0 && $month < $originalMonths + 600) {
            $month++;
            $interest = round($balance * $monthlyRate, 2);
            $principalComponent = round($monthlyPayment - $interest, 2);
            if ($principalComponent < 0) {
                $principalComponent = 0;
            }

            $remainingAfterRegular = max(0, $balance - $principalComponent);
            $extraApplied = $extraPayment > 0 ? min($extraPayment, $remainingAfterRegular) : 0.0;

            $endingBalance = max(0, round($remainingAfterRegular - $extraApplied, 2));
            $remainingTermMonths = $this->estimateRemainingTermMonths($endingBalance, $monthlyPayment, $monthlyRate);

            $schedule[] = [
                'month_number' => $month,
                'starting_balance' => round($balance, 2),
                'monthly_payment' => $monthlyPayment,
                'principal_component' => round($principalComponent, 2),
                'interest_component' => $interest,
                'extra_repayment' => round($extraApplied, 2),
                'ending_balance' => $endingBalance,
                'remaining_term_months' => $remainingTermMonths,
            ];

            $balance = $endingBalance;

            if ($endingBalance <= 0) {
                break;
            }
        }

        return $schedule;
    }

    private function estimateRemainingTermMonths(float $balance, float $monthlyPayment, float $monthlyRate): int
    {
        if ($balance <= 0) {
            return 0;
        }

        if ($monthlyRate === 0.0) {
            return (int) ceil($balance / $monthlyPayment);
        }

        $ratio = 1 - ($balance * $monthlyRate) / $monthlyPayment;
        if ($ratio <= 0) {
            return 0;
        }

        $months = -log($ratio) / log(1 + $monthlyRate);
        return (int) ceil($months);
    }

    private function calculateEffectiveInterestRate(float $principal, float $totalInterest, int $months): float
    {
        if ($principal <= 0 || $months === 0) {
            return 0.0;
        }

        $years = $months / 12;
        $effectiveRate = ($totalInterest / $principal) / $years * 100;

        return round($effectiveRate, 4);
    }
}

