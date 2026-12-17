<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\LoanApplication;
use App\Models\LoanAuditTrail;
use App\Models\LoanDocument;
use App\Models\LoanProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ApplicantController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $applications = $user->loanApplications()->with('loanProduct')->latest()->get();

        $stats = [
            'total' => $applications->count(),
            'pending' => $applications->whereIn('status', ['pending', 'under_review', 'recommended'])->count(),
            'approved' => $applications->whereIn('status', ['approved', 'disbursed'])->count(),
            'rejected' => $applications->whereIn('status', ['rejected_by_officer', 'rejected_by_approver'])->count(),
        ];

        return view('applicant.dashboard', compact('applications', 'stats'));
    }

    public function create()
    {
        $products = LoanProduct::where('status', 'active')->get();
        return view('applicant.create', compact('products'));
    }

    public function store(Request $request)
    {
        $product = LoanProduct::findOrFail($request->loan_product_id);

        $data = $request->validate([
            'loan_product_id' => ['required', 'exists:loan_products,id'],
            'amount_requested' => ['required', 'numeric', "min:{$product->min_amount}", "max:{$product->max_amount}"],
            'tenure_months' => ['required', 'integer', "min:{$product->min_tenure_months}", "max:{$product->max_tenure_months}"],
            'purpose' => ['required', 'string', 'max:255'],
            'employment_status' => ['nullable', 'string', 'max:255'],
            'employer_name' => ['nullable', 'string', 'max:255'],
            'monthly_income' => ['nullable', 'numeric'],
            'guarantor_name' => ['required', 'string', 'max:255'],
            'guarantor_phone' => ['required', 'string', 'max:30'],
            'guarantor_address' => ['required', 'string', 'max:255'],
            'guarantor_relationship' => ['required', 'string', 'max:255'],
            'bank_name' => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'digits:10'],
            'bvn' => ['required', 'digits:11'],
            'documents.*' => ['nullable', 'file', 'max:5120', 'mimes:pdf,jpg,jpeg,png'],
        ]);

        $data['reference'] = 'LN-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        $data['applicant_id'] = Auth::id();
        $data['status'] = 'pending';

        $loan = LoanApplication::create($data);

        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                $path = $file->store('loan_documents/' . $loan->id, 'public');
                LoanDocument::create([
                    'loan_application_id' => $loan->id,
                    'document_type' => $file->getClientOriginalExtension(),
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                ]);
            }
        }

        LoanAuditTrail::create([
            'loan_application_id' => $loan->id,
            'actor_id' => Auth::id(),
            'action' => 'submitted',
            'remarks' => 'Application submitted by applicant.',
        ]);

        return redirect()->route('applicant.show', $loan)->with('success', 'Loan application submitted successfully. Reference: ' . $loan->reference);
    }

    public function show(LoanApplication $loan)
    {
        abort_unless($loan->applicant_id === Auth::id(), 403);
        $loan->load('loanProduct', 'documents', 'auditTrails.actor', 'repaymentSchedules', 'loanOfficer', 'approver');
        return view('applicant.show', compact('loan'));
    }

    public function notifications()
    {
        $notifications = AppNotification::where('user_id', Auth::id())->latest()->paginate(20);
        AppNotification::where('user_id', Auth::id())->where('is_read', false)->update(['is_read' => true]);
        return view('applicant.notifications', compact('notifications'));
    }
}
