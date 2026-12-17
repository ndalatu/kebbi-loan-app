<x-app-layout title="My Profile">
    <div class="max-w-2xl space-y-6">

        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-semibold mb-4">Profile Details</h3>
            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand-green focus:ring-brand-green">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand-green focus:ring-brand-green">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand-green focus:ring-brand-green">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                    <input type="text" value="{{ ucwords(str_replace('_',' ', $user->role)) }}" disabled class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-gray-500">
                    <p class="text-xs text-gray-400 mt-1">Your role can only be changed by an administrator.</p>
                </div>
                <button class="bg-brand-green text-white font-medium px-6 py-2.5 rounded-lg hover:bg-green-800">Save Changes</button>
            </form>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-semibold mb-4">Change Password</h3>
            <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Current Password</label>
                    <input type="password" name="current_password" required class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand-green focus:ring-brand-green">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                    <input type="password" name="password" required class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand-green focus:ring-brand-green">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                    <input type="password" name="password_confirmation" required class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand-green focus:ring-brand-green">
                </div>
                <button class="bg-brand-green text-white font-medium px-6 py-2.5 rounded-lg hover:bg-green-800">Change Password</button>
            </form>
        </div>

    </div>
</x-app-layout>
