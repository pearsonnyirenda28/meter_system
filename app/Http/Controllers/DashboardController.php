<?php

namespace App\Http\Controllers;

use App\Models\House;
use App\Models\MeterReading;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $now   = now();
        $month = $now->month;
        $year  = $now->year;

        $stats = [
            'total_houses'        => House::count(),
            'active_houses'       => House::where('status', 'active')->count(),
            'total_readings'      => MeterReading::count(),
            'readings_this_month' => MeterReading::whereMonth('reading_date', $month)
                                        ->whereYear('reading_date', $year)->count(),
            'units_this_month'    => MeterReading::whereMonth('reading_date', $month)
                                        ->whereYear('reading_date', $year)
                                        ->sum(DB::raw('reading_value - IFNULL(previous_reading, reading_value)')),
            'total_readers'       => User::where('role', 'reader')->count(),
        ];

        // Only fetch readings that have an existing house (prevents null errors)
        $recentReadings = MeterReading::with('house')
            ->whereHas('house')
            ->latest('reading_date')
            ->take(10)
            ->get();

        // SPA / AJAX requests – return only the content part
        if ($request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            $html = view('dashboard.index', compact('stats', 'recentReadings'))->render();
            return view('layouts.ajax', ['content' => $html]);
        }

        return view('dashboard.index', compact('stats', 'recentReadings'));
    }

    // (Optional) system health method already exists – keep it unchanged
    public function health()
    {
        // … (no changes)
    }
}