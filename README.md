## Mortgage Loan Calculator (Laravel)

API-first mortgage calculator with support for fixed extra repayments. Computes monthly payments, builds amortization and shortened schedules, and exposes read endpoints. Business logic lives in services; persistence uses repositories; controllers stay thin.

### Prerequisites
- PHP 8.2+
- Composer
- MySQL (or any Laravel-supported DB)
- Node 18+ (only if you build front-end assets)

### Setup
```bash
cp .env.example .env
php artisan key:generate

# configure DB in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=loan_calculator
DB_USERNAME=your_user
DB_PASSWORD=your_pass

composer install
php artisan migrate
```

### Run tests
```bash
php artisan test
```

### Run server
```bash
php artisan serve
```

### API Endpoints
- `POST /api/loans/calculate`  
  Body: `principal`, `annual_interest_rate`, `term_years`, `monthly_extra_payment` (optional).  
  Response: header with effective rate + amortization + extra-repayment schedules (also persisted).
- `GET /api/loans/{loanId}` – header/effective rate.
- `GET /api/loans/{loanId}/amortization` – amortization schedule.
- `GET /api/loans/{loanId}/extra-repayments` – shortened schedule with extras.

### Key Components
- Validation: `App\Http\Requests\CalculateLoanRequest`
- Controller: `App\Http\Controllers\LoanController` (delegates only)
- Service: `App\Services\LoanService` (calculations & orchestration)
- Repositories: `App\Repositories\*` (bound in `AppServiceProvider`)
- Data: `loans`, `loan_amortization_schedules`, `extra_repayment_schedules`
- Tests: `tests/Feature/LoanApiTest.php`
