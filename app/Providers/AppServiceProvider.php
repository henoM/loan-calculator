<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(\App\Repositories\LoanRepositoryInterface::class, \App\Repositories\LoanRepository::class);
        $this->app->bind(
            \App\Repositories\LoanAmortizationScheduleRepositoryInterface::class,
            \App\Repositories\LoanAmortizationScheduleRepository::class
        );
        $this->app->bind(
            \App\Repositories\ExtraRepaymentScheduleRepositoryInterface::class,
            \App\Repositories\ExtraRepaymentScheduleRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
