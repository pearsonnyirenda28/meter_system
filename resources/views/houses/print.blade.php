<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>House Details – {{ $house->customer_name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #1a1a1a; padding: 20px 30px; max-width: 800px; margin: auto; }
        .header { display: flex; align-items: center; justify-content: space-between; border-bottom: 3px solid #2c3e50; padding-bottom: 15px; margin-bottom: 25px; }
        .header .logo { width: 70px; height: 70px; background: #2c3e50; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 28px; }
        .header .title { text-align: right; }
        .header h1 { font-size: 22px; color: #2c3e50; margin-bottom: 2px; }
        .header p { font-size: 13px; color: #666; }
        .meta { display: flex; justify-content: space-between; margin-bottom: 25px; }
        .meta .box { width: 48%; background: #f8f9fa; border-radius: 8px; padding: 14px; }
        .meta .box h3 { font-size: 14px; color: #2c3e50; margin-bottom: 10px; border-bottom: 1px solid #ddd; padding-bottom: 6px; }
        .meta .box .row { display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 6px; }
        .meta .box .row span:first-child { color: #555; }
        .meta .box .row span:last-child { font-weight: 500; color: #111; }
        .footer { margin-top: 30px; border-top: 2px solid #2c3e50; padding-top: 12px; font-size: 11px; color: #777; text-align: center; }
        @media print { body { padding: 0; } .no-print { display: none; } }
        .no-print { text-align: center; margin-top: 20px; font-size: 12px; color: #888; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">MS</div>
        <div class="title">
            <h1>House Details</h1>
            <p>Municipal Meter Management System</p>
        </div>
    </div>

    <div class="meta">
        <div class="box">
            <h3>Customer Info</h3>
            <div class="row"><span>Name</span><span>{{ $house->customer_name }}</span></div>
            <div class="row"><span>Account</span><span>{{ $house->account_number }}</span></div>
            <div class="row"><span>Address</span><span>{{ $house->address }}, {{ $house->suburb }} {{ $house->city }}</span></div>
            <div class="row"><span>Phone</span><span>{{ $house->phone ?? '—' }}</span></div>
            <div class="row"><span>Email</span><span>{{ $house->email ?? '—' }}</span></div>
            <div class="row"><span>Meter Serial</span><span>{{ $house->meter_serial ?? 'N/A' }}</span></div>
        </div>
        <div class="box">
            <h3>Status & Ward</h3>
            <div class="row"><span>Status</span><span>{{ ucfirst($house->status) }}</span></div>
            <div class="row"><span>Ward</span><span>{{ $house->ward?->name ?? 'N/A' }}</span></div>
            <div class="row"><span>Latest Reading</span><span>{{ $house->latestReading ? number_format($house->latestReading->reading_value,0) : '—' }}</span></div>
            <div class="row"><span>Readings Count</span><span>{{ $house->readings_count ?? $house->readings()->count() }}</span></div>
        </div>
    </div>

    <div class="footer">Printed on {{ now()->format('d M Y H:i') }} &nbsp;|&nbsp; MeterSys &copy; {{ date('Y') }}</div>
    <p class="no-print">If the print dialog doesn't open, press <strong>Ctrl+P</strong>.</p>
    <script>window.onload = function() { window.print(); };</script>
</body>
</html>