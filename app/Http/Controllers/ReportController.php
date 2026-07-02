<?php

namespace App\Http\Controllers;

use App\Exports\DamagedMetersExport;
use App\Exports\ReadingsExport;
use App\Models\DamagedMeter;
use App\Models\MeterReading;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class ReportController extends Controller
{
    public function readingsPDF()
    {
        $readings = MeterReading::with(['house', 'reader'])->latest('reading_date')->get();
        $pdf = PDF::loadView('reports.readings_pdf', compact('readings'));
        return $pdf->download('meter_readings.pdf');
    }

    public function damagedPDF()
    {
        $reports = DamagedMeter::with(['house', 'reporter'])->latest()->get();
        $pdf = PDF::loadView('reports.damaged_pdf', compact('reports'));
        return $pdf->download('damaged_meters.pdf');
    }

    public function readingsExcel()
    {
        return Excel::download(new ReadingsExport, 'readings.xlsx');
    }

    public function damagedExcel()
    {
        return Excel::download(new DamagedMetersExport, 'damaged_meters.xlsx');
    }
}