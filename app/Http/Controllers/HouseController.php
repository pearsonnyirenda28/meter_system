<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\House;
use App\Models\Ward;
use Illuminate\Http\Request;

class HouseController extends Controller
{
    public function index(Request $request)
    {
        $query = House::withCount('readings');

        if (auth()->user()->role === 'reader' && auth()->user()->ward_id) {
            $query->where('ward_id', auth()->user()->ward_id);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%$search%")
                  ->orWhere('account_number', 'like', "%$search%")
                  ->orWhere('address', 'like', "%$search%")
                  ->orWhere('meter_serial', 'like', "%$search%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($wardId = $request->input('ward_id')) {
            $query->where('ward_id', $wardId);
        }

        $houses = $query->orderBy('account_number')->paginate(20)->withQueryString();
        $wards = Ward::orderBy('name')->get();

        if ($request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return view('layouts.ajax', ['content' => view('houses.index', compact('houses', 'wards'))->render()]);
        }

        return view('houses.index', compact('houses', 'wards'));
    }

    public function create()
    {
        $wards = Ward::orderBy('name')->get();
        return view('houses.create', compact('wards'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'account_number'  => ['required', 'string', 'max:50', 'unique:houses'],
            'customer_name'   => ['required', 'string', 'max:255'],
            'address'         => ['required', 'string', 'max:255'],
            'suburb'          => ['nullable', 'string', 'max:100'],
            'city'            => ['nullable', 'string', 'max:100'],
            'phone'           => ['nullable', 'string', 'max:30'],
            'email'           => ['nullable', 'email', 'max:255'],
            'meter_serial'    => ['nullable', 'string', 'max:100'],
            'status'          => ['nullable', 'in:active,inactive,suspended,pending'],
            'ward_id'         => ['nullable', 'exists:wards,id'],
        ]);

        if (auth()->user()->role === 'reader') {
            $data['ward_id'] = auth()->user()->ward_id;
            $data['status'] = 'pending';
            $data['submitted_by'] = auth()->id();
        } else {
            $data['ward_id'] = $request->ward_id;
            $data['status'] = $request->status ?? 'active';
            $data['submitted_by'] = $request->submitted_by ?? auth()->id();
        }

        $house = House::create($data);

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'created_house',
            'description' => "Added house {$house->customer_name} ({$house->account_number})",
        ]);

        return redirect()->route('houses.index')->with('success', 'House added successfully.');
    }

    public function show(House $house)
    {
        $house->load(['ward', 'submittedBy']);
        $readings = $house->readings()->with('reader')->orderByDesc('reading_date')->paginate(12);
        $stats = [
            'total_readings' => $house->readings()->count(),
            'latest_reading' => $house->latestReading(),
        ];
        return view('houses.show', compact('house', 'readings', 'stats'));
    }

    public function edit(House $house)
    {
        $wards = Ward::orderBy('name')->get();
        return view('houses.edit', compact('house', 'wards'));
    }

    public function update(Request $request, House $house)
    {
        $data = $request->validate([
            'account_number'  => ['required', 'string', 'max:50', 'unique:houses,account_number,' . $house->id],
            'customer_name'   => ['required', 'string', 'max:255'],
            'address'         => ['required', 'string', 'max:255'],
            'suburb'          => ['nullable', 'string', 'max:100'],
            'city'            => ['nullable', 'string', 'max:100'],
            'phone'           => ['nullable', 'string', 'max:30'],
            'email'           => ['nullable', 'email', 'max:255'],
            'meter_serial'    => ['nullable', 'string', 'max:100'],
            'status'          => ['required', 'in:active,inactive,suspended,pending'],
            'ward_id'         => ['required', 'exists:wards,id'],
        ]);
        $house->update($data);

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'updated_house',
            'description' => "Updated house {$house->customer_name} ({$house->account_number})",
        ]);

        return redirect()->route('houses.show', $house)->with('success', 'House updated successfully.');
    }

    public function destroy(House $house)
    {
        $house->delete();

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'deleted_house',
            'description' => "Deleted house {$house->customer_name} ({$house->account_number})",
        ]);

        return redirect()->route('houses.index')->with('success', 'House removed.');
    }

    public function approve(House $house)
    {
        if ($house->status !== 'pending') {
            return back()->with('error', 'Only pending houses can be approved.');
        }
        $house->update(['status' => 'active']);

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'approved_house',
            'description' => "Approved house {$house->customer_name} ({$house->account_number})",
        ]);

        return back()->with('success', 'House approved successfully.');
    }

    public function print(House $house)
    {
        $house->load(['ward', 'submittedBy', 'latestReading']);
        return view('houses.print', compact('house'));
    }

    public function csv(Request $request)
    {
        $query = House::with('ward');
        if (auth()->user()->role === 'reader' && auth()->user()->ward_id) {
            $query->where('ward_id', auth()->user()->ward_id);
        }
        $houses = $query->get();
        $filename = 'houses-' . now()->format('Y-m-d') . '.csv';
        return response()->streamDownload(function () use ($houses) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Account', 'Customer', 'Address', 'Ward', 'Readings', 'Status']);
            foreach ($houses as $h) {
                fputcsv($handle, [$h->account_number, $h->customer_name, $h->address, $h->ward?->name, $h->readings_count, $h->status]);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}