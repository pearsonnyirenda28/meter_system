@extends('layouts.app')
@section('title', 'My Profile')
@section('breadcrumb', 'Settings')
@section('page-title', 'My Profile')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="card p-6">
        <h2 class="text-lg font-semibold mb-4">Change Password</h2>

        @if (session('success'))
        <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
        @endif

        <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Current Password</label>
                <input
                    type="password"
                    name="current_password"
                    required
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500"
                />
                @error('current_password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">New Password</label>
                <input
                    type="password"
                    name="new_password"
                    required
                    minlength="6"
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500"
                />
                @error('new_password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Confirm New Password</label>
                <input
                    type="password"
                    name="new_password_confirmation"
                    required
                    minlength="6"
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500"
                />
            </div>

            <button type="submit" class="btn btn-primary w-full">Update Password</button>
        </form>
    </div>
</div>
@endsection