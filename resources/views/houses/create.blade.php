@extends('layouts.app')
@section('title', 'Add House')
@section('breadcrumb', 'Houses')
@section('page-title', 'Add New House')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="card p-7">
        <form action="{{ route('houses.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- Account Number --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Account Number <span class="text-red-500">*</span></label>
                    <input type="text" name="account_number" value="{{ old('account_number') }}"
                           placeholder="ACC-001"
                           class="w-full px-4 py-2.5 rounded-lg border @error('account_number') border-red-400 @else border-slate-200 @enderror text-sm focus:outline-none focus:ring-2 focus:ring-brand-500"/>
                    @error('account_number')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Customer Name --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Customer Name <span class="text-red-500">*</span></label>
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}"
                           placeholder="Full name"
                           class="w-full px-4 py-2.5 rounded-lg border @error('customer_name') border-red-400 @else border-slate-200 @enderror text-sm focus:outline-none focus:ring-2 focus:ring-brand-500"/>
                    @error('customer_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Address --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Street Address <span class="text-red-500">*</span></label>
                    <input type="text" name="address" value="{{ old('address') }}"
                           placeholder="Street address"
                           class="w-full px-4 py-2.5 rounded-lg border @error('address') border-red-400 @else border-slate-200 @enderror text-sm focus:outline-none focus:ring-2 focus:ring-brand-500"/>
                    @error('address')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Suburb --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Suburb</label>
                    <input type="text" name="suburb" value="{{ old('suburb') }}"
                           placeholder="Suburb / Township"
                           class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500"/>
                </div>

                {{-- City --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">City</label>
                    <input type="text" name="city" value="{{ old('city') }}"
                           placeholder="City"
                           class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500"/>
                </div>

                {{-- Phone --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                           placeholder="+263 77 000 0000"
                           class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500"/>
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           placeholder="customer@email.com"
                           class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500"/>
                </div>

                {{-- Meter Serial --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Meter Serial Number</label>
                    <input type="text" name="meter_serial" value="{{ old('meter_serial') }}"
                           placeholder="MTR-000001"
                           class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500"/>
                </div>

                {{-- Ward --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Ward
                        @if(auth()->user()->role != 'reader') <span class="text-red-500">*</span> @endif
                    </label>
                    <select name="ward_id"
                            @if(auth()->user()->role == 'reader') disabled @else required @endif
                            class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 text-slate-700">
                        <option value="">-- Select Ward --</option>
                        @if(auth()->user()->role == 'reader')
                            @foreach($wards as $ward)
                                @if($ward->id == auth()->user()->ward_id)
                                    <option value="{{ $ward->id }}" selected>{{ $ward->name }} ({{ $ward->code }})</option>
                                @endif
                            @endforeach
                        @else
                            @foreach($wards as $ward)
                                <option value="{{ $ward->id }}" {{ old('ward_id') == $ward->id ? 'selected' : '' }}>
                                    {{ $ward->name }} ({{ $ward->code }})
                                </option>
                            @endforeach
                        @endif
                    </select>
                    @if(auth()->user()->role == 'reader')
                        <input type="hidden" name="ward_id" value="{{ auth()->user()->ward_id }}">
                    @endif
                    @error('ward_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Status (only for admin/supervisor) --}}
                @if(auth()->user()->role != 'reader')
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Status <span class="text-red-500">*</span></label>
                    <select name="status"
                            class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 text-slate-700">
                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="suspended" {{ old('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                        <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    </select>
                </div>
                @endif
            </div>

            <div class="flex items-center gap-3 mt-7 pt-5 border-t border-slate-100">
                <button type="submit"
                        class="px-6 py-2.5 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-lg transition-colors btn-press">
                    Save House
                </button>
                <a href="{{ route('houses.index') }}"
                   class="px-6 py-2.5 text-slate-600 hover:text-slate-800 text-sm font-medium transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection