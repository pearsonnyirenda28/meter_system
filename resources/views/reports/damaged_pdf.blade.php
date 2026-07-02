<!DOCTYPE html>
<html>
<head>
    <title>Damaged Meters Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background-color: #f3f4f6; }
    </style>
</head>
<body>
    <h2>Damaged Meters Report</h2>
    <table>
        <thead>
            <tr>
                <th>Customer</th><th>Account</th><th>Reported By</th><th>Date</th><th>Status</th><th>Description</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reports as $rep)
            <tr>
                <td>{{ $rep->house->customer_name }}</td>
                <td>{{ $rep->house->account_number }}</td>
                <td>{{ $rep->reporter->name }}</td>
                <td>{{ $rep->reported_at->format('d M Y') }}</td>
                <td>{{ ucfirst(str_replace('_',' ',$rep->status)) }}</td>
                <td>{{ $rep->description }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>