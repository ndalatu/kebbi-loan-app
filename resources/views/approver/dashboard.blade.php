<x-app-layout title="Approver Dashboard">
    <div class="grid grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="text-sm text-gray-500">Awaiting Decision</div>
            <div class="text-2xl font-bold text-indigo-600">{{ $stats['awaiting'] }}</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="text-sm text-gray-500">Approved by me</div>
            <div class="text-2xl font-bold text-green-600">{{ $stats['approved'] }}</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="text-sm text-gray-500">Rejected by me</div>
            <div class="text-2xl font-bold text-red-600">{{ $stats['rejected'] }}</div>
        </div>
    </div>

    <h2 class="font-semibold text-gray-700 mb-3">Recommended Applications</h2>
    <div class="bg-white rounded-xl border border-gray-200 overflow-x-auto mb-8">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-left">
                <tr><th class="px-4 py-3">Reference</th><th class="px-4 py-3">Applicant</th><th class="px-4 py-3">Officer</th><th class="px-4 py-3">Amount</th><th class="px-4 py-3"></th></tr>
            </thead>
            <tbody>
                @forelse($recommended as $app)
                    <tr class="border-t border-gray-100">
                        <td class="px-4 py-3 font-medium">{{ $app->reference }}</td>
                        <td class="px-4 py-3">{{ $app->applicant->name }}</td>
                        <td class="px-4 py-3">{{ $app->loanOfficer->name ?? '-' }}</td>
                        <td class="px-4 py-3">₦{{ number_format($app->amount_requested, 2) }}</td>
                        <td class="px-4 py-3"><a href="{{ route('approver.show', $app) }}" class="text-brand-green font-medium">Review</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">No applications awaiting decision.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h2 class="font-semibold text-gray-700 mb-3">My Decisions</h2>
    <div class="bg-white rounded-xl border border-gray-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-left">
                <tr><th class="px-4 py-3">Reference</th><th class="px-4 py-3">Applicant</th><th class="px-4 py-3">Status</th><th class="px-4 py-3"></th></tr>
            </thead>
            <tbody>
                @forelse($myDecisions as $app)
                    <tr class="border-t border-gray-100">
                        <td class="px-4 py-3 font-medium">{{ $app->reference }}</td>
                        <td class="px-4 py-3">{{ $app->applicant->name }}</td>
                        <td class="px-4 py-3"><span class="px-2 py-1 rounded-full text-xs font-medium {{ $app->statusBadge() }}">{{ $app->statusLabel() }}</span></td>
                        <td class="px-4 py-3"><a href="{{ route('approver.show', $app) }}" class="text-brand-green font-medium">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-gray-400">No decisions made yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
