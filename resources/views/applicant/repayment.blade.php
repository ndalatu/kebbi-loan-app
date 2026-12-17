<x-app-layout title="Repayment Schedule - {{ $loan->reference }}">
    <div class="mb-4">
        <a href="javascript:history.back()" class="text-sm text-brand-green">&larr; Back</a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6 mb-6">
        <div class="grid md:grid-cols-4 gap-4 text-sm">
            <div><dt class="text-gray-400">Reference</dt><dd class="font-medium">{{ $loan->reference }}</dd></div>
            <div><dt class="text-gray-400">Approved Amount</dt><dd class="font-medium">₦{{ number_format($loan->approved_amount, 2) }}</dd></div>
            <div><dt class="text-gray-400">Tenure</dt><dd class="font-medium">{{ $loan->approved_tenure_months }} months</dd></div>
            <div><dt class="text-gray-400">Outstanding</dt><dd class="font-medium text-red-600">₦{{ number_format($loan->totalOutstanding(), 2) }}</dd></div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-left">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Due Date</th>
                    <th class="px-4 py-3">Principal</th>
                    <th class="px-4 py-3">Interest</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Paid</th>
                    <th class="px-4 py-3">Status</th>
                    @if(auth()->user()->role !== 'applicant')<th class="px-4 py-3"></th>@endif
                </tr>
            </thead>
            <tbody>
                @foreach($loan->repaymentSchedules as $s)
                    <tr class="border-t border-gray-100">
                        <td class="px-4 py-3">{{ $s->installment_no }}</td>
                        <td class="px-4 py-3">{{ $s->due_date->format('d M Y') }}</td>
                        <td class="px-4 py-3">₦{{ number_format($s->principal_amount, 2) }}</td>
                        <td class="px-4 py-3">₦{{ number_format($s->interest_amount, 2) }}</td>
                        <td class="px-4 py-3 font-medium">₦{{ number_format($s->total_amount, 2) }}</td>
                        <td class="px-4 py-3">₦{{ number_format($s->amount_paid, 2) }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                {{ $s->status === 'paid' ? 'bg-green-100 text-green-800' : ($s->status === 'partially_paid' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-700') }}">
                                {{ ucwords(str_replace('_',' ', $s->status)) }}
                            </span>
                        </td>
                        @if(auth()->user()->role !== 'applicant')
                            <td class="px-4 py-3">
                                @if($s->status !== 'paid')
                                    <form method="POST" action="{{ route('repayment.pay', $s) }}" class="flex gap-1">
                                        @csrf
                                        <input type="number" step="0.01" name="amount" placeholder="Amount" required class="w-24 rounded-lg border border-gray-300 px-2 py-1 text-xs">
                                        <button class="text-xs bg-brand-green text-white px-2 py-1 rounded-lg">Record</button>
                                    </form>
                                @endif
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
