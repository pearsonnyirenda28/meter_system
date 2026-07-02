<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\House;
use App\Models\MeterReading;
use Illuminate\Http\Request;

class MeterReadingController extends Controller
{
    public function index(Request $request)
    {
        $query = MeterReading::with('house')->latest('reading_date');

        if (auth()->user()->role === 'reader' && auth()->user()->ward_id) {
            $query->whereHas('house', fn($q) => $q->where('ward_id', auth()->user()->ward_id));
        }

        if ($search = $request->input('search')) {
            $query->whereHas('house', fn($q) =>
                $q->where('customer_name', 'like', "%$search%")
                  ->orWhere('account_number', 'like', "%$search%")
            );
        }

        if ($month = $request->input('month')) $query->where('billing_period', $month);
        if ($year = $request->input('year')) $query->where('billing_year', $year);
        if ($house_id = $request->input('house_id')) $query->where('house_id', $house_id);

        $readings = $query->paginate(25)->withQueryString();
        $houses   = House::orderBy('account_number')->get(['id', 'account_number', 'customer_name']);
        $months   = ['january','february','march','april','may','june',
                     'july','august','september','october','november','december'];
        $years    = range(date('Y'), date('Y') - 5);

        return view('readings.index', compact('readings', 'houses', 'months', 'years'));
    }

    public function create(Request $request)
    {
        if (auth()->user()->role === 'reader' && auth()->user()->ward_id) {
            $houses = House::where('status', 'active')
                ->where('ward_id', auth()->user()->ward_id)
                ->orderBy('account_number')
                ->get();
        } else {
            $houses = House::where('status', 'active')
                ->orderBy('account_number')
                ->get();
        }

        $selectedHouse = $request->input('house_id') ? House::find($request->input('house_id')) : null;
        $months = ['january','february','march','april','may','june',
                   'july','august','september','october','november','december'];

        return view('readings.create', compact('houses', 'selectedHouse', 'months'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'house_id'       => ['required', 'exists:houses,id'],
            'reading_value'  => ['required', 'numeric', 'min:0'],
            'reading_date'   => ['required', 'date'],
            'billing_period' => ['required', 'in:january,february,march,april,may,june,july,august,september,october,november,december'],
            'billing_year'   => ['required', 'integer', 'min:2000', 'max:2099'],
            'latitude'       => ['nullable', 'numeric'],
            'longitude'      => ['nullable', 'numeric'],
            'notes'          => ['nullable', 'string'],
        ]);

        $house         = House::findOrFail($data['house_id']);
        $latestReading = $house->latestReading();
        $prevValue     = $latestReading ? $latestReading->reading_value : null;

        if ($prevValue && $data['reading_value'] < $prevValue) {
            return back()->withErrors(['reading_value' => "Reading ({$data['reading_value']}) cannot be less than the previous reading ($prevValue)."]);
        }

        $reading = MeterReading::create(array_merge($data, [
            'user_id'          => auth()->id(),
            'previous_reading' => $prevValue,
        ]));

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'recorded_reading',
            'description' => "Recorded reading for {$house->customer_name} ({$house->account_number})",
        ]);

        return redirect()->route('readings.index')->with('success', 'Meter reading recorded successfully.');
    }

    public function show(MeterReading $reading)
    {
        $reading->load(['house', 'reader']);
        return view('readings.show', compact('reading'));
    }

    public function edit(MeterReading $reading)
    {
        $houses = House::where('status', 'active')->orderBy('account_number')->get();
        $months = ['january','february','march','april','may','june',
                   'july','august','september','october','november','december'];
        return view('readings.edit', compact('reading', 'houses', 'months'));
    }

    public function update(Request $request, MeterReading $reading)
    {
        $data = $request->validate([
            'reading_value'  => ['required', 'numeric', 'min:0'],
            'reading_date'   => ['required', 'date'],
            'billing_period' => ['required', 'in:january,february,march,april,may,june,july,august,september,october,november,december'],
            'billing_year'   => ['required', 'integer', 'min:2000', 'max:2099'],
            'notes'          => ['nullable', 'string'],
        ]);

        $reading->update($data);

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'updated_reading',
            'description' => "Updated reading #{$reading->id} for {$reading->house->customer_name}",
        ]);

        return redirect()->route('readings.show', $reading)->with('success', 'Reading updated successfully.');
    }

    public function destroy(MeterReading $reading)
    {
        $reading->delete();

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'deleted_reading',
            'description' => "Deleted reading #{$reading->id}",
        ]);

        return redirect()->route('readings.index')->with('success', 'Reading deleted.');
    }

    public function print(MeterReading $reading)
    {
        $reading->load(['house', 'reader']);
        return view('readings.print', compact('reading'));
    }

    public function csv(Request $request)
    {
        $query = MeterReading::with('house')->latest('reading_date');

        if (auth()->user()->role === 'reader' && auth()->user()->ward_id) {
            $query->whereHas('house', fn($q) => $q->where('ward_id', auth()->user()->ward_id));
        }

        if ($search = $request->input('search')) {
            $query->whereHas('house', fn($q) => $q->where('customer_name', 'like', "%$search%")->orWhere('account_number', 'like', "%$search%"));
        }
        if ($month = $request->input('month')) $query->where('billing_period', $month);
        if ($year = $request->input('year')) $query->where('billing_year', $year);

        $readings = $query->get();

        $filename = 'readings-' . now()->format('Y-m-d') . '.csv';
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => "attachment; filename=\"$filename\""];

        $callback = function () use ($readings) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Customer', 'Account', 'Period', 'Reading', 'Previous', 'Units', 'Date', 'Reader', 'Status']);
            foreach ($readings as $r) {
                fputcsv($file, [
                    $r->house->customer_name,
                    $r->house->account_number,
                    ucfirst($r->billing_period) . ' ' . $r->billing_year,
                    number_format($r->reading_value, 2),
                    $r->previous_reading ? number_format($r->previous_reading, 2) : '',
                    number_format($r->units_consumed, 2),
                    $r->reading_date->format('d M Y'),
                    $r->reader->name ?? '',
                    ucfirst($r->status),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function logObstacle(Request $request)
    {
        $data = $request->validate([
            'house_id'      => ['required', 'exists:houses,id'],
            'obstacle_type' => ['required', 'string', 'max:100'],
            'notes'         => ['nullable', 'string', 'max:1000'],
        ]);

        $house = House::findOrFail($data['house_id']);
        $latest = $house->latestReading();
        $readingValue = $latest ? $latest->reading_value : 0;

        MeterReading::create([
            'house_id'        => $data['house_id'],
            'user_id'         => auth()->id(),
            'reading_value'   => $readingValue,
            'previous_reading'=> $latest ? $latest->reading_value : null,
            'reading_date'    => now(),
            'billing_period'  => strtolower(now()->format('F')),
            'billing_year'    => now()->year,
            'notes'           => "OBSTACLE: {$data['obstacle_type']}. " . ($data['notes'] ?? ''),
        ]);

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'logged_obstacle',
            'description' => "Obstacle at {$house->customer_name}: {$data['obstacle_type']}",
        ]);

        return back()->with('success', 'Obstacle logged successfully.');
    }
}