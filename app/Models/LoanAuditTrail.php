<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoanAuditTrail extends Model
{
    protected $fillable = ['loan_application_id', 'actor_id', 'action', 'remarks'];

    public function loanApplication()
    {
        return $this->belongsTo(LoanApplication::class);
    }

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
