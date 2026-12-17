<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'phone', 'password', 'role', 'status',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Role helpers
    public function isApplicant(): bool { return $this->role === 'applicant'; }
    public function isLoanOfficer(): bool { return $this->role === 'loan_officer'; }
    public function isApprover(): bool { return $this->role === 'approver'; }
    public function isAdmin(): bool { return $this->role === 'admin'; }

    public function loanApplications()
    {
        return $this->hasMany(LoanApplication::class, 'applicant_id');
    }

    public function reviewedApplications()
    {
        return $this->hasMany(LoanApplication::class, 'loan_officer_id');
    }

    public function approvedApplications()
    {
        return $this->hasMany(LoanApplication::class, 'approver_id');
    }

    public function notifications_app()
    {
        return $this->hasMany(AppNotification::class, 'user_id')->latest();
    }
}
