<table class="w-full text-sm">
    <thead>
        <tr>
            <th class="text-left p-2 text-slate-600 dark:text-slate-400">MAC</th>
            <th class="text-left p-2 text-slate-600 dark:text-slate-400">Fingerprint</th>
            <th class="text-left p-2 text-slate-600 dark:text-slate-400">IP</th>
            <th class="text-left p-2 text-slate-600 dark:text-slate-400">Last Used</th>
            <th class="text-left p-2 text-slate-600 dark:text-slate-400">Status</th>
            <th class="text-right p-2 text-slate-600 dark:text-slate-400">Actions</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
        @foreach($devices as $device)
        <tr>
            <td class="p-2 font-mono text-slate-800 dark:text-slate-200">{{ $device->mac_address ?? '—' }}</td>
            <td class="p-2 font-mono text-xs text-slate-800 dark:text-slate-200">{{ $device->fingerprint ?? 'pending' }}</td>
            <td class="p-2 text-slate-800 dark:text-slate-200">{{ $device->ip_address ?? '—' }}</td>
            <td class="p-2 text-slate-600 dark:text-slate-400">{{ $device->last_used_at?->diffForHumans() ?? 'never' }}</td>
            <td class="p-2">
                <span class="px-2 py-1 rounded-full text-xs {{ $device->is_active ? 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300' : 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300' }}">
                    {{ $device->is_active ? 'Active' : 'Inactive' }}
                </span>
            </td>
            <td class="p-2 text-right space-x-2">
                <form action="{{ route('devices.toggle', $device) }}" method="POST" class="inline">
                    @csrf @method('PATCH')
                    <button class="text-xs text-brand-600 hover:underline">{{ $device->is_active ? 'Deactivate' : 'Activate' }}</button>
                </form>
                <form action="{{ route('devices.destroy', $device) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button class="text-xs text-red-500 dark:text-red-400 hover:underline">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>