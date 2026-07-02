<!DOCTYPE html>
<html>
<head>
    <title>Meter Readings Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background-color: #f3f4f6; }
    </style>
</head>
<body>
    <h2>Meter Readings Report</h2>
    <table>
        <thead>
            <tr>
                <th>Customer</th><th>Account</th><th>Period</th><th>Reading</th><th>Units</th><th>Amount</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($readings as $r)
            <tr>
                <td>{{ $r->house->customer_name }}</td>
                <td>{{ $r->house->account_number }}</td>
                <td>{{ ucfirst($r->billing_period) }} {{ $r->billing_year }}</td>
                <td>{{ number_format($r->reading_value,0) }}</td>
                <td>{{ number_format($r->units_consumed,0) }}</td>
                <td>${{ number_format($r->amount_due,2) }}</td>
                <td>{{ $r->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>