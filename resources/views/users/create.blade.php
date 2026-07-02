@extends('layouts.app')
@section('title', 'Add User')
@section('page-title', 'Add New User')
@section('breadcrumb', 'Create a supervisor or meter reader')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-7">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password" required minlength="6"
                           class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Role <span class="text-red-500">*</span></label>
                    <select name="role" id="role" required class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-slate-700">
                        <option value="">-- Select --</option>
                        <option value="supervisor" {{ old('role') == 'supervisor' ? 'selected' : '' }}>Supervisor</option>
                        <option value="reader"     {{ old('role') == 'reader' ? 'selected' : '' }}>Meter Reader</option>
                    </select>
                    @error('role')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div id="ward-field" class="{{ old('role') == 'reader' ? '' : 'hidden' }}">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Ward <span id="ward-required" class="text-red-500 {{ old('role') == 'reader' ? '' : 'hidden' }}">*</span></label>
                    <select name="ward_id" id="ward_id" class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-slate-700">
                        <option value="">-- Select Ward --</option>
                        @foreach($wards as $ward)
                            <option value="{{ $ward->id }}" {{ old('ward_id') == $ward->id ? 'selected' : '' }}>
                                {{ $ward->name }} ({{ $ward->code }})
                            </option>
                        @endforeach
                    </select>
                    @error('ward_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="flex items-center gap-3 mt-7 pt-5 border-t border-slate-100">
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                    Create User
                </button>
                <a href="{{ route('users.index') }}" class="px-6 py-2.5 text-slate-600 hover:text-slate-800 text-sm font-medium">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('role').addEventListener('change', function() {
        const wardField = document.getElementById('ward-field');
        const wardRequired = document.getElementById('ward-required');
        if (this.value === 'reader') {
            wardField.classList.remove('hidden');
            wardRequired.classList.remove('hidden');
            document.getElementById('ward_id').setAttribute('required', 'required');
        } else {
            wardField.classList.add('hidden');
            wardRequired.classList.add('hidden');
            document.getElementById('ward_id').removeAttribute('required');
        }
    });
    // Trigger on page load (old value)
    window.addEventListener('DOMContentLoaded', () => {
        const roleSelect = document.getElementById('role');
        if (roleSelect.value === 'reader') {
            document.getElementById('ward-field').classList.remove('hidden');
            document.getElementById('ward-required').classList.remove('hidden');
            document.getElementById('ward_id').setAttribute('required', 'required');
        }
    });
</script>
@endsection