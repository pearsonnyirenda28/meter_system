<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('breadcrumb', 'Overview'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
    <div class="card card-lift p-6 animate-fade-up" style="animation-delay: 0.05s">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-slate-500 dark:text-slate-400">Total Houses</p>
                <p class="text-2xl font-bold text-slate-800 dark:text-slate-200"><?php echo e($stats['total_houses']); ?></p>
            </div>
            <div class="w-12 h-12 bg-brand-100 dark:bg-brand-900 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-brand-600 dark:text-brand-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            </div>
        </div>
        <p class="text-xs text-green-600 dark:text-green-400 mt-2"><?php echo e($stats['active_houses']); ?> active</p>
    </div>

    <div class="card card-lift p-6 animate-fade-up" style="animation-delay: 0.1s">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-slate-500 dark:text-slate-400">Readings (Month)</p>
                <p class="text-2xl font-bold text-slate-800 dark:text-slate-200"><?php echo e($stats['readings_this_month']); ?></p>
            </div>
            <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-600 dark:text-purple-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
        </div>
        <p class="text-xs text-slate-400 dark:text-slate-500 mt-2"><?php echo e($stats['total_readings']); ?> total</p>
    </div>

    <div class="card card-lift p-6 animate-fade-up" style="animation-delay: 0.15s">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-slate-500 dark:text-slate-400">Water Units (Month)</p>
                <p class="text-2xl font-bold text-slate-800 dark:text-slate-200"><?php echo e(number_format($stats['units_this_month'])); ?></p>
            </div>
            <div class="w-12 h-12 bg-teal-100 dark:bg-teal-900 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-teal-600 dark:text-teal-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
        </div>
    </div>

    <div class="card card-lift p-6 animate-fade-up" style="animation-delay: 0.2s">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-slate-500 dark:text-slate-400">Active Readers</p>
                <p class="text-2xl font-bold text-slate-800 dark:text-slate-200"><?php echo e($stats['total_readers']); ?></p>
            </div>
            <div class="w-12 h-12 bg-amber-100 dark:bg-amber-900 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-amber-600 dark:text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
        </div>
    </div>
</div>

<?php if(auth()->user()->role === 'reader'): ?>
<div class="mb-6 animate-fade-up" style="animation-delay: 0.25s">
    <a href="<?php echo e(route('damaged.create')); ?>" class="btn btn-primary">+ Report Damaged Meter</a>
</div>
<?php endif; ?>

<div class="card card-lift p-6 animate-fade-up" style="animation-delay: 0.3s">
    <h2 class="text-lg font-semibold text-slate-800 dark:text-slate-200 mb-4">Recent Readings</h2>
    <?php if($recentReadings->isEmpty()): ?>
        <div class="p-8 text-center text-slate-400 dark:text-slate-500">
            <p class="text-lg mb-2">No readings recorded yet.</p>
            <a href="<?php echo e(route('readings.create')); ?>" class="text-brand-600 hover:underline">Record your first reading</a>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 dark:bg-slate-900">
                    <tr>
                        <th class="text-left p-3 text-slate-600 dark:text-slate-400">Customer</th>
                        <th class="text-left p-3 text-slate-600 dark:text-slate-400">Reading</th>
                        <th class="text-left p-3 text-slate-600 dark:text-slate-400">Units</th>
                        <th class="text-left p-3 text-slate-600 dark:text-slate-400">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    <?php $__currentLoopData = $recentReadings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        <td class="p-3 text-slate-800 dark:text-slate-200">
                            <?php echo e($r->house?->customer_name ?? 'Unknown'); ?>

                        </td>
                        <td class="p-3 font-mono text-slate-800 dark:text-slate-200"><?php echo e(number_format($r->reading_value)); ?></td>
                        <td class="p-3 text-slate-600 dark:text-slate-400"><?php echo e(number_format($r->units_consumed,2)); ?></td>
                        <td class="p-3 text-slate-600 dark:text-slate-400"><?php echo e($r->reading_date->format('d M Y')); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\meter_system\resources\views/dashboard/index.blade.php ENDPATH**/ ?>