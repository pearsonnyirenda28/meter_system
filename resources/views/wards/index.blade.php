@extends('layouts.app')
@section('title', 'Wards')
@section('breadcrumb', 'Management')
@section('page-title', 'Wards')

@section('content')
<div class="flex flex-wrap gap-3 mb-6">
    <a href="{{ route('wards.create') }}" class="btn btn-primary active:scale-95">+ Add Ward</a>
</div>

<div class="flex flex-wrap gap-2 mb-4">
    <a href="{{ route('wards.csv') }}" class="btn btn-secondary active:scale-95">Export CSV</a>
</div>

<div class="card overflow-hidden card-lift animate-fade-up">
    <table class="w-full text-sm whitespace-nowrap">
        <thead class="bg-slate-50 dark:bg-slate-900">
            <tr>
                <th class="p-3 text-left text-slate-600 dark:text-slate-400">Name</th>
                <th class="p-3 text-left text-slate-600 dark:text-slate-400">Code</th>
                <th class="p-3 text-left text-slate-600 dark:text-slate-400">Houses</th>
                <th class="p-3 text-left text-slate-600 dark:text-slate-400">Readers</th>
                <th class="p-3 text-right text-slate-600 dark:text-slate-400">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
            @foreach($wards as $ward)
            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                <td class="p-3 text-slate-800 dark:text-slate-200">{{ $ward->name }}</td>
                <td class="p-3 font-mono text-slate-800 dark:text-slate-200">{{ $ward->code }}</td>
                <td class="p-3 text-slate-800 dark:text-slate-200">{{ $ward->houses_count }}</td>
                <td class="p-3 text-slate-800 dark:text-slate-200">{{ $ward->readers_count }}</td>
                <td class="p-3 text-right space-x-2">
                    <a href="{{ route('wards.edit', $ward) }}" class="text-slate-600 dark:text-slate-400 hover:underline active:scale-95">Edit</a>
                    <form action="{{ route('wards.destroy', $ward) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button class="text-red-500 dark:text-red-400 hover:underline active:scale-95">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-4 border-t dark:border-slate-700">{{ $wards->links() }}</div>
</div>
@endsection