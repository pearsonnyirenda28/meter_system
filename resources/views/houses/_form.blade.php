{{-- Shared form fields for house create/edit --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Account Number <span class="text-red-500">*</span></label>
        <input type="text" name="account_number" value="{{ old('account_number', $house->account_number ?? '') }}"
               placeholder="ACC-001"
               class="w-full px-4 py-2.5 rounded-lg border @error('account_number') border-red-400 @else border-slate-200 @enderror text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"/>
        @error('account_number')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Customer Name <span class="text-red-500">*</span></label>
        <input type="text" name="customer_name" value="{{ old('customer_name', $house->customer_name ?? '') }}"
               placeholder="Full name"
               class="w-full px-4 py-2.5 rounded-lg border @error('customer_name') border-red-400 @else border-slate-200 @enderror text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"/>
        @error('customer_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Street Address <span class="text-red-500">*</span></label>
        <input type="text" name="address" value="{{ old('address', $house->address ?? '') }}"
               placeholder="Street address"
               class="w-full px-4 py-2.5 rounded-lg border @error('address') border-red-400 @else border-slate-200 @enderror text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"/>
        @error('address')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Suburb</label>
        <input type="text" name="suburb" value="{{ old('suburb', $house->suburb ?? '') }}"
               placeholder="Suburb / Township"
               class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"/>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">City</label>
        <input type="text" name="city" value="{{ old('city', $house->city ?? '') }}"
               placeholder="City"
               class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"/>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $house->phone ?? '') }}"
               placeholder="+263 77 000 0000"
               class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"/>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
        <input type="email" name="email" value="{{ old('email', $house->email ?? '') }}"
               placeholder="customer@email.com"
               class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"/>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Meter Serial Number</label>
        <input type="text" name="meter_serial" value="{{ old('meter_serial', $house->meter_serial ?? '') }}"
               placeholder="MTR-000001"
               class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"/>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Ward
            @if(auth()->user()->role != 'reader')
                <span class="text-red-500">*</span>
            @endif
        </label>
        <select name="ward_id"
                @if(auth()->user()->role == 'reader') disabled @else required @endif
                class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-slate-700">
            <option value="">-- Select Ward --</option>
            @if(auth()->user()->role == 'reader')
                @foreach($wards as $ward)
                    @if($ward->id == auth()->user()->ward_id)
                        <option value="{{ $ward->id }}" selected>{{ $ward->name }} ({{ $ward->code }})</option>
                    @endif
                @endforeach
            @else
                @foreach($wards as $ward)
                    <option value="{{ $ward->id }}" {{ old('ward_id', $house->ward_id ?? '') == $ward->id ? 'selected' : '' }}>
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

    @if(auth()->user()->role != 'reader')
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Status <span class="text-red-500">*</span></label>
        <select name="status"
                class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-slate-700">
            <option value="active"    {{ old('status', $house->status ?? 'active') == 'active'    ? 'selected' : '' }}>Active</option>
            <option value="inactive"  {{ old('status', $house->status ?? '') == 'inactive'  ? 'selected' : '' }}>Inactive</option>
            <option value="suspended" {{ old('status', $house->status ?? '') == 'suspended' ? 'selected' : '' }}>Suspended</option>
            <option value="pending"   {{ old('status', $house->status ?? '') == 'pending'   ? 'selected' : '' }}>Pending</option>
        </select>
    </div>
    @endif

    <div class="md:col-span-2 border-t border-slate-100 pt-5">
        <p class="text-sm font-semibold text-slate-700 mb-4">Billing Rates</p>
        <div class="grid grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Rate Per Unit ($/kWh) <span class="text-red-500">*</span></label>
                <input type="number" name="rate_per_unit" step="0.0001" min="0"
                       value="{{ old('rate_per_unit', $house->rate_per_unit ?? '0.50') }}"
                       class="w-full px-4 py-2.5 rounded-lg border @error('rate_per_unit') border-red-400 @else border-slate-200 @enderror text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"/>
                @error('rate_per_unit')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Monthly Standing Charge ($) <span class="text-red-500">*</span></label>
                <input type="number" name="standing_charge" step="0.01" min="0"
                       value="{{ old('standing_charge', $house->standing_charge ?? '5.00') }}"
                       class="w-full px-4 py-2.5 rounded-lg border @error('standing_charge') border-red-400 @else border-slate-200 @enderror text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"/>
                @error('standing_charge')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

</div>