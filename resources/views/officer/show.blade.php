<x-app-layout title="Review Application {{ $loan->reference }}">
    <div class="mb-4"><a href="{{ route('officer.dashboard') }}" class="text-sm text-brand-green">&larr; Back to dashboard</a></div>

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
                    <div><dt class="text-gray-400">Tenure</dt><dd class="font-medium">{{ $loan->tenure_months }} months</dd></div>
                    <div><dt class="text-gray-400">Purpose</dt><dd class="font-medium">{{ $loan->purpose }}</dd></div>
                    <div><dt class="text-gray-400">Monthly Income</dt><dd class="font-medium">₦{{ number_format($loan->monthly_income ?? 0, 2) }}</dd></div>
                    <div><dt class="text-gray-400">Employer</dt><dd class="font-medium">{{ $loan->employer_name ?? '-' }}</dd></div>
                    <div><dt class="text-gray-400">Employment Status</dt><dd class="font-medium">{{ $loan->employment_status ?? '-' }}</dd></div>
                </dl>

                <div class="mt-4 p-3 bg-gray-50 rounded-lg text-sm">
                    <strong>Guarantor:</strong> {{ $loan->guarantor_name }} ({{ $loan->guarantor_relationship }}) - {{ $loan->guarantor_phone }}, {{ $loan->guarantor_address }}
                </div>
                <div class="mt-2 p-3 bg-gray-50 rounded-lg text-sm">
                    <strong>Bank Details:</strong> {{ $loan->bank_name }} - Acct: {{ $loan->account_number }} - BVN: {{ $loan->bvn }}
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="font-semibold mb-3">Documents</h3>
                @forelse($loan->documents as $doc)
                    <a href="{{ Storage::url($doc->file_path) }}" target="_blank" class="block text-sm text-brand-green py-1">{{ $doc->original_name }}</a>
                @empty
                    <p class="text-sm text-gray-400">No documents uploaded.</p>
                @endforelse
            </div>

            @if(in_array($loan->status, ['pending', 'under_review']))
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h3 class="font-semibold mb-3">Decision</h3>
                    <form method="POST" action="{{ route('officer.recommend', $loan) }}" class="space-y-3 mb-4">
                        @csrf
                        <textarea name="officer_remarks" rows="2" placeholder="Remarks (required)" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"></textarea>
                        <button class="bg-brand-green text-white px-4 py-2 rounded-lg text-sm font-medium">Recommend for Approval</button>
                    </form>
                    <form method="POST" action="{{ route('officer.reject', $loan) }}" class="space-y-3">
                        @csrf
                        <textarea name="officer_remarks" rows="2" placeholder="Reason for rejection (required)" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"></textarea>
                        <button class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium">Reject Application</button>
                    </form>
                </div>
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
