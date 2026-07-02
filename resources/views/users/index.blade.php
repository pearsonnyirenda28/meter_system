@extends('layouts.app')
@section('title', 'Users')
@section('breadcrumb', 'Management')
@section('page-title', 'User Management')

@section('content')
<div class="card overflow-hidden dark:bg-slate-800 dark:border-slate-700 card-lift animate-fade-up">
    <div class="p-4 border-b dark:border-slate-700 flex justify-between items-center">
        <h2 class="font-semibold text-slate-800 dark:text-slate-200">All Users</h2>
        <div class="flex gap-2">
            <a href="{{ route('users.create') }}" class="btn btn-primary active:scale-95">+ Add User</a>
            <a href="{{ route('users.csv') }}" class="btn btn-secondary active:scale-95">Export CSV</a>
        </div>
    </div>

    <table class="w-full text-sm whitespace-nowrap">
        <thead class="bg-slate-50 dark:bg-slate-900">
            <tr>
                <th class="p-3 text-left text-slate-600 dark:text-slate-400">Name</th>
                <th class="p-3 text-left text-slate-600 dark:text-slate-400">Email</th>
                <th class="p-3 text-left text-slate-600 dark:text-slate-400">Phone</th>
                <th class="p-3 text-left text-slate-600 dark:text-slate-400">Role</th>
                <th class="p-3 text-left text-slate-600 dark:text-slate-400">Ward</th>
                <th class="p-3 text-left text-slate-600 dark:text-slate-400">Status</th>
                <th class="p-3 text-right text-slate-600 dark:text-slate-400">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
            @forelse($users as $user)
            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                <td class="p-3 font-medium text-slate-800 dark:text-slate-200">{{ $user->name }}</td>
                <td class="p-3 text-slate-600 dark:text-slate-400">{{ $user->email }}</td>
                <td class="p-3 text-slate-600 dark:text-slate-400">{{ $user->phone ?? '—' }}</td>
                <td class="p-3">
                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300' : ($user->role === 'supervisor' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300' : 'bg-teal-100 text-teal-800 dark:bg-teal-900 dark:text-teal-300') }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </td>
                <td class="p-3 text-slate-800 dark:text-slate-200">{{ $user->ward?->name ?? '—' }}</td>
                <td class="p-3">
                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $user->is_active ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300' }}">
                        {{ $user->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td class="p-3 text-right space-x-2">
                    <button onclick="openDeviceModal({{ $user->id }}, '{{ $user->name }}')"
                            class="text-brand-600 hover:underline text-xs active:scale-95">Devices</button>
                    <button onclick="document.getElementById('reset-user-id').value='{{ $user->id }}'; document.getElementById('reset-user-name').textContent='{{ $user->name }}'; document.getElementById('reset-modal').classList.remove('hidden')"
                            class="text-brand-600 hover:underline text-xs active:scale-95">Reset Password</button>
                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Delete this user?')">
                        @csrf @method('DELETE')
                        <button class="text-red-500 dark:text-red-400 hover:underline text-xs active:scale-95">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="p-6 text-center text-slate-400 dark:text-slate-500">No users found.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($users->hasPages())
    <div class="p-4 border-t dark:border-slate-700">{{ $users->links() }}</div>
    @endif
</div>

<!-- Reset Password Modal -->
<div id="reset-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 hidden">
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl w-full max-w-md p-6 relative">
        <button onclick="document.getElementById('reset-modal').classList.add('hidden')" class="absolute top-4 right-4 text-slate-400 dark:text-slate-500 hover:text-slate-600 active:scale-90">&times;</button>
        <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-200 mb-4">Reset Password for <span id="reset-user-name" class="text-brand-600"></span></h3>
        <form action="{{ route('users.reset-password', '__USER_ID__') }}" method="POST" onsubmit="this.action = this.action.replace('__USER_ID__', document.getElementById('reset-user-id').value)">
            @csrf @method('PATCH')
            <input type="hidden" id="reset-user-id" name="user_id" value="">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">New Password</label>
                    <input type="password" name="password" required minlength="6" class="w-full px-4 py-2.5 rounded-lg border border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" required minlength="6" class="w-full px-4 py-2.5 rounded-lg border border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500" />
                </div>
                <button type="submit" class="btn btn-primary w-full active:scale-95">Reset Password</button>
            </div>
        </form>
    </div>
</div>

<!-- Device Management Modal -->
<div id="device-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 hidden">
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl w-full max-w-2xl p-6 relative max-h-[80vh] overflow-y-auto">
        <button onclick="document.getElementById('device-modal').classList.add('hidden')"
                class="absolute top-4 right-4 text-slate-400 dark:text-slate-500 hover:text-slate-600 active:scale-90">&times;</button>
        <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-200 mb-4">Manage Devices – <span id="device-user-name"></span></h3>
        <div id="device-list-content">Loading...</div>
        <div class="mt-4 pt-4 border-t dark:border-slate-700">
            <h4 class="font-medium text-slate-800 dark:text-slate-200 mb-2">Add New Device</h4>
            <form id="device-add-form" action="{{ route('users.devices.store', '__USER_ID__') }}" method="POST">
                @csrf
                <input type="hidden" id="device-user-id">
                <div class="flex gap-3">
                    <input type="text" name="mac_address" placeholder="MAC Address (AA:BB:CC:DD:EE:FF)"
                           class="flex-1 rounded-lg border border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 px-3 py-2 text-sm"
                           pattern="^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$">
                    <button type="submit" class="btn btn-primary active:scale-95">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    async function openDeviceModal(userId, userName) {
        document.getElementById('device-user-name').textContent = userName;
        document.getElementById('device-user-id').value = userId;
        document.getElementById('device-add-form').action = document.getElementById('device-add-form').action.replace('__USER_ID__', userId);
        document.getElementById('device-modal').classList.remove('hidden');
        try {
            const res = await fetch(`/users/${userId}/devices`);
            const html = await res.text();
            document.getElementById('device-list-content').innerHTML = html;
        } catch(e) {
            document.getElementById('device-list-content').innerHTML = 'Failed to load devices.';
        }
    }
</script>
@endsection