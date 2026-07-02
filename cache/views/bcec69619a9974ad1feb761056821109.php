<div x-data="notificationBell()" class="relative">
    <button @click="open = !open" class="relative p-2 text-slate-500 dark:text-slate-400 hover:text-brand-600 transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
        <span x-show="count > 0" x-text="count"
              class="absolute -top-1 -right-1 h-5 w-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center font-bold"
              style="display: none;"></span>
    </button>
    <div x-show="open" @click.away="open = false"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="absolute right-0 mt-2 w-80 bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 z-50 overflow-hidden"
         style="display: none;">
        <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center">
            <h3 class="font-bold text-slate-800 dark:text-slate-200">Notifications</h3>
            <button @click="markAllAsRead()" class="text-xs text-brand-600 hover:underline">Mark all read</button>
        </div>
        <div class="max-h-80 overflow-y-auto divide-y divide-slate-50 dark:divide-slate-700">
            <template x-for="n in notifications" :key="n.id">
                <a href="#" @click.prevent="navigate(n.action_url)"
                   :class="n.read ? 'bg-white dark:bg-slate-800' : 'bg-brand-50 dark:bg-brand-900'"
                   class="flex px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors text-sm">
                    <div class="flex-1">
                        <p class="text-slate-800 dark:text-slate-200" x-text="n.message"></p>
                        <p class="text-xs text-slate-400 dark:text-slate-500 mt-1" x-text="n.time"></p>
                    </div>
                    <div x-show="!n.read" class="w-2 h-2 rounded-full bg-brand-500 mt-1.5"></div>
                </a>
            </template>
            <div x-show="notifications.length === 0" class="px-4 py-8 text-center text-slate-400 dark:text-slate-500 text-sm">
                No notifications
            </div>
        </div>
        <a href="<?php echo e(route('notifications.index')); ?>" data-spa
           class="block px-4 py-3 text-center text-sm text-brand-600 hover:bg-slate-50 dark:hover:bg-slate-700 border-t border-slate-100 dark:border-slate-700">
            View all
        </a>
    </div>
</div><?php /**PATH C:\xampp\htdocs\meter_system\resources\views/partials/notification-bell.blade.php ENDPATH**/ ?>