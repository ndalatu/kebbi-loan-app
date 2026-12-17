<x-app-layout title="Loan Products">
    <div class="flex items-center justify-between mb-4">
        <h2 class="font-semibold text-gray-700">Loan Products</h2>
        <a href="{{ route('admin.products.create') }}" class="bg-brand-green text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-green-800">+ Add Product</a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-left">
                <tr><th class="px-4 py-3">Name</th><th class="px-4 py-3">Rate</th><th class="px-4 py-3">Amount Range</th><th class="px-4 py-3">Tenure Range</th><th class="px-4 py-3">Status</th><th class="px-4 py-3"></th></tr>
            </thead>
            <tbody>
                @foreach($products as $p)
                    <tr class="border-t border-gray-100">
                        <td class="px-4 py-3 font-medium">{{ $p->name }}</td>
                        <td class="px-4 py-3">{{ $p->interest_rate }}% p.a.</td>
                        <td class="px-4 py-3">₦{{ number_format($p->min_amount) }} - ₦{{ number_format($p->max_amount) }}</td>
                        <td class="px-4 py-3">{{ $p->min_tenure_months }} - {{ $p->max_tenure_months }} months</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $p->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}">{{ ucfirst($p->status) }}</span>
                        </td>
                        <td class="px-4 py-3"><a href="{{ route('admin.products.edit', $p) }}" class="text-brand-green font-medium">Edit</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
