<x-app-layout title="My Dashboard">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="text-sm text-gray-500">Total Applications</div>
            <div class="text-2xl font-bold text-gray-800">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="text-sm text-gray-500">In Progress</div>
            <div class="text-2xl font-bold text-blue-600">{{ $stats['pending'] }}</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="text-sm text-gray-500">Approved</div>
            <div class="text-2xl font-bold text-green-600">{{ $stats['approved'] }}</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="text-sm text-gray-500">Rejected</div>
            <div class="text-2xl font-bold text-red-600">{{ $stats['rejected'] }}</div>
        </div>
    </div>

    <div class="flex items-center justify-between mb-4">
        <h2 class="font-semibold text-gray-700">My Loan Applications</h2>
        <a href="{{ route('applicant.create') }}" class="bg-brand-green text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-green-800">+ Apply for a Loan</a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-left">
                <tr>
                    <th class="px-4 py-3">Reference</th>
                    <th class="px-4 py-3">Product</th>
                    <th class="px-4 py-3">Amount</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($applications as $app)
                    <tr class="border-t border-gray-100">
                        <td class="px-4 py-3 font-medium">{{ $app->reference }}</td>
                        <td class="px-4 py-3">{{ $app->loanProduct->name }}</td>
                        <td class="px-4 py-3">₦{{ number_format($app->amount_requested, 2) }}</td>
                        <td class="px-4 py-3"><span class="px-2 py-1 rounded-full text-xs font-medium {{ $app->statusBadge() }}">{{ $app->statusLabel() }}</span></td>
                        <td class="px-4 py-3 text-gray-500">{{ $app->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3"><a href="{{ route('applicant.show', $app) }}" class="text-brand-green font-medium">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">No loan applications yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
