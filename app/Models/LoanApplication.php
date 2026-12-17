<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference', 'applicant_id', 'loan_product_id', 'amount_requested', 'tenure_months',
        'purpose', 'employment_status', 'employer_name', 'monthly_income',
        'guarantor_name', 'guarantor_phone', 'guarantor_address', 'guarantor_relationship',
        'bank_name', 'account_number', 'bvn',
        'status', 'loan_officer_id', 'officer_remarks', 'officer_action_at',
        'approver_id', 'approver_remarks', 'approver_action_at',
        'approved_amount', 'approved_interest_rate', 'approved_tenure_months', 'disbursed_at',
    ];

    protected function casts(): array
    {
        return [
            'officer_action_at' => 'datetime',
            'approver_action_at' => 'datetime',
            'disbursed_at' => 'datetime',
        ];
    }

    public function applicant()
    {
        return $this->belongsTo(User::class, 'applicant_id');
    }

    public function loanProduct()
    {
        return $this->belongsTo(LoanProduct::class);
    }

    public function loanOfficer()
    {
        return $this->belongsTo(User::class, 'loan_officer_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approver_id');
    }

    public function documents()
    {
        return $this->hasMany(LoanDocument::class);
    }

    public function auditTrails()
    {
        return $this->hasMany(LoanAuditTrail::class)->latest();
    }

    public function repaymentSchedules()
    {
        return $this->hasMany(RepaymentSchedule::class)->orderBy('installment_no');
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'under_review' => 'bg-blue-100 text-blue-800',
            'recommended' => 'bg-indigo-100 text-indigo-800',
            'approved' => 'bg-green-100 text-green-800',
            'disbursed' => 'bg-emerald-100 text-emerald-800',
            'closed' => 'bg-gray-200 text-gray-700',
            'rejected_by_officer', 'rejected_by_approver' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function statusLabel(): string
    {
        return ucwords(str_replace('_', ' ', $this->status));
    }

    public function totalOutstanding(): float
    {
        return $this->repaymentSchedules->sum(fn ($r) => $r->total_amount - $r->amount_paid);
    }
}
