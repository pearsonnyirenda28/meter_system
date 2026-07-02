<?php

namespace App\Exports;

use App\Models\MeterReading;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ReadingsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return MeterReading::with(['house', 'reader'])->latest('reading_date')->get();
    }

    public function headings(): array
    {
        return [
            'Customer',
            'Account',
            'Period',
            'Reading Value',
            'Previous',
            'Units',
            'Amount Due',
            'Date',
            'Reader',
            'Status',
        ];
    }

    public function map($reading): array
    {
        return [
            $reading->house->customer_name,
            $reading->house->account_number,
            ucfirst($reading->billing_period) . ' ' . $reading->billing_year,
            number_format($reading->reading_value, 2),
            $reading->previous_reading ? number_format($reading->previous_reading, 2) : '',
            number_format($reading->units_consumed, 2),
            number_format($reading->amount_due, 2),
            $reading->reading_date->format('d M Y'),
            $reading->reader->name ?? '',
            ucfirst($reading->status),
        ];
    }
}