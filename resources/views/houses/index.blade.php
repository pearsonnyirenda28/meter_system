@extends('layouts.app')
@section('title', 'Houses')
@section('breadcrumb', 'Management')
@section('page-title', 'Houses & Customers')

@section('content')
<div class="flex flex-wrap gap-3 mb-6">
    <a href="{{ route('houses.create') }}" class="btn btn-primary active:scale-95">+ Add House</a>
    <form method="GET" class="flex flex-wrap gap-3 flex-1">
        <input type="text" name="search" placeholder="Search..." class="rounded-lg border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 flex-1 min-w-[200px]" value="{{ request('search') }}">
        <select name="status" class="rounded-lg border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200">
            <option value="">All Status</option>
            <option value="active" {{ request('status')=='active'?'selected':'' }}>Active</option>
            <option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option>
            <option value="inactive" {{ request('status')=='inactive'?'selected':'' }}>Inactive</option>
            <option value="suspended" {{ request('status')=='suspended'?'selected':'' }}>Suspended</option>
        </select>
        <select name="ward_id" class="rounded-lg border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200">
            <option value="">All Wards</option>
            @foreach($wards as $ward)
                <option value="{{ $ward->id }}" {{ request('ward_id')==$ward->id?'selected':'' }}>{{ $ward->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary active:scale-95">Filter</button>
    </form>
</div>

<div class="flex flex-wrap gap-2 mb-4">
    <a href="{{ route('houses.csv') }}" class="btn btn-secondary active:scale-95">Export CSV</a>
</div>

<div class="card overflow-hidden card-lift animate-fade-up">
    <table class="w-full text-sm whitespace-nowrap">
        <thead class="bg-slate-50 dark:bg-slate-900">
            <tr>
                <th class="p-3 text-left text-slate-600 dark:text-slate-400">Customer</th>
                <th class="p-3 text-left text-slate-600 dark:text-slate-400">Address</th>
                <th class="p-3 text-left text-slate-600 dark:text-slate-400">Ward</th>
                <th class="p-3 text-left text-slate-600 dark:text-slate-400">Readings</th>
                <th class="p-3 text-left text-slate-600 dark:text-slate-400">Status</th>
                <th class="p-3 text-right text-slate-600 dark:text-slate-400">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
            @foreach($houses as $house)
            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                <td class="p-3 font-medium text-slate-800 dark:text-slate-200">{{ $house->customer_name }}</td>
                <td class="p-3 text-slate-600 dark:text-slate-400">{{ $house->address }}</td>
                <td class="p-3 text-slate-800 dark:text-slate-200">{{ $house->ward?->name ?? '—' }}</td>
                <td class="p-3 text-slate-800 dark:text-slate-200">{{ $house->readings_count }}</td>
                <td class="p-3"><span class="px-2 py-1 rounded-full text-xs {{ $house->status == 'active' ? 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300' : 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900 dark:text-yellow-300' }}">{{ ucfirst($house->status) }}</span></td>
                <td class="p-3 text-right space-x-2">
                    <a href="{{ route('houses.show', $house) }}" class="text-brand-600 hover:underline active:scale-95">View</a>
                    @if(in_array(auth()->user()->role, ['admin','supervisor']))
                        <a href="{{ route('houses.edit', $house) }}" class="text-slate-600 dark:text-slate-400 hover:underline active:scale-95">Edit</a>
                        @if($house->status == 'pending')
                            <form method="POST" action="{{ route('houses.approve', $house) }}" class="inline">
                                @csrf @method('PATCH')
                                <button class="text-green-600 dark:text-green-400 hover:underline active:scale-95">Approve</button>
                            </form>
                        @endif
                        @if(auth()->user()->role == 'admin')
                            <form method="POST" action="{{ route('houses.destroy', $house) }}" class="inline">
                                @csrf @method('DELETE')
                                <button class="text-red-500 dark:text-red-400 hover:underline active:scale-95">Delete</button>
                            </form>
                        @endif
                    @endif
                    @if(auth()->user()->role == 'reader')
                        <a href="{{ route('damaged.create', ['house_id' => $house->id]) }}" class="text-brand-600 hover:underline text-xs active:scale-95">Report Damage</a>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-4 border-t dark:border-slate-700">{{ $houses->links() }}</div>
</div>
@endsection