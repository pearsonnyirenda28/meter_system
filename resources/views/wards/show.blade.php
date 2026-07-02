@extends('layouts.app')
@section('title', $ward->name)
@section('page-title', 'Ward: ' . $ward->name)
@section('breadcrumb', $ward->code)

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
        <dl class="space-y-3 text-sm">
            <div class="flex justify-between">
                <dt class="text-slate-500">Name</dt>
                <dd class="text-slate-800">{{ $ward->name }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-slate-500">Code</dt>
                <dd class="font-mono text-slate-800">{{ $ward->code }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-slate-500">Houses</dt>
                <dd class="text-slate-800">{{ $ward->houses_count }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-slate-500">Readers</dt>
                <dd class="text-slate-800">{{ $ward->readers_count }}</dd>
            </div>
        </dl>
    </div>
    <div class="mt-4">
        <a href="{{ route('wards.index') }}" class="text-blue-600 hover:underline text-sm">← Back to Wards</a>
    </div>
</div>
@endsection