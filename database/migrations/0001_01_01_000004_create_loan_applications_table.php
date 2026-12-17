<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_applications', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('applicant_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('loan_product_id')->constrained('loan_products');
            $table->decimal('amount_requested', 15, 2);
            $table->unsignedInteger('tenure_months');
            $table->string('purpose');
            $table->string('employment_status')->nullable();
            $table->string('employer_name')->nullable();
            $table->decimal('monthly_income', 15, 2)->nullable();
            $table->string('guarantor_name')->nullable();
            $table->string('guarantor_phone')->nullable();
            $table->string('guarantor_address')->nullable();
            $table->string('guarantor_relationship')->nullable();

            $table->enum('status', [
                'pending',
                'under_review',
                'recommended',
                'rejected_by_officer',
                'approved',
                'rejected_by_approver',
                'disbursed',
                'closed',
            ])->default('pending');

            $table->foreignId('loan_officer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('officer_remarks')->nullable();
            $table->timestamp('officer_action_at')->nullable();

            $table->foreignId('approver_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('approver_remarks')->nullable();
            $table->timestamp('approver_action_at')->nullable();

            $table->decimal('approved_amount', 15, 2)->nullable();
            $table->decimal('approved_interest_rate', 5, 2)->nullable();
            $table->unsignedInteger('approved_tenure_months')->nullable();
            $table->timestamp('disbursed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_applications');
    }
};
