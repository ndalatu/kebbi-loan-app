<?php

namespace App\Http\Controllers;

use App\Models\LoanApplication;
use App\Models\RepaymentSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RepaymentController extends Controller
{
    // Applicant-facing: view own schedule (also embedded in applicant.show)
    public function show(LoanApplication $loan)
    {
        $user = Auth::user();
        abort_unless(
            $user->isAdmin() || $user->isApprover() || $user->isLoanOfficer() || $loan->applicant_id === $user->id,
            403
        );

        $loan->load('repaymentSchedules', 'applicant', 'loanProduct');

        return view('applicant.repayment', compact('loan'));
    }

    // Staff-facing: record a repayment against an installment
    public function recordPayment(Request $request, RepaymentSchedule $schedule)
    {
        $user = Auth::user();
        abort_unless($user->isAdmin() || $user->isApprover() || $user->isLoanOfficer(), 403);

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
        ]);

        $schedule->amount_paid = min($schedule->total_amount, $schedule->amount_paid + $data['amount']);
        $schedule->status = $schedule->amount_paid >= $schedule->total_amount
            ? 'paid'
            : ($schedule->amount_paid > 0 ? 'partially_paid' : 'pending');
        $schedule->paid_at = $schedule->status === 'paid' ? now() : null;
        $schedule->save();

        return back()->with('success', 'Repayment recorded.');
    }
}
