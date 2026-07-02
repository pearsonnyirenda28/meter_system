<!DOCTYPE html>
<html lang="en" class="<?php echo e(request()->cookie('darkMode') === 'true' ? 'dark' : ''); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — MeterSys</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50:'#eef2ff',100:'#e0e7ff',200:'#c7d2fe',300:'#a5b4fc',
                            400:'#818cf8',500:'#6366f1',600:'#4f46e5',700:'#4338ca',
                            800:'#3730a3',900:'#312e81'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fadeIn 0.6s ease-out; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-100 via-indigo-50 to-purple-100 dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 flex items-center justify-center p-4">

<div class="w-full max-w-md animate-fade-in">
    <!-- Logo -->
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-brand-600 rounded-2xl mb-4 shadow-lg shadow-brand-600/30">
            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
        </div>
        <h1 class="text-3xl font-bold text-slate-800 dark:text-white">Meter Reading System</h1>
        <p class="text-slate-500 dark:text-slate-400 text-sm mt-2">Sign in to your account</p>
    </div>

    <!-- Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl p-8 border border-slate-200 dark:border-slate-700">
        <?php if($errors->any()): ?>
        <div class="mb-4 p-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg text-red-700 dark:text-red-400 text-sm">
            <?php echo e($errors->first()); ?>

        </div>
        <?php endif; ?>

        <form action="<?php echo e(route('login.post')); ?>" method="POST" class="space-y-5">
            <?php echo csrf_field(); ?>

            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Email or Username</label>
                <input
                    type="text"
                    name="login"
                    value="<?php echo e(old('login')); ?>"
                    placeholder="admin@meter.local"
                    required
                    class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-xl text-slate-800 dark:text-slate-200 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition"
                />
            </div>

            <div class="relative">
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="••••••••"
                    required
                    class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-xl text-slate-800 dark:text-slate-200 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent pr-12 transition"
                />
                <button type="button" id="togglePassword" class="absolute right-3 bottom-3 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 active:scale-90 transition-transform">
                    <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </button>
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-400 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded text-brand-600 focus:ring-brand-500">
                    Remember me
                </label>
            </div>

            <button
                type="submit"
                class="w-full py-3 px-4 bg-brand-600 hover:bg-brand-700 text-white font-semibold rounded-xl transition-colors shadow-lg shadow-brand-600/20 active:scale-95">
                Sign In
            </button>
        </form>

        <!-- Demo Credentials -->
        <div class="mt-6 pt-5 border-t border-slate-100 dark:border-slate-700">
            <p class="text-xs text-slate-400 dark:text-slate-500 text-center font-medium mb-3">Demo Credentials</p>
            <div class="grid grid-cols-2 gap-2 text-xs">
                <div class="bg-slate-50 dark:bg-slate-700 rounded-lg p-2.5 text-center">
                    <p class="font-semibold text-slate-700 dark:text-slate-200">Admin</p>
                    <p class="text-slate-500 dark:text-slate-400">admin@meter.local</p>
                    <p class="text-slate-500 dark:text-slate-400">password</p>
                </div>
                <div class="bg-slate-50 dark:bg-slate-700 rounded-lg p-2.5 text-center">
                    <p class="font-semibold text-slate-700 dark:text-slate-200">Reader</p>
                    <p class="text-slate-500 dark:text-slate-400">reader@meter.local</p>
                    <p class="text-slate-500 dark:text-slate-400">password</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ============ ONBOARDING PERMISSION CARDS ============ -->
    <div id="onboarding-permissions" class="mt-6 space-y-3 hidden">
        <div class="bg-white dark:bg-slate-800 rounded-xl p-4 border border-slate-200 dark:border-slate-700 flex items-center justify-between shadow-sm">
            <div class="flex-1">
                <h3 class="text-slate-800 dark:text-slate-200 font-semibold text-sm">📍 Location Access</h3>
                <p class="text-slate-500 dark:text-slate-400 text-xs mt-1">Tag readings with GPS coordinates.</p>
            </div>
            <button id="btn-location"
                    class="px-3 py-1.5 bg-brand-600 hover:bg-brand-700 text-white text-xs font-medium rounded-lg transition-colors shadow active:scale-95">
                Enable
            </button>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-xl p-4 border border-slate-200 dark:border-slate-700 flex items-center justify-between shadow-sm">
            <div class="flex-1">
                <h3 class="text-slate-800 dark:text-slate-200 font-semibold text-sm">🔔 Notifications</h3>
                <p class="text-slate-500 dark:text-slate-400 text-xs mt-1">Real‑time alerts for readings and damages.</p>
            </div>
            <button id="btn-notifications"
                    class="px-3 py-1.5 bg-brand-600 hover:bg-brand-700 text-white text-xs font-medium rounded-lg transition-colors shadow active:scale-95">
                Enable
            </button>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-xl p-4 border border-slate-200 dark:border-slate-700 flex items-center justify-between shadow-sm">
            <div class="flex-1">
                <h3 class="text-slate-800 dark:text-slate-200 font-semibold text-sm">💾 Offline Storage</h3>
                <p class="text-slate-500 dark:text-slate-400 text-xs mt-1">Keep your data safe when offline.</p>
            </div>
            <button id="btn-storage"
                    class="px-3 py-1.5 bg-brand-600 hover:bg-brand-700 text-white text-xs font-medium rounded-lg transition-colors shadow active:scale-95">
                Enable
            </button>
        </div>
    </div>
    <!-- ============ END PERMISSION CARDS ============ -->
</div>

<script>
    // Show/hide password
    document.getElementById('togglePassword').addEventListener('click', function() {
        const password = document.getElementById('password');
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        this.querySelector('svg').innerHTML = type === 'password'
            ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>'
            : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>';
    });

    // Onboarding permissions
    const onboardingDiv = document.getElementById('onboarding-permissions');
    if (localStorage.getItem('onboarding_complete') !== 'true') {
        onboardingDiv.classList.remove('hidden');
    }

    function markOnboardingDone() {
        localStorage.setItem('onboarding_complete', 'true');
        onboardingDiv.classList.add('hidden');
    }

    document.getElementById('btn-location').addEventListener('click', () => {
        if ('geolocation' in navigator) {
            navigator.geolocation.getCurrentPosition(
                () => showToast('Location access granted!', 'success'),
                () => showToast('Location access denied. You can still use the app.', 'warning')
            );
        } else {
            showToast('Geolocation not supported.', 'error');
        }
        markOnboardingDone();
    });

    document.getElementById('btn-notifications').addEventListener('click', () => {
        if ('Notification' in window) {
            Notification.requestPermission().then(perm => {
                showToast(perm === 'granted' ? 'Notifications enabled!' : 'Permission denied.', perm === 'granted' ? 'success' : 'warning');
            });
        } else {
            showToast('Notifications not supported.', 'error');
        }
        markOnboardingDone();
    });

    document.getElementById('btn-storage').addEventListener('click', async () => {
        if (navigator.storage && navigator.storage.persist) {
            const granted = await navigator.storage.persist();
            showToast(granted ? 'Persistent storage granted!' : 'Storage permission not granted.', granted ? 'success' : 'warning');
        } else {
            showToast('Persistent storage API not available.', 'error');
        }
        markOnboardingDone();
    });

    document.querySelector('form').addEventListener('submit', () => {
        localStorage.setItem('onboarding_complete', 'true');
    });
</script>
</body>
</html><?php /**PATH C:\xampp\htdocs\meter_system\resources\views/auth/login.blade.php ENDPATH**/ ?>