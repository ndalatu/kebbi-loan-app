<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'interest_rate', 'min_amount', 'max_amount',
        'min_tenure_months', 'max_tenure_months', 'status',
    ];

    public function applications()
    {
        return $this->hasMany(LoanApplication::class);
    }
}
