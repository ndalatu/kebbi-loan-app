<x-app-layout title="Admin Dashboard">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="text-sm text-gray-500">Total Applications</div>
            <div class="text-2xl font-bold text-gray-800">{{ $stats['total_applications'] }}</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="text-sm text-gray-500">Pending</div>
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
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="text-sm text-gray-500">Total Disbursed</div>
            <div class="text-2xl font-bold text-emerald-700">₦{{ number_format($stats['total_disbursed'], 2) }}</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="text-sm text-gray-500">Registered Users</div>
            <div class="text-2xl font-bold text-gray-800">{{ $stats['total_users'] }}</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="text-sm text-gray-500">Loan Products</div>
            <div class="text-2xl font-bold text-gray-800">{{ $stats['total_products'] }}</div>
        </div>
    </div>

    <h2 class="font-semibold text-gray-700 mb-3">Recent Applications</h2>
    <div class="bg-white rounded-xl border border-gray-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-left">
                <tr><th class="px-4 py-3">Reference</th><th class="px-4 py-3">Applicant</th><th class="px-4 py-3">Product</th><th class="px-4 py-3">Amount</th><th class="px-4 py-3">Status</th><th class="px-4 py-3"></th></tr>
            </thead>
            <tbody>
                @foreach($recentApplications as $app)
                    <tr class="border-t border-gray-100">
                        <td class="px-4 py-3 font-medium">{{ $app->reference }}</td>
                        <td class="px-4 py-3">{{ $app->applicant->name }}</td>
                        <td class="px-4 py-3">{{ $app->loanProduct->name }}</td>
                        <td class="px-4 py-3">₦{{ number_format($app->amount_requested, 2) }}</td>
                        <td class="px-4 py-3"><span class="px-2 py-1 rounded-full text-xs font-medium {{ $app->statusBadge() }}">{{ $app->statusLabel() }}</span></td>
                        <td class="px-4 py-3"><a href="{{ route('admin.applications.show', $app) }}" class="text-brand-green font-medium">View</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
