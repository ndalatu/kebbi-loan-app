<x-app-layout title="All Applications">
    <div class="flex items-center justify-between mb-4">
        <h2 class="font-semibold text-gray-700">All Loan Applications</h2>
        <form method="GET" class="flex items-center gap-2">
            <select name="status" onchange="this.form.submit()" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                <option value="">All statuses</option>
                @foreach(['pending','under_review','recommended','rejected_by_officer','approved','rejected_by_approver','disbursed','closed'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucwords(str_replace('_',' ', $s)) }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-left">
                <tr><th class="px-4 py-3">Reference</th><th class="px-4 py-3">Applicant</th><th class="px-4 py-3">Product</th><th class="px-4 py-3">Amount</th><th class="px-4 py-3">Officer</th><th class="px-4 py-3">Approver</th><th class="px-4 py-3">Status</th><th class="px-4 py-3"></th></tr>
            </thead>
            <tbody>
                @forelse($applications as $app)
                    <tr class="border-t border-gray-100">
                        <td class="px-4 py-3 font-medium">{{ $app->reference }}</td>
                        <td class="px-4 py-3">{{ $app->applicant->name }}</td>
                        <td class="px-4 py-3">{{ $app->loanProduct->name }}</td>
                        <td class="px-4 py-3">₦{{ number_format($app->amount_requested, 2) }}</td>
                        <td class="px-4 py-3">{{ $app->loanOfficer->name ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $app->approver->name ?? '-' }}</td>
                        <td class="px-4 py-3"><span class="px-2 py-1 rounded-full text-xs font-medium {{ $app->statusBadge() }}">{{ $app->statusLabel() }}</span></td>
                        <td class="px-4 py-3"><a href="{{ route('admin.applications.show', $app) }}" class="text-brand-green font-medium">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-4 py-8 text-center text-gray-400">No applications found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $applications->links() }}</div>
</x-app-layout>
