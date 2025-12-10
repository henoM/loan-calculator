<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoanApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_calculates_loan_schedule(): void
    {
        $payload = [
            'principal' => 300000,
            'annual_interest_rate' => 5,
            'term_years' => 30,
            'monthly_extra_payment' => 200,
        ];

        $response = $this->postJson('/api/loans/calculate', $payload);

        $response->assertOk();
        $response->assertJsonStructure([
            'header' => [
                'loan_id',
                'loan_amount',
                'annual_interest_rate',
                'loan_term_years',
                'monthly_payment',
                'monthly_extra_payment',
                'effective_interest_rate',
            ],
            'amortization_schedule',
            'extra_repayment_schedule',
        ]);

        $data = $response->json();

        $this->assertNotEmpty($data['amortization_schedule']);
        $this->assertNotEmpty($data['extra_repayment_schedule']);
        $this->assertGreaterThan(
            count($data['extra_repayment_schedule']),
            count($data['amortization_schedule'])
        );

        $lastExtra = collect($data['extra_repayment_schedule'])->last();
        $this->assertEquals(0, $lastExtra['ending_balance']);

        $loanId = $data['header']['loan_id'];

        // Header endpoint
        $this->getJson("/api/loans/{$loanId}")
            ->assertOk()
            ->assertJsonStructure(['header' => [
                'loan_id',
                'loan_amount',
                'annual_interest_rate',
                'loan_term_years',
                'monthly_payment',
                'monthly_extra_payment',
                'effective_interest_rate',
            ]]);

        // Amortization endpoint
        $amortizationResponse = $this->getJson("/api/loans/{$loanId}/amortization")
            ->assertOk()
            ->json('amortization_schedule');
        $this->assertNotEmpty($amortizationResponse);

        // Extra repayments endpoint
        $extraResponse = $this->getJson("/api/loans/{$loanId}/extra-repayments")
            ->assertOk()
            ->json('extra_repayment_schedule');
        $this->assertNotEmpty($extraResponse);
        $this->assertEquals(0, collect($extraResponse)->last()['ending_balance']);
    }

    public function test_it_validates_negative_inputs(): void
    {
        $payload = [
            'principal' => -1000,
            'annual_interest_rate' => -5,
            'term_years' => 0,
        ];

        $response = $this->postJson('/api/loans/calculate', $payload);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors([
            'principal',
            'annual_interest_rate',
            'term_years',
        ]);
    }
}

