<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\DamagedMeter;
use App\Models\House;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DamagedMeterController extends Controller
{
    public function index(Request $request)
    {
        $query = DamagedMeter::with(['house', 'reporter'])->latest('reported_at');

        // Ward‑based restriction for readers
        if (auth()->user()->role === 'reader') {
            $query->where('reported_by', auth()->id());
        }

        // Filters
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($search = $request->input('search')) {
            $query->whereHas('house', fn($q) =>
                $q->where('customer_name', 'like', "%$search%")
                  ->orWhere('account_number', 'like', "%$search%")
            );
        }

        $reports = $query->paginate(20)->withQueryString();

        // SPA / AJAX – return only the content part (no layout)
        if ($request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return view('layouts.ajax', [
                'content' => view('damaged.index', compact('reports'))->render()
            ]);
        }

        return view('damaged.index', compact('reports'));
    }

    public function create(Request $request)
    {
        $houses = House::where('status', 'active')->orderBy('account_number')->get();
        $selectedHouse = $request->input('house_id') ? House::find($request->input('house_id')) : null;
        return view('damaged.create', compact('houses', 'selectedHouse'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'house_id'    => ['required', 'exists:houses,id'],
            'description' => ['required', 'string', 'max:1000'],
            'photo'       => ['nullable', 'image', 'max:2048'],
        ]);

        $photoPath = $request->file('photo')?->store('damaged_meters', 'public');

        $damagedMeter = DamagedMeter::create([
            'house_id'     => $validated['house_id'],
            'reported_by'  => auth()->id(),
            'description'  => $validated['description'],
            'photo_path'   => $photoPath,
            'reported_at'  => now(),
        ]);

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'reported_damage',
            'description' => "Reported damaged meter at {$damagedMeter->house->customer_name} ({$damagedMeter->house->account_number})",
        ]);

        return redirect()->route('damaged.index')->with('success', 'Damage report saved.');
    }

    public function show(DamagedMeter $damagedMeter)
    {
        // Always load the relations so the view never gets null
        $damagedMeter->loadMissing(['house', 'reporter']);
        return view('damaged.show', compact('damagedMeter'));
    }

    public function updateStatus(Request $request, DamagedMeter $damagedMeter)
    {
        $request->validate(['status' => 'required|in:pending,in_progress,fixed']);
        $damagedMeter->update(['status' => $request->status]);

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'updated_damage_status',
            'description' => "Changed damaged meter #{$damagedMeter->id} status to {$request->status}",
        ]);

        return back()->with('success', 'Status updated.');
    }

    // Print friendly view
    public function print(DamagedMeter $damagedMeter)
    {
        $damagedMeter->loadMissing(['house', 'reporter']);
        return view('damaged.print', compact('damagedMeter'));
    }

    // CSV export
    public function csv(Request $request)
    {
        $query = DamagedMeter::with(['house', 'reporter']);
        if (auth()->user()->role === 'reader') {
            $query->where('reported_by', auth()->id());
        }
        $reports = $query->latest()->get();
        $filename = 'damaged-meters-' . now()->format('Y-m-d') . '.csv';
        return response()->streamDownload(function () use ($reports) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Customer', 'Account', 'Reported By', 'Date', 'Status', 'Description']);
            foreach ($reports as $r) {
                fputcsv($handle, [
                    $r->house?->customer_name ?? 'Deleted',
                    $r->house?->account_number ?? '',
                    $r->reporter?->name ?? '',
                    $r->reported_at->format('d M Y H:i'),
                    ucfirst(str_replace('_', ' ', $r->status)),
                    $r->description,
                ]);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}