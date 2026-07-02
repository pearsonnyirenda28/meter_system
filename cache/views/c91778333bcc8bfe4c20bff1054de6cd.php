<!DOCTYPE html>
<html lang="en" class="<?php echo e(request()->cookie('darkMode') === 'true' ? 'dark' : ''); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 Not Found — MeterSys</title>
    <?php if(file_exists(public_path('css/app.css'))): ?>
        <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
    <?php else: ?>
        <script src="https://cdn.tailwindcss.com"></script>
        <script>tailwind.config = { darkMode: 'class' }</script>
    <?php endif; ?>
    <style>
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fadeIn 0.6s ease-out; }
    </style>
</head>
<body class="min-h-screen bg-slate-50 dark:bg-slate-900 flex items-center justify-center p-4">
    <div class="text-center animate-fade-in">
        <div class="text-8xl font-bold text-brand-600 dark:text-brand-400 mb-4">404</div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-slate-200 mb-2">Page Not Found</h1>
        <p class="text-slate-500 dark:text-slate-400 mb-6">The page you’re looking for doesn’t exist or has been moved.</p>
        <a href="<?php echo e(route('dashboard')); ?>" class="inline-flex items-center gap-2 px-6 py-3 bg-brand-600 text-white font-medium rounded-xl hover:bg-brand-700 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Go to Dashboard
        </a>
    </div>
</body>
</html><?php /**PATH C:\xampp\htdocs\meter_system\resources\views/errors/404.blade.php ENDPATH**/ ?>