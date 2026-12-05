@extends('layouts.guest')

@section('title', 'Login - Project Management System')

@section('content')
<div class="max-w-md mx-auto my-6">

    <!-- Login Card -->
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-indigo-600 text-white font-bold text-xl mb-3 shadow-md shadow-indigo-100">
                PM
            </div>
            <h2 class="text-2xl font-bold text-slate-900">Sign in to your account</h2>
            <p class="text-sm text-slate-500 mt-1">Select your credentials or enter below</p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Email Address</label>
                <input type="email" name="email" id="email" required autofocus
                    value="{{ old('email') }}"
                    placeholder="e.g. admin@example.com"
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Password</label>
                <input type="password" name="password" id="password" required
                    placeholder="Enter your password"
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center space-x-2 text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded text-indigo-600 focus:ring-indigo-500 border-slate-300">
                    <span class="text-xs text-slate-600">Remember me</span>
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit"
                class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-xl shadow-sm hover:shadow transition-all duration-150">
                Sign In
            </button>
        </form>

        <!-- Quick Demo Switcher -->
        <div class="mt-8 pt-6 border-t border-slate-100">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 text-center">Quick Fill Demo Accounts</p>
            <div class="grid grid-cols-3 gap-2">
                <button type="button" onclick="fillCredentials('admin@example.com', 'password123')"
                    class="py-2 px-2 text-center text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-lg border border-rose-200 transition">
                    Admin
                </button>
                <button type="button" onclick="fillCredentials('teacher@example.com', 'password123')"
                    class="py-2 px-2 text-center text-xs font-semibold text-amber-700 bg-amber-50 hover:bg-amber-100 rounded-lg border border-amber-200 transition">
                    Teacher
                </button>
                <button type="button" onclick="fillCredentials('student@example.com', 'password123')"
                    class="py-2 px-2 text-center text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 rounded-lg border border-emerald-200 transition">
                    Student
                </button>
            </div>
            <p class="text-[11px] text-slate-400 text-center mt-2">Password for all seeded accounts: <code class="text-slate-600 font-mono">password123</code></p>
        </div>
    </div>
</div>

<script>
function fillCredentials(email, password) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = password;
}
</script>
@endsection
