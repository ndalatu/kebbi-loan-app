<?php

namespace Database\Seeders;

use App\Models\LoanProduct;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Core staff accounts
        User::create([
            'name' => 'System Administrator',
            'email' => 'admin@kebbihomesavings.com',
            'password' => Hash::make('Password123!'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'Amina Sani',
            'email' => 'officer@kebbihomesavings.com',
            'password' => Hash::make('Password123!'),
            'role' => 'loan_officer',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'Ibrahim Musa',
            'email' => 'approver@kebbihomesavings.com',
            'password' => Hash::make('Password123!'),
            'role' => 'approver',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'Test Applicant',
            'email' => 'applicant@kebbihomesavings.com',
            'password' => Hash::make('Password123!'),
            'role' => 'applicant',
            'status' => 'active',
        ]);

        // Sample loan products
        LoanProduct::create([
            'name' => 'Home Renovation Loan',
            'description' => 'Short to medium term loan for home repairs and renovation.',
            'interest_rate' => 12.5,
            'min_amount' => 50000,
            'max_amount' => 2000000,
            'min_tenure_months' => 6,
            'max_tenure_months' => 36,
            'status' => 'active',
        ]);

        LoanProduct::create([
            'name' => 'Salary Advance Loan',
            'description' => 'Quick loan for salaried members repayable within 12 months.',
            'interest_rate' => 8,
            'min_amount' => 20000,
            'max_amount' => 500000,
            'min_tenure_months' => 1,
            'max_tenure_months' => 12,
            'status' => 'active',
        ]);

        LoanProduct::create([
            'name' => 'Home Purchase / Mortgage Loan',
            'description' => 'Long term loan for purchase of residential property.',
            'interest_rate' => 15,
            'min_amount' => 1000000,
            'max_amount' => 20000000,
            'min_tenure_months' => 24,
            'max_tenure_months' => 240,
            'status' => 'active',
        ]);
    }
}
