@extends('layouts.app')
@section('title', 'Edit Ward')
@section('page-title', 'Edit Ward: ' . $ward->name)
@section('breadcrumb', $ward->code)

@section('content')
<div class="max-w-xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-7">
        <form action="{{ route('wards.update', $ward) }}" method="POST">
            @csrf @method('PUT')
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Ward Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $ward->name) }}" required
                           class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Code <span class="text-red-500">*</span></label>
                    <input type="text" name="code" value="{{ old('code', $ward->code) }}" required
                           class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('code')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="flex items-center gap-3 mt-7 pt-5 border-t border-slate-100">
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">Update Ward</button>
                <a href="{{ route('wards.index') }}" class="px-6 py-2.5 text-slate-600 hover:text-slate-800 text-sm font-medium">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection