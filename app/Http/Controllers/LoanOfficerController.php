<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\LoanApplication;
use App\Models\LoanAuditTrail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanOfficerController extends Controller
{
    public function dashboard()
    {
        $newApplications = LoanApplication::where('status', 'pending')->with('applicant', 'loanProduct')->latest()->get();
        $myReviews = LoanApplication::where('loan_officer_id', Auth::id())
            ->whereIn('status', ['under_review', 'recommended', 'rejected_by_officer'])
            ->with('applicant', 'loanProduct')->latest()->get();

        $stats = [
            'new' => $newApplications->count(),
            'recommended' => LoanApplication::where('loan_officer_id', Auth::id())->where('status', 'recommended')->count(),
            'rejected' => LoanApplication::where('loan_officer_id', Auth::id())->where('status', 'rejected_by_officer')->count(),
        ];

        return view('officer.dashboard', compact('newApplications', 'myReviews', 'stats'));
    }

    public function show(LoanApplication $loan)
    {
        $loan->load('loanProduct', 'documents', 'auditTrails.actor', 'applicant');

        // Claim application for review if unassigned
        if ($loan->status === 'pending' && ! $loan->loan_officer_id) {
            $loan->update(['loan_officer_id' => Auth::id(), 'status' => 'under_review']);
            LoanAuditTrail::create([
                'loan_application_id' => $loan->id,
                'actor_id' => Auth::id(),
                'action' => 'under_review',
                'remarks' => 'Application picked up for review.',
            ]);
        }

        return view('officer.show', compact('loan'));
    }

    public function recommend(Request $request, LoanApplication $loan)
    {
        abort_unless(in_array($loan->status, ['pending', 'under_review']), 400, 'Application cannot be actioned at this stage.');

        $data = $request->validate(['officer_remarks' => ['required', 'string', 'max:1000']]);

        $loan->update([
            'status' => 'recommended',
            'loan_officer_id' => Auth::id(),
            'officer_remarks' => $data['officer_remarks'],
            'officer_action_at' => now(),
        ]);

        LoanAuditTrail::create([
            'loan_application_id' => $loan->id,
            'actor_id' => Auth::id(),
            'action' => 'recommended',
            'remarks' => $data['officer_remarks'],
        ]);

        AppNotification::create([
            'user_id' => $loan->applicant_id,
            'title' => 'Application recommended',
            'message' => "Your loan application {$loan->reference} has been reviewed and recommended for approval.",
            'loan_application_id' => $loan->id,
        ]);

        return redirect()->route('officer.dashboard')->with('success', 'Application recommended for approval.');
    }

    public function reject(Request $request, LoanApplication $loan)
    {
        abort_unless(in_array($loan->status, ['pending', 'under_review']), 400, 'Application cannot be actioned at this stage.');

        $data = $request->validate(['officer_remarks' => ['required', 'string', 'max:1000']]);

        $loan->update([
            'status' => 'rejected_by_officer',
            'loan_officer_id' => Auth::id(),
            'officer_remarks' => $data['officer_remarks'],
            'officer_action_at' => now(),
        ]);

        LoanAuditTrail::create([
            'loan_application_id' => $loan->id,
            'actor_id' => Auth::id(),
            'action' => 'rejected_by_officer',
            'remarks' => $data['officer_remarks'],
        ]);

        AppNotification::create([
            'user_id' => $loan->applicant_id,
            'title' => 'Application rejected',
            'message' => "Your loan application {$loan->reference} was rejected at review stage: {$data['officer_remarks']}",
            'loan_application_id' => $loan->id,
        ]);

        return redirect()->route('officer.dashboard')->with('success', 'Application rejected.');
    }
}
