<?php

namespace App\Exports;

use App\Models\DamagedMeter;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DamagedMetersExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return DamagedMeter::with(['house', 'reporter'])->latest()->get();
    }

    public function headings(): array
    {
        return [
            'Customer',
            'Account',
            'Reported By',
            'Date',
            'Status',
            'Description',
        ];
    }

    public function map($report): array
    {
        return [
            $report->house->customer_name,
            $report->house->account_number,
            $report->reporter->name,
            $report->reported_at->format('d M Y H:i'),
            ucfirst(str_replace('_', ' ', $report->status)),
            $report->description,
        ];
    }
}