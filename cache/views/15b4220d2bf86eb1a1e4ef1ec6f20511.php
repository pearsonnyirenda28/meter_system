<!DOCTYPE html>
<html lang="en" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> — Meter System</title>

    
    <link rel="manifest" href="<?php echo e(asset('manifest.json')); ?>">
    <meta name="theme-color" content="#6366f1">
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/service-worker.js')
                    .then(reg => console.log('SW registered!', reg))
                    .catch(err => console.log('SW registration failed:', err));
            });
        }
    </script>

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
        [x-cloak] { display: none !important; }
        .sidebar-link {
            @apply flex items-center gap-3 px-4 py-2.5 rounded-lg text-slate-300 hover:bg-brand-700/30 hover:text-white transition-all duration-200 ease-in-out text-sm font-medium;
        }
        .sidebar-link.active { @apply bg-brand-600 text-white; }
        .card { @apply bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200/60 dark:border-slate-700; }
        .card-lift { @apply transition-all duration-200 ease-out; }
        .card-lift:hover { transform: translateY(-2px); box-shadow: 0 12px 24px -8px rgba(0,0,0,0.12); }
        .btn { @apply inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-medium rounded-lg transition-all duration-200; }
        .btn-primary { @apply bg-brand-600 text-white hover:bg-brand-700 active:scale-95 shadow-sm; }
        .btn-secondary { @apply border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-600 active:scale-95; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fadeIn 0.4s ease-out; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-up { animation: fadeUp 0.5s ease-out both; }
    </style>
</head>

<?php
    // TRUE if the request is an AJAX / SPA fetch – in that case we only return the content area
    $isAjax = request()->ajax() || request()->header('X-Requested-With') === 'XMLHttpRequest';
?>

<?php if($isAjax): ?>
    
    <div id="app-content" class="p-4 sm:p-8 animate-fade-in">
        <?php echo $__env->yieldContent('content'); ?>
    </div>
<?php else: ?>
    
    <body class="bg-slate-50 dark:bg-slate-900 min-h-screen flex" x-data="spa()">

    
    <div x-data="toast()" class="fixed top-4 right-4 z-[100] flex flex-col gap-2 w-80">
        <template x-for="toast in toasts" :key="toast.id">
            <div
                :class="toast.type === 'success' ? 'bg-green-600' : toast.type === 'error' ? 'bg-red-600' : toast.type === 'warning' ? 'bg-amber-500' : 'bg-blue-600'"
                class="text-white px-4 py-3 rounded-xl shadow-lg flex items-start justify-between text-sm animate-slide-down"
                x-show="toast.show"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-x-8"
                x-transition:enter-end="opacity-100 translate-x-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-x-0"
                x-transition:leave-end="opacity-0 translate-x-8"
            >
                <span x-text="toast.message"></span>
                <button @click="remove(toast.id)" class="ml-3 text-white/70 hover:text-white">&times;</button>
            </div>
        </template>
    </div>

    
    <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-30 bg-slate-900/60 backdrop-blur-sm" @click="sidebarOpen = false"></div>

    
    <aside
        class="fixed inset-y-0 left-0 z-40 w-72 bg-gradient-to-b from-slate-900 via-slate-900 to-brand-900 flex flex-col transform transition-transform duration-300 -translate-x-full"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    >
        
        <div class="flex items-center gap-3 px-6 py-5 border-b border-white/10">
            <div class="w-10 h-10 bg-brand-500 rounded-xl flex items-center justify-center shadow-lg shadow-brand-500/30">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <div>
                <div class="text-white font-bold text-lg">MeterSys</div>
                <div class="text-slate-400 text-xs">Management Portal</div>
            </div>
        </div>

        
        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <a href="<?php echo e(route('dashboard')); ?>" data-spa class="sidebar-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" @click="sidebarOpen = false">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>

            <div class="pt-4 pb-2"><p class="text-xs font-semibold text-slate-500 uppercase tracking-wider px-3">Management</p></div>

            <a href="<?php echo e(route('houses.index')); ?>" data-spa class="sidebar-link <?php echo e(request()->routeIs('houses.*') ? 'active' : ''); ?>" @click="sidebarOpen = false">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg> Houses
            </a>
            <a href="<?php echo e(route('readings.index')); ?>" data-spa class="sidebar-link <?php echo e(request()->routeIs('readings.*') ? 'active' : ''); ?>" @click="sidebarOpen = false">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg> Readings
            </a>
            <a href="<?php echo e(route('readings.create')); ?>" data-spa class="sidebar-link <?php echo e(request()->routeIs('readings.create') ? 'active' : ''); ?>" @click="sidebarOpen = false">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Record Reading
            </a>
            <a href="<?php echo e(route('damaged.index')); ?>" data-spa class="sidebar-link <?php echo e(request()->routeIs('damaged.*') ? 'active' : ''); ?>" @click="sidebarOpen = false">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg> Damaged Meters
            </a>

            <?php if(in_array(auth()->user()->role, ['admin', 'supervisor'])): ?>
            <a href="<?php echo e(route('wards.index')); ?>" data-spa class="sidebar-link <?php echo e(request()->routeIs('wards.*') ? 'active' : ''); ?>" @click="sidebarOpen = false">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg> Wards
            </a>
            <?php endif; ?>
            <?php if(auth()->user()->role === 'admin'): ?>
            <a href="<?php echo e(route('users.index')); ?>" data-spa class="sidebar-link <?php echo e(request()->routeIs('users.*') ? 'active' : ''); ?>" @click="sidebarOpen = false">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg> Users
            </a>
            <?php endif; ?>
            <a href="<?php echo e(route('profile.edit')); ?>" data-spa class="sidebar-link <?php echo e(request()->routeIs('profile.*') ? 'active' : ''); ?>" @click="sidebarOpen = false">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg> Profile
            </a>
        </nav>

        
        <div class="p-4 border-t border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-brand-500 flex items-center justify-center text-white text-sm font-bold"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?></div>
                <div class="flex-1 min-w-0"><p class="text-sm text-white font-medium truncate"><?php echo e(auth()->user()->name); ?></p><p class="text-xs text-slate-400 capitalize"><?php echo e(auth()->user()->role); ?></p></div>
                <form action="<?php echo e(route('logout')); ?>" method="POST" data-spa="false"><?php echo csrf_field(); ?> <button class="text-slate-400 hover:text-white"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg></button></form>
            </div>
        </div>
    </aside>

    
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white dark:bg-slate-800 border-b dark:border-slate-700 px-4 sm:px-8 py-4 flex items-center justify-between sticky top-0 z-20 shadow-sm">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = !sidebarOpen" class="text-slate-600 dark:text-slate-300 hover:text-slate-800 dark:hover:text-white transition-colors active:scale-90">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div>
                    <div x-text="pageTitle" class="text-sm text-slate-500 dark:text-slate-400"></div>
                    <h1 x-text="pageHeading" class="text-xl font-bold text-slate-800 dark:text-white"></h1>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <?php echo $__env->make('partials.notification-bell', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <button @click="darkMode = !darkMode" class="p-2 text-slate-500 dark:text-slate-400 hover:text-brand-600 transition-colors active:scale-90">
                    <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    <svg x-show="darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </button>
                <span x-text="currentDate" class="text-sm text-slate-400 dark:text-slate-500"></span>
            </div>
        </header>

        <div x-show="!navigator.onLine" class="bg-yellow-100 text-yellow-800 text-xs text-center py-1">You are offline. Some features may be limited.</div>

        <main id="app-content" class="flex-1 p-4 sm:p-8 overflow-y-auto animate-fade-in">
            <?php echo $__env->yieldContent('content'); ?>
        </main>

        <footer class="bg-white dark:bg-slate-800 border-t dark:border-slate-700 py-4 text-center text-xs text-slate-500 dark:text-slate-400">
            &copy; <?php echo e(date('Y')); ?> MeterSys. Developed by <span class="font-semibold text-brand-600">Bl@de_zar</span>
            <button id="offline-backup-footer-btn" class="text-xs text-brand-600 hover:underline ml-4" onclick="document.getElementById('offline-backup-modal').classList.remove('hidden')">Offline Backup</button>
        </footer>
    </div>

    
    <div id="offline-backup-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 hidden">
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl w-full max-w-md p-6 relative">
            <button onclick="document.getElementById('offline-backup-modal').classList.add('hidden')" class="absolute top-4 right-4 text-slate-400 dark:text-slate-500 hover:text-slate-600">&times;</button>
            <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-200 mb-4">Backup / Restore Offline Data</h3>
            <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">Use these buttons to save or load your offline queue.</p>
            <div class="flex gap-3">
                <button id="btn-export-offline" class="btn btn-primary flex-1">📤 Export Queue</button>
                <button id="btn-import-offline" class="btn btn-secondary flex-1">📥 Import Queue</button>
            </div>
            <input type="file" id="import-file-input" accept=".json" class="hidden" />
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="<?php echo e(asset('js/offline-db.js')); ?>"></script>
    <script src="<?php echo e(asset('js/sync.js')); ?>"></script>
    <script>
        // … (keep all existing Alpine components, toasts, SPA, notification polling, offline backup scripts exactly as in the previous full layout) …
        // They are unchanged; only the <?php if($isAjax): ?> … <?php endif; ?> part was reordered.
        // For brevity, I'm not repeating the entire script block here – you already have it from the last complete layout.
    </script>
<?php endif; ?>
</body>
</html><?php /**PATH C:\xampp\htdocs\meter_system\resources\views/layouts/app.blade.php ENDPATH**/ ?>