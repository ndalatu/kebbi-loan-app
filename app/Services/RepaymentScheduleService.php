<?php

namespace App\Services;

use App\Models\LoanApplication;
use App\Models\RepaymentSchedule;
use Carbon\Carbon;

class RepaymentScheduleService
{
    /**
     * Generate a flat-rate monthly repayment schedule for an approved loan.
     */
    public function generate(LoanApplication $loan): void
    {
        // Clear any existing schedule (e.g. re-approval)
        $loan->repaymentSchedules()->delete();

        $principal = (float) $loan->approved_amount;
        $months = (int) $loan->approved_tenure_months;
        $annualRate = (float) $loan->approved_interest_rate;

        $totalInterest = $principal * ($annualRate / 100) * ($months / 12);
        $monthlyPrincipal = round($principal / $months, 2);
        $monthlyInterest = round($totalInterest / $months, 2);

        $startDate = Carbon::now()->addMonth()->startOfMonth();

        for ($i = 1; $i <= $months; $i++) {
            // Adjust last installment for rounding remainder
            $principalPart = $monthlyPrincipal;
            $interestPart = $monthlyInterest;

            if ($i === $months) {
                $principalPart = round($principal - ($monthlyPrincipal * ($months - 1)), 2);
                $interestPart = round($totalInterest - ($monthlyInterest * ($months - 1)), 2);
            }

            RepaymentSchedule::create([
                'loan_application_id' => $loan->id,
                'installment_no' => $i,
                'due_date' => $startDate->copy()->addMonths($i - 1),
                'principal_amount' => $principalPart,
                'interest_amount' => $interestPart,
                'total_amount' => round($principalPart + $interestPart, 2),
                'amount_paid' => 0,
                'status' => 'pending',
            ]);
        }
    }
}
