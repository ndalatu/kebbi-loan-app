<x-app-layout title="Apply for a Loan">
    <div class="max-w-3xl bg-white rounded-xl border border-gray-200 p-6">
        <form method="POST" action="{{ route('applicant.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <h3 class="font-semibold text-gray-700 mb-3">Loan Details</h3>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Loan Product</label>
                        <select name="loan_product_id" id="loan_product_id" required class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand-green focus:ring-brand-green">
                            <option value="">Select a product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                    data-min="{{ $product->min_amount }}" data-max="{{ $product->max_amount }}"
                                    data-mintenure="{{ $product->min_tenure_months }}" data-maxtenure="{{ $product->max_tenure_months }}"
                                    data-rate="{{ $product->interest_rate }}">
                                    {{ $product->name }} ({{ $product->interest_rate }}% p.a.)
                                </option>
                            @endforeach
                        </select>
                        <p id="product-hint" class="text-xs text-gray-400 mt-1"></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Amount Requested (₦)</label>
                        <input type="number" step="0.01" name="amount_requested" value="{{ old('amount_requested') }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand-green focus:ring-brand-green">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tenure (months)</label>
                        <input type="number" name="tenure_months" value="{{ old('tenure_months') }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand-green focus:ring-brand-green">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Purpose of Loan</label>
                        <input type="text" name="purpose" value="{{ old('purpose') }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand-green focus:ring-brand-green">
                    </div>
                </div>
            </div>

            <div>
                <h3 class="font-semibold text-gray-700 mb-3">Employment & Income</h3>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Employment Status</label>
                        <input type="text" name="employment_status" value="{{ old('employment_status') }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand-green focus:ring-brand-green">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Employer Name</label>
                        <input type="text" name="employer_name" value="{{ old('employer_name') }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand-green focus:ring-brand-green">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Monthly Income (₦)</label>
                        <input type="number" step="0.01" name="monthly_income" value="{{ old('monthly_income') }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand-green focus:ring-brand-green">
                    </div>
                </div>
            </div>

            <div>
                <h3 class="font-semibold text-gray-700 mb-3">Guarantor Information</h3>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Guarantor Name</label>
                        <input type="text" name="guarantor_name" value="{{ old('guarantor_name') }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand-green focus:ring-brand-green">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Guarantor Phone</label>
                        <input type="text" name="guarantor_phone" value="{{ old('guarantor_phone') }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand-green focus:ring-brand-green">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Guarantor Address</label>
                        <input type="text" name="guarantor_address" value="{{ old('guarantor_address') }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand-green focus:ring-brand-green">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Relationship</label>
                        <input type="text" name="guarantor_relationship" value="{{ old('guarantor_relationship') }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand-green focus:ring-brand-green">
                    </div>
                </div>
            </div>

            <div>
                <h3 class="font-semibold text-gray-700 mb-3">Bank Details (for Disbursement)</h3>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                        <select name="bank_name" required class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand-green focus:ring-brand-green">
                            <option value="">Select your bank</option>
                            @foreach(\App\Support\NigerianBanks::list() as $bank)
                                <option value="{{ $bank }}" {{ old('bank_name') === $bank ? 'selected' : '' }}>{{ $bank }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                        <input type="text" name="account_number" value="{{ old('account_number') }}" required maxlength="10" pattern="[0-9]{10}" inputmode="numeric" placeholder="10-digit NUBAN account number" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand-green focus:ring-brand-green">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Bank Verification Number (BVN)</label>
                        <input type="text" name="bvn" value="{{ old('bvn') }}" required maxlength="11" pattern="[0-9]{11}" inputmode="numeric" placeholder="11-digit BVN" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand-green focus:ring-brand-green">
                        <p class="text-xs text-gray-400 mt-1">Your BVN is used only to verify your identity and is kept confidential.</p>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="font-semibold text-gray-700 mb-3">Supporting Documents</h3>
                <input type="file" name="documents[]" multiple class="w-full text-sm border border-gray-300 rounded-lg px-3 py-2 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:bg-green-50 file:text-brand-green file:text-sm file:font-medium">
                <p class="text-xs text-gray-400 mt-1">Upload ID card, proof of income, etc. PDF/JPG/PNG, max 5MB each.</p>
            </div>

            <button type="submit" class="bg-brand-green text-white font-medium px-6 py-2.5 rounded-lg hover:bg-green-800">Submit Application</button>
        </form>
    </div>

    <script>
        const select = document.getElementById('loan_product_id');
        const hint = document.getElementById('product-hint');
        select.addEventListener('change', () => {
            const opt = select.options[select.selectedIndex];
            if (opt.value) {
                hint.textContent = `Amount: ₦${Number(opt.dataset.min).toLocaleString()} - ₦${Number(opt.dataset.max).toLocaleString()} | Tenure: ${opt.dataset.mintenure}-${opt.dataset.maxtenure} months | Rate: ${opt.dataset.rate}% p.a.`;
            } else {
                hint.textContent = '';
            }
        });
    </script>
</x-app-layout>
