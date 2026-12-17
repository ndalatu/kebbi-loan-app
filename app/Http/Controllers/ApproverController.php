<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\LoanApplication;
use App\Models\LoanAuditTrail;
use App\Services\RepaymentScheduleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApproverController extends Controller
{
    public function dashboard()
    {
        $recommended = LoanApplication::where('status', 'recommended')->with('applicant', 'loanProduct', 'loanOfficer')->latest()->get();
        $myDecisions = LoanApplication::where('approver_id', Auth::id())
            ->whereIn('status', ['approved', 'disbursed', 'rejected_by_approver', 'closed'])
            ->with('applicant', 'loanProduct')->latest()->get();

        $stats = [
            'awaiting' => $recommended->count(),
            'approved' => LoanApplication::where('approver_id', Auth::id())->whereIn('status', ['approved', 'disbursed'])->count(),
            'rejected' => LoanApplication::where('approver_id', Auth::id())->where('status', 'rejected_by_approver')->count(),
        ];

        return view('approver.dashboard', compact('recommended', 'myDecisions', 'stats'));
    }

    public function show(LoanApplication $loan)
    {
        $loan->load('loanProduct', 'documents', 'auditTrails.actor', 'applicant', 'loanOfficer');
        return view('approver.show', compact('loan'));
    }

    public function approve(Request $request, LoanApplication $loan, RepaymentScheduleService $scheduleService)
    {
        abort_unless($loan->status === 'recommended', 400, 'Application is not awaiting approval.');

        $data = $request->validate([
            'approved_amount' => ['required', 'numeric', 'min:1'],
            'approved_interest_rate' => ['required', 'numeric', 'min:0'],
            'approved_tenure_months' => ['required', 'integer', 'min:1'],
            'approver_remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $loan->update([
            'status' => 'approved',
            'approver_id' => Auth::id(),
            'approver_remarks' => $data['approver_remarks'] ?? null,
            'approver_action_at' => now(),
            'approved_amount' => $data['approved_amount'],
            'approved_interest_rate' => $data['approved_interest_rate'],
            'approved_tenure_months' => $data['approved_tenure_months'],
        ]);

        $scheduleService->generate($loan);

        LoanAuditTrail::create([
            'loan_application_id' => $loan->id,
            'actor_id' => Auth::id(),
            'action' => 'approved',
            'remarks' => $data['approver_remarks'] ?? 'Loan approved.',
        ]);

        AppNotification::create([
            'user_id' => $loan->applicant_id,
            'title' => 'Loan approved',
            'message' => "Congratulations! Your loan application {$loan->reference} has been approved for ₦" . number_format($data['approved_amount'], 2) . '.',
            'loan_application_id' => $loan->id,
        ]);

        return redirect()->route('approver.dashboard')->with('success', 'Loan approved and repayment schedule generated.');
    }

    public function reject(Request $request, LoanApplication $loan)
    {
        abort_unless($loan->status === 'recommended', 400, 'Application is not awaiting approval.');

        $data = $request->validate(['approver_remarks' => ['required', 'string', 'max:1000']]);

        $loan->update([
            'status' => 'rejected_by_approver',
            'approver_id' => Auth::id(),
            'approver_remarks' => $data['approver_remarks'],
            'approver_action_at' => now(),
        ]);

        LoanAuditTrail::create([
            'loan_application_id' => $loan->id,
            'actor_id' => Auth::id(),
            'action' => 'rejected_by_approver',
            'remarks' => $data['approver_remarks'],
        ]);

        AppNotification::create([
            'user_id' => $loan->applicant_id,
            'title' => 'Application rejected',
            'message' => "Your loan application {$loan->reference} was not approved: {$data['approver_remarks']}",
            'loan_application_id' => $loan->id,
        ]);

        return redirect()->route('approver.dashboard')->with('success', 'Application rejected.');
    }

    public function disburse(LoanApplication $loan)
    {
        abort_unless($loan->status === 'approved', 400, 'Only approved loans can be disbursed.');

        $loan->update(['status' => 'disbursed', 'disbursed_at' => now()]);

        LoanAuditTrail::create([
            'loan_application_id' => $loan->id,
            'actor_id' => Auth::id(),
            'action' => 'disbursed',
            'remarks' => 'Funds disbursed to applicant.',
        ]);

        AppNotification::create([
            'user_id' => $loan->applicant_id,
            'title' => 'Loan disbursed',
            'message' => "Your loan {$loan->reference} has been disbursed. Check your repayment schedule.",
            'loan_application_id' => $loan->id,
        ]);

        return back()->with('success', 'Loan marked as disbursed.');
    }
}
