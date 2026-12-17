<x-app-layout title="Approve Application {{ $loan->reference }}">
    <div class="mb-4"><a href="{{ route('approver.dashboard') }}" class="text-sm text-brand-green">&larr; Back to dashboard</a></div>

    <x-loan-progress :loan="$loan" />

    <div class="grid lg:grid-cols-3 gap-6 mt-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-semibold text-lg">{{ $loan->reference }}</h2>
                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $loan->statusBadge() }}">{{ $loan->statusLabel() }}</span>
                </div>
                <dl class="grid grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-gray-400">Applicant</dt><dd class="font-medium">{{ $loan->applicant->name }}</dd></div>
                    <div><dt class="text-gray-400">Product</dt><dd class="font-medium">{{ $loan->loanProduct->name }}</dd></div>
                    <div><dt class="text-gray-400">Amount Requested</dt><dd class="font-medium">₦{{ number_format($loan->amount_requested, 2) }}</dd></div>
                    <div><dt class="text-gray-400">Tenure Requested</dt><dd class="font-medium">{{ $loan->tenure_months }} months</dd></div>
                    <div><dt class="text-gray-400">Loan Officer</dt><dd class="font-medium">{{ $loan->loanOfficer->name ?? '-' }}</dd></div>
                </dl>
                <div class="mt-4 p-3 bg-blue-50 rounded-lg text-sm"><strong>Officer remarks:</strong> {{ $loan->officer_remarks }}</div>
                <div class="mt-2 p-3 bg-gray-50 rounded-lg text-sm"><strong>Bank Details:</strong> {{ $loan->bank_name }} - Acct: {{ $loan->account_number }} - BVN: {{ $loan->bvn }}</div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="font-semibold mb-3">Documents</h3>
                @forelse($loan->documents as $doc)
                    <a href="{{ Storage::url($doc->file_path) }}" target="_blank" class="block text-sm text-brand-green py-1">{{ $doc->original_name }}</a>
                @empty
                    <p class="text-sm text-gray-400">No documents uploaded.</p>
                @endforelse
            </div>

            @if($loan->status === 'recommended')
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h3 class="font-semibold mb-3">Approve with final terms</h3>
                    <form method="POST" action="{{ route('approver.approve', $loan) }}" class="space-y-3 mb-6">
                        @csrf
                        <div class="grid md:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Approved Amount (₦)</label>
                                <input type="number" step="0.01" name="approved_amount" value="{{ $loan->amount_requested }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Interest Rate (% p.a.)</label>
                                <input type="number" step="0.01" name="approved_interest_rate" value="{{ $loan->loanProduct->interest_rate }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Tenure (months)</label>
                                <input type="number" name="approved_tenure_months" value="{{ $loan->tenure_months }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                            </div>
                        </div>
                        <textarea name="approver_remarks" rows="2" placeholder="Remarks (optional)" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"></textarea>
                        <button class="bg-brand-green text-white px-4 py-2 rounded-lg text-sm font-medium">Approve Loan</button>
                    </form>
                    <form method="POST" action="{{ route('approver.reject', $loan) }}" class="space-y-3">
                        @csrf
                        <textarea name="approver_remarks" rows="2" placeholder="Reason for rejection (required)" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"></textarea>
                        <button class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium">Reject Application</button>
                    </form>
                </div>
            @endif

            @if($loan->status === 'approved')
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <form method="POST" action="{{ route('approver.disburse', $loan) }}">
                        @csrf
                        <button class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm font-medium">Mark as Disbursed</button>
                    </form>
                </div>
            @endif

            @if(in_array($loan->status, ['approved', 'disbursed']))
                <a href="{{ route('repayment.show', $loan) }}" class="inline-block text-brand-green font-medium text-sm">View Repayment Schedule &rarr;</a>
            @endif
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-6 h-fit">
            <h3 class="font-semibold mb-4">Timeline</h3>
            <ol class="relative border-l border-gray-200 ml-2">
                @foreach($loan->auditTrails as $trail)
                    <li class="mb-4 ml-4">
                        <div class="absolute w-2 h-2 bg-brand-green rounded-full -left-1 mt-1.5"></div>
                        <time class="text-xs text-gray-400">{{ $trail->created_at->format('d M Y, H:i') }}</time>
                        <p class="text-sm font-medium">{{ ucwords(str_replace('_',' ', $trail->action)) }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</x-app-layout>
