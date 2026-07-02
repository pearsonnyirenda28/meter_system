<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification — Meter System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-900 via-purple-900 to-slate-900 flex items-center justify-center p-4">

<div class="w-full max-w-md animate-fade-in">

    <!-- Logo + Title -->
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-purple-600 rounded-2xl mb-4 shadow-lg shadow-purple-600/40">
            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
        </div>
        <h1 class="text-3xl font-bold text-white">Verify OTP</h1>
        <p class="text-purple-200 text-sm mt-2">Enter the 6‑digit code shown below</p>
    </div>

    <!-- OTP Display Card -->
    @if(session('otp_code'))
    <div class="mb-6 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-5 text-center shadow-2xl">
        <p class="text-purple-200 text-xs mb-2 uppercase tracking-wide">Your One‑Time Password</p>
        <p class="text-4xl font-mono font-bold text-white tracking-[0.3em]">{{ session('otp_code') }}</p>
        <p class="text-purple-300 text-xs mt-3">Expires in 5 minutes</p>
    </div>
    @else
    <div class="mb-6 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-5 text-center shadow-2xl">
        <p class="text-purple-200 text-sm">OTP code not found. Please go back to login.</p>
    </div>
    @endif

    <!-- Verification Form -->
    <div class="bg-white/10 backdrop-blur-md rounded-2xl shadow-2xl p-8 border border-white/20">
        @if ($errors->any())
        <div class="mb-4 p-3 bg-red-500/20 border border-red-400 rounded-lg text-red-200 text-sm">
            {{ $errors->first() }}
        </div>
        @endif

        <form action="{{ route('otp.verify') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-medium text-purple-200 mb-2">Enter OTP Code</label>
                <input
                    type="text"
                    name="otp"
                    required
                    maxlength="6"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    placeholder="000000"
                    class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-purple-300 focus:outline-none focus:ring-2 focus:ring-purple-400 text-center text-2xl tracking-[0.2em] font-mono"
                />
            </div>

            <button
                type="submit"
                class="w-full py-3 px-4 bg-purple-600 hover:bg-purple-700 text-white font-semibold rounded-xl transition-colors shadow-lg shadow-purple-600/30 transform hover:scale-[1.02] active:scale-[0.98]">
                Verify & Login
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-white/10 text-center">
            <a href="{{ route('login') }}" class="text-purple-300 hover:text-white text-sm transition-colors">
                ← Back to Login
            </a>
        </div>
    </div>
</div>

{{-- Save Sanctum token for offline use --}}
@if(session('auth_token'))
<script>
    localStorage.setItem('auth_token', '{{ session('auth_token') }}');
</script>
@endif
</body>
</html>