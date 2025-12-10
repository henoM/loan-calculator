<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table): void {
            $table->id();
            $table->decimal('principal', 15, 2);
            $table->decimal('annual_interest_rate', 5, 2);
            $table->unsignedInteger('term_years');
            $table->decimal('monthly_extra_payment', 15, 2)->nullable();
            $table->decimal('monthly_payment', 15, 2);
            $table->decimal('effective_interest_rate', 7, 4);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};

