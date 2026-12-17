<?php

namespace App\Http\Controllers;

use App\Models\LoanApplication;
use App\Models\LoanProduct;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_applications' => LoanApplication::count(),
            'pending' => LoanApplication::whereIn('status', ['pending', 'under_review', 'recommended'])->count(),
            'approved' => LoanApplication::whereIn('status', ['approved', 'disbursed'])->count(),
            'rejected' => LoanApplication::whereIn('status', ['rejected_by_officer', 'rejected_by_approver'])->count(),
            'total_disbursed' => LoanApplication::where('status', 'disbursed')->sum('approved_amount'),
            'total_users' => User::count(),
            'total_products' => LoanProduct::count(),
        ];

        $recentApplications = LoanApplication::with('applicant', 'loanProduct')->latest()->take(10)->get();

        return view('admin.dashboard', compact('stats', 'recentApplications'));
    }

    // ---- Users ----
    public function users()
    {
        $users = User::latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', 'in:applicant,loan_officer,approver,admin'],
            'password' => ['required', 'min:8'],
        ]);

        $data['password'] = Hash::make($data['password']);
        User::create($data);

        return redirect()->route('admin.users')->with('success', 'User created successfully.');
    }

    public function toggleUserStatus(User $user)
    {
        $user->update(['status' => $user->status === 'active' ? 'suspended' : 'active']);
        return back()->with('success', 'User status updated.');
    }

    // ---- Loan products ----
    public function products()
    {
        $products = LoanProduct::latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function createProduct()
    {
        return view('admin.products.create');
    }

    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'interest_rate' => ['required', 'numeric', 'min:0'],
            'min_amount' => ['required', 'numeric', 'min:0'],
            'max_amount' => ['required', 'numeric', 'gte:min_amount'],
            'min_tenure_months' => ['required', 'integer', 'min:1'],
            'max_tenure_months' => ['required', 'integer', 'gte:min_tenure_months'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        LoanProduct::create($data);

        return redirect()->route('admin.products')->with('success', 'Loan product created.');
    }

    public function editProduct(LoanProduct $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function updateProduct(Request $request, LoanProduct $product)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'interest_rate' => ['required', 'numeric', 'min:0'],
            'min_amount' => ['required', 'numeric', 'min:0'],
            'max_amount' => ['required', 'numeric', 'gte:min_amount'],
            'min_tenure_months' => ['required', 'integer', 'min:1'],
            'max_tenure_months' => ['required', 'integer', 'gte:min_tenure_months'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $product->update($data);

        return redirect()->route('admin.products')->with('success', 'Loan product updated.');
    }

    // ---- Applications (read-only oversight) ----
    public function applications(Request $request)
    {
        $query = LoanApplication::with('applicant', 'loanProduct', 'loanOfficer', 'approver')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $applications = $query->paginate(20)->withQueryString();

        return view('admin.applications.index', compact('applications'));
    }

    public function showApplication(LoanApplication $loan)
    {
        $loan->load('loanProduct', 'documents', 'auditTrails.actor', 'applicant', 'loanOfficer', 'approver', 'repaymentSchedules');
        return view('admin.applications.show', compact('loan'));
    }
}
