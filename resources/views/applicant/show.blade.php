<x-app-layout title="Application {{ $loan->reference }}">
    <div class="mb-4">
        <a href="{{ route('applicant.dashboard') }}" class="text-sm text-brand-green">&larr; Back to dashboard</a>
    </div>

    <x-loan-progress :loan="$loan" />

    <div class="grid lg:grid-cols-3 gap-6 mt-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-semibold text-lg">{{ $loan->reference }}</h2>
                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $loan->statusBadge() }}">{{ $loan->statusLabel() }}</span>
                </div>
                <dl class="grid grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-gray-400">Product</dt><dd class="font-medium">{{ $loan->loanProduct->name }}</dd></div>
                    <div><dt class="text-gray-400">Amount Requested</dt><dd class="font-medium">₦{{ number_format($loan->amount_requested, 2) }}</dd></div>
                    <div><dt class="text-gray-400">Tenure</dt><dd class="font-medium">{{ $loan->tenure_months }} months</dd></div>
                    <div><dt class="text-gray-400">Purpose</dt><dd class="font-medium">{{ $loan->purpose }}</dd></div>
                    @if($loan->status === 'approved' || $loan->status === 'disbursed')
                        <div><dt class="text-gray-400">Approved Amount</dt><dd class="font-medium text-green-700">₦{{ number_format($loan->approved_amount, 2) }}</dd></div>
                        <div><dt class="text-gray-400">Interest Rate</dt><dd class="font-medium">{{ $loan->approved_interest_rate }}% p.a.</dd></div>
                    @endif
                </dl>

                @if($loan->officer_remarks)
                    <div class="mt-4 p-3 bg-blue-50 rounded-lg text-sm"><strong>Loan Officer remarks:</strong> {{ $loan->officer_remarks }}</div>
                @endif
                @if($loan->approver_remarks)
                    <div class="mt-2 p-3 bg-indigo-50 rounded-lg text-sm"><strong>Approver remarks:</strong> {{ $loan->approver_remarks }}</div>
                @endif
                <div class="mt-2 p-3 bg-gray-50 rounded-lg text-sm"><strong>Disbursement Bank Details:</strong> {{ $loan->bank_name }} - Acct: {{ $loan->account_number }}</div>

                @if(in_array($loan->status, ['approved', 'disbursed']))
                    <a href="{{ route('repayment.show', $loan) }}" class="inline-block mt-4 text-brand-green font-medium text-sm">View Repayment Schedule &rarr;</a>
                @endif
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="font-semibold mb-3">Documents</h3>
                @forelse($loan->documents as $doc)
                    <div class="text-sm py-1">{{ $doc->original_name }}</div>
                @empty
                    <p class="text-sm text-gray-400">No documents uploaded.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-6 h-fit">
            <h3 class="font-semibold mb-4">Application Timeline</h3>
            <ol class="relative border-l border-gray-200 ml-2">
                @foreach($loan->auditTrails as $trail)
                    <li class="mb-4 ml-4">
                        <div class="absolute w-2 h-2 bg-brand-green rounded-full -left-1 mt-1.5"></div>
                        <time class="text-xs text-gray-400">{{ $trail->created_at->format('d M Y, H:i') }}</time>
                        <p class="text-sm font-medium">{{ ucwords(str_replace('_',' ', $trail->action)) }}</p>
                        @if($trail->actor)<p class="text-xs text-gray-400">by {{ $trail->actor->name }}</p>@endif
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</x-app-layout>
