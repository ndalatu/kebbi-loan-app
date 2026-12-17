<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kebbi State Home Savings & Loans Ltd</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { colors: { brand: { orange: '#F5821F', green: '#1B7B3B' } } } } }</script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center px-4">
    <div class="max-w-lg w-full">
        <div class="text-center mb-6">
            <div class="text-2xl font-bold text-brand-green">KEBBI STATE</div>
            <div class="text-sm text-brand-orange font-semibold tracking-wide">HOME SAVINGS AND LOANS LTD</div>
            <p class="mt-2 text-gray-500 text-sm">Loan Application &amp; Approval Management System</p>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl px-5 py-4 mb-6 text-center">
            <p class="text-xs font-semibold text-gray-400 tracking-wide uppercase">Iconic University, Sokoto</p>
            <p class="text-sm font-medium text-gray-700 mt-1">Design and Implementation of a Web-Based Loan Application and Approval Management System</p>
            <p class="text-xs text-gray-500 mt-1">A Case Study of Kebbi State Home Savings &amp; Loans Ltd, Birnin Kebbi</p>
            <div class="mt-3 pt-3 border-t border-gray-100 grid grid-cols-1 gap-1 text-xs text-gray-500">
                <p><span class="text-gray-400">Submitted by:</span> Nafiu Bello Dalatu &bull; Admission No: 2510801300075</p>
                <p><span class="text-gray-400">Programme:</span> B.Sc. Computer and Information Technology</p>
                <p><span class="text-gray-400">Supervisor:</span> Mrs. Fadimatu M. Marafa</p>
            </div>
        </div>

        <div class="bg-white shadow-sm border border-gray-200 rounded-xl p-6">
            <h2 class="text-lg font-semibold mb-4">Sign in to your account</h2>

            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">
                    @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand-green focus:ring-brand-green">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-brand-green focus:ring-brand-green">
                </div>
                <label class="flex items-center gap-2 text-sm text-gray-600">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-brand-green h-4 w-4">
                    Remember me
                </label>
                <button type="submit" class="w-full bg-brand-green text-white font-medium py-2.5 rounded-lg hover:bg-green-800 transition">
                    Log in
                </button>
            </form>

            <p class="text-sm text-gray-500 mt-4 text-center">
                Not registered yet? <a href="{{ route('register') }}" class="text-brand-orange font-medium">Create an applicant account</a>
            </p>
        </div>

        <p class="text-xs text-gray-400 text-center mt-6">Staff accounts (Loan Officer / Approver / Admin) are created by the System Administrator.</p>
    </div>
</body>
</html>
