<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard' }} - Kebbi State Home Savings & Loans Ltd</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = { theme: { extend: { colors: { brand: { orange: '#F5821F', green: '#1B7B3B' } } } } }
    </script>
</head>
<body class="bg-gray-50 text-gray-800">
<div class="min-h-screen flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-gray-200 hidden md:flex md:flex-col">
        <div class="px-5 py-5 border-b border-gray-100">
            <div class="font-bold text-brand-green leading-tight">KEBBI STATE</div>
            <div class="text-xs text-brand-orange font-semibold tracking-wide">HOME SAVINGS & LOANS LTD</div>
        </div>
        <nav class="flex-1 px-3 py-4 space-y-1 text-sm">
            @auth
                @php($role = auth()->user()->role)

                @if($role === 'applicant')
                    <a href="{{ route('applicant.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-green-50 {{ request()->routeIs('applicant.dashboard') ? 'bg-green-50 text-brand-green font-semibold' : '' }}">Dashboard</a>
                    <a href="{{ route('applicant.create') }}" class="block px-3 py-2 rounded-lg hover:bg-green-50 {{ request()->routeIs('applicant.create') ? 'bg-green-50 text-brand-green font-semibold' : '' }}">Apply for a Loan</a>
                    <a href="{{ route('applicant.notifications') }}" class="block px-3 py-2 rounded-lg hover:bg-green-50 {{ request()->routeIs('applicant.notifications') ? 'bg-green-50 text-brand-green font-semibold' : '' }}">Notifications</a>
                @elseif($role === 'loan_officer')
                    <a href="{{ route('officer.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-green-50 {{ request()->routeIs('officer.dashboard') ? 'bg-green-50 text-brand-green font-semibold' : '' }}">Dashboard</a>
                @elseif($role === 'approver')
                    <a href="{{ route('approver.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-green-50 {{ request()->routeIs('approver.dashboard') ? 'bg-green-50 text-brand-green font-semibold' : '' }}">Dashboard</a>
                @elseif($role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-green-50 {{ request()->routeIs('admin.dashboard') ? 'bg-green-50 text-brand-green font-semibold' : '' }}">Dashboard</a>
                    <a href="{{ route('admin.applications') }}" class="block px-3 py-2 rounded-lg hover:bg-green-50 {{ request()->routeIs('admin.applications*') ? 'bg-green-50 text-brand-green font-semibold' : '' }}">All Applications</a>
                    <a href="{{ route('admin.products') }}" class="block px-3 py-2 rounded-lg hover:bg-green-50 {{ request()->routeIs('admin.products*') ? 'bg-green-50 text-brand-green font-semibold' : '' }}">Loan Products</a>
                    <a href="{{ route('admin.users') }}" class="block px-3 py-2 rounded-lg hover:bg-green-50 {{ request()->routeIs('admin.users*') ? 'bg-green-50 text-brand-green font-semibold' : '' }}">Manage Users</a>
                @endif
            @endauth
        </nav>
        <div class="px-3 py-4 border-t border-gray-100 space-y-1">
            <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-lg hover:bg-green-50 text-sm {{ request()->routeIs('profile.edit') ? 'bg-green-50 text-brand-green font-semibold' : 'text-gray-700' }}">My Profile</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-left px-3 py-2 rounded-lg text-red-600 hover:bg-red-50 text-sm">Log out</button>
            </form>
        </div>
    </aside>

    <!-- Main -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-gray-200 px-4 md:px-8 py-4 flex items-center justify-between">
            <h1 class="text-lg font-semibold text-gray-800">{{ $title ?? 'Dashboard' }}</h1>
            @auth
                <div class="text-sm text-gray-500">{{ auth()->user()->name }} <span class="ml-2 px-2 py-0.5 rounded-full bg-gray-100 text-xs uppercase tracking-wide">{{ str_replace('_',' ', auth()->user()->role) }}</span></div>
            @endauth
        </header>

        <main class="flex-1 p-4 md:p-8">
            @if(session('success'))
                <div class="mb-4 rounded-lg bg-green-50 border border-green-200 text-green-800 px-4 py-3 text-sm">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </main>

        <footer class="px-4 md:px-8 py-4 text-center text-xs text-gray-400 border-t border-gray-100">
            Iconic University, Sokoto &bull; Design and Implementation of a Web-Based Loan Application and Approval Management System &bull; A Case Study of Kebbi State Home Savings &amp; Loans Ltd, Birnin Kebbi &bull; Nafiu Bello Dalatu (2510801300075)
        </footer>
    </div>
</div>
</body>
</html>
