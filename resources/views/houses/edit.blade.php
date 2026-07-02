@extends('layouts.app')
@section('title', 'Edit House')
@section('page-title', 'Edit: ' . $house->customer_name)
@section('breadcrumb', $house->account_number)

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-7">
        <form action="{{ route('houses.update', $house) }}" method="POST">
            @csrf @method('PUT')
            @include('houses._form')
            <div class="flex items-center gap-3 mt-7 pt-5 border-t border-slate-100">
                <button type="submit"
                        class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                    Update House
                </button>
                <a href="{{ route('houses.show', $house) }}"
                   class="px-6 py-2.5 text-slate-600 hover:text-slate-800 text-sm font-medium transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
