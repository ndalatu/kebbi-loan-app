<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RepaymentSchedule extends Model
{
    protected $fillable = [
        'loan_application_id', 'installment_no', 'due_date', 'principal_amount',
        'interest_amount', 'total_amount', 'amount_paid', 'status', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'paid_at' => 'datetime',
        ];
    }

    public function loanApplication()
    {
        return $this->belongsTo(LoanApplication::class);
    }
}
