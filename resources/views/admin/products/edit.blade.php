<x-app-layout title="Edit Loan Product">
    <div class="max-w-xl bg-white rounded-xl border border-gray-200 p-6">
        <form method="POST" action="{{ route('admin.products.update', $product) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Product Name</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-2">{{ old('description', $product->description) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Interest Rate (% p.a.)</label>
                <input type="number" step="0.01" name="interest_rate" value="{{ old('interest_rate', $product->interest_rate) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Min Amount (₦)</label>
                    <input type="number" step="0.01" name="min_amount" value="{{ old('min_amount', $product->min_amount) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Max Amount (₦)</label>
                    <input type="number" step="0.01" name="max_amount" value="{{ old('max_amount', $product->max_amount) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Min Tenure (months)</label>
                    <input type="number" name="min_tenure_months" value="{{ old('min_tenure_months', $product->min_tenure_months) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Max Tenure (months)</label>
                    <input type="number" name="max_tenure_months" value="{{ old('max_tenure_months', $product->max_tenure_months) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                    <option value="active" {{ $product->status === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $product->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <button class="bg-brand-green text-white font-medium px-6 py-2.5 rounded-lg hover:bg-green-800">Update Product</button>
        </form>
    </div>
</x-app-layout>
