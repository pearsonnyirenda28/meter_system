@extends('layouts.app')
@section('title', 'Edit Reading')
@section('page-title', 'Edit Reading #' . $reading->id)
@section('breadcrumb', $reading->house->customer_name)

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-7">
        <form action="{{ route('readings.update', $reading) }}" method="POST">
            @csrf @method('PUT')

            <div class="grid grid-cols-2 gap-5">
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Reading Value <span class="text-red-500">*</span></label>
                    <input type="number" name="reading_value" value="{{ old('reading_value', $reading->reading_value) }}"
                           min="0" step="0.01" required
                           class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"/>
                    @error('reading_value')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Reading Date</label>
                    <input type="date" name="reading_date" value="{{ old('reading_date', $reading->reading_date->format('Y-m-d')) }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"/>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Status</label>
                    <select name="status"
                            class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-slate-700">
                        <option value="pending" {{ old('status', $reading->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="billed"  {{ old('status', $reading->status) == 'billed'  ? 'selected' : '' }}>Billed</option>
                        <option value="paid"    {{ old('status', $reading->status) == 'paid'    ? 'selected' : '' }}>Paid</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Billing Month</label>
                    <select name="billing_period"
                            class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-slate-700">
                        @foreach($months as $m)
                        <option value="{{ $m }}" {{ old('billing_period', $reading->billing_period) == $m ? 'selected' : '' }}>
                            {{ ucfirst($m) }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Billing Year</label>
                    <input type="number" name="billing_year" value="{{ old('billing_year', $reading->billing_year) }}"
                           min="2000" max="2099"
                           class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"/>
                </div>

                <div class="col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Notes</label>
                    <textarea name="notes" rows="3"
                              class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('notes', $reading->notes) }}</textarea>
                </div>
            </div>

            <div class="flex items-center gap-3 mt-7 pt-5 border-t border-slate-100">
                <button type="submit"
                        class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                    Update Reading
                </button>
                <a href="{{ route('readings.show', $reading) }}"
                   class="px-6 py-2.5 text-slate-600 hover:text-slate-800 text-sm font-medium transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
