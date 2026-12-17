<x-app-layout title="Application {{ $loan->reference }}">
    <div class="mb-4"><a href="{{ route('admin.applications') }}" class="text-sm text-brand-green">&larr; Back to all applications</a></div>

    <x-loan-progress :loan="$loan" />

    <div class="grid lg:grid-cols-3 gap-6 mt-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-semibold text-lg">{{ $loan->reference }}</h2>
                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $loan->statusBadge() }}">{{ $loan->statusLabel() }}</span>
                </div>
                <dl class="grid grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-gray-400">Applicant</dt><dd class="font-medium">{{ $loan->applicant->name }} ({{ $loan->applicant->email }})</dd></div>
                    <div><dt class="text-gray-400">Product</dt><dd class="font-medium">{{ $loan->loanProduct->name }}</dd></div>
                    <div><dt class="text-gray-400">Amount Requested</dt><dd class="font-medium">₦{{ number_format($loan->amount_requested, 2) }}</dd></div>
                    <div><dt class="text-gray-400">Loan Officer</dt><dd class="font-medium">{{ $loan->loanOfficer->name ?? '-' }}</dd></div>
                    <div><dt class="text-gray-400">Approver</dt><dd class="font-medium">{{ $loan->approver->name ?? '-' }}</dd></div>
                    @if($loan->approved_amount)
                        <div><dt class="text-gray-400">Approved Amount</dt><dd class="font-medium text-green-700">₦{{ number_format($loan->approved_amount, 2) }}</dd></div>
                    @endif
                </dl>
                @if($loan->officer_remarks)<div class="mt-4 p-3 bg-blue-50 rounded-lg text-sm"><strong>Officer:</strong> {{ $loan->officer_remarks }}</div>@endif
                @if($loan->approver_remarks)<div class="mt-2 p-3 bg-indigo-50 rounded-lg text-sm"><strong>Approver:</strong> {{ $loan->approver_remarks }}</div>@endif
                <div class="mt-2 p-3 bg-gray-50 rounded-lg text-sm"><strong>Bank Details:</strong> {{ $loan->bank_name }} - Acct: {{ $loan->account_number }} - BVN: {{ $loan->bvn }}</div>

                @if(in_array($loan->status, ['approved', 'disbursed']))
                    <a href="{{ route('repayment.show', $loan) }}" class="inline-block mt-4 text-brand-green font-medium text-sm">View Repayment Schedule &rarr;</a>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-6 h-fit">
            <h3 class="font-semibold mb-4">Timeline</h3>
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
