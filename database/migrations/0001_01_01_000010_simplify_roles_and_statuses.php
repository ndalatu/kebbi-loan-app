<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ---- 1. Widen the users.role column so both old and new values fit ----
        DB::statement("ALTER TABLE users MODIFY role VARCHAR(20) NOT NULL DEFAULT 'applicant'");

        // Merge both old staff roles into a single 'officer' role
        DB::table('users')->where('role', 'loan_officer')->update(['role' => 'officer']);
        DB::table('users')->where('role', 'approver')->update(['role' => 'officer']);

        DB::statement("ALTER TABLE users MODIFY role ENUM('applicant','officer','admin') NOT NULL DEFAULT 'applicant'");

        // ---- 2. Widen loan_applications.status and fold approver data into the officer fields ----
        DB::statement("ALTER TABLE loan_applications MODIFY status VARCHAR(30) NOT NULL DEFAULT 'pending'");

        // Anything that was recommended (awaiting a separate approver) is now just "under review"
        DB::table('loan_applications')->where('status', 'recommended')->update(['status' => 'under_review']);
        // Both old rejection points collapse into a single "rejected" status
        DB::table('loan_applications')->whereIn('status', ['rejected_by_officer', 'rejected_by_approver'])->update(['status' => 'rejected']);

        // If an approver had already acted on a record, fold that into the officer_* columns
        // so the person and remarks who made the final call are preserved.
        DB::table('loan_applications')->whereNotNull('approver_id')->update([
            'loan_officer_id' => DB::raw('COALESCE(approver_id, loan_officer_id)'),
            'officer_remarks' => DB::raw('COALESCE(approver_remarks, officer_remarks)'),
            'officer_action_at' => DB::raw('COALESCE(approver_action_at, officer_action_at)'),
        ]);

        DB::statement("ALTER TABLE loan_applications MODIFY status ENUM('pending','under_review','approved','rejected','disbursed','closed') NOT NULL DEFAULT 'pending'");

        // ---- 3. Drop the now-unused approver columns ----
        Schema::table('loan_applications', function (Blueprint $table) {
            $table->dropForeign(['approver_id']);
            $table->dropColumn(['approver_id', 'approver_remarks', 'approver_action_at']);
        });
    }

    public function down(): void
    {
        Schema::table('loan_applications', function (Blueprint $table) {
            $table->foreignId('approver_id')->nullable()->after('officer_action_at')->constrained('users')->nullOnDelete();
            $table->text('approver_remarks')->nullable()->after('approver_id');
            $table->timestamp('approver_action_at')->nullable()->after('approver_remarks');
        });

        DB::statement("ALTER TABLE loan_applications MODIFY status VARCHAR(30) NOT NULL DEFAULT 'pending'");
        DB::statement("ALTER TABLE loan_applications MODIFY status ENUM('pending','under_review','recommended','rejected_by_officer','approved','rejected_by_approver','disbursed','closed') NOT NULL DEFAULT 'pending'");

        DB::statement("ALTER TABLE users MODIFY role VARCHAR(20) NOT NULL DEFAULT 'applicant'");
        DB::statement("ALTER TABLE users MODIFY role ENUM('applicant','loan_officer','approver','admin') NOT NULL DEFAULT 'applicant'");
    }
};
