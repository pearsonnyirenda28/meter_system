<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Meter Reading Slip #{{ $reading->id }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #1a1a1a;
            padding: 20px 30px;
            max-width: 800px;
            margin: auto;
        }
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 3px solid #2c3e50;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .header .logo {
            width: 70px;
            height: 70px;
            background: #2c3e50;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 28px;
        }
        .header .title {
            text-align: right;
        }
        .header h1 {
            font-size: 22px;
            color: #2c3e50;
            margin-bottom: 2px;
        }
        .header p {
            font-size: 13px;
            color: #666;
        }
        .meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
        }
        .meta .box {
            width: 48%;
            background: #f8f9fa;
            border-radius: 8px;
            padding: 14px;
        }
        .meta .box h3 {
            font-size: 14px;
            color: #2c3e50;
            margin-bottom: 10px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 6px;
        }
        .meta .box .row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 6px;
        }
        .meta .box .row span:first-child {
            color: #555;
        }
        .meta .box .row span:last-child {
            font-weight: 500;
            color: #111;
        }
        .footer {
            margin-top: 30px;
            border-top: 2px solid #2c3e50;
            padding-top: 12px;
            font-size: 11px;
            color: #777;
            text-align: center;
        }
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
        }
        .no-print {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #888;
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="logo">MS</div>
        <div class="title">
            <h1>Meter Reading Slip</h1>
            <p>Municipal Meter Management System</p>
        </div>
    </div>

    <div class="meta">
        <div class="box">
            <h3>Customer Details</h3>
            <div class="row"><span>Name</span><span>{{ $reading->house->customer_name }}</span></div>
            <div class="row"><span>Account Number</span><span>{{ $reading->house->account_number }}</span></div>
            <div class="row"><span>Address</span><span>{{ $reading->house->address }}</span></div>
            <div class="row"><span>Meter Serial</span><span>{{ $reading->house->meter_serial ?? 'N/A' }}</span></div>
        </div>
        <div class="box">
            <h3>Reading Information</h3>
            <div class="row"><span>Reading Date</span><span>{{ $reading->reading_date->format('d M Y') }}</span></div>
            <div class="row"><span>Current Reading</span><span style="font-size:16px;font-weight:bold;">{{ number_format($reading->reading_value, 0) }}</span></div>
            <div class="row"><span>Previous Reading</span><span>{{ $reading->previous_reading ? number_format($reading->previous_reading, 0) : '—' }}</span></div>
            <div class="row"><span>Units Consumed</span><span>{{ number_format($reading->units_consumed, 2) }}</span></div>
            <div class="row"><span>Recorded By</span><span>{{ $reading->reader->name ?? '—' }}</span></div>
        </div>
    </div>

    @if($reading->notes)
    <div class="box" style="width:100%; margin-bottom:15px;">
        <h3>Remarks</h3>
        <p style="font-size:13px; color:#444;">{{ $reading->notes }}</p>
    </div>
    @endif

    <div class="footer">
        Printed on {{ now()->format('d M Y H:i') }} &nbsp;|&nbsp; MeterSys &copy; {{ date('Y') }}
    </div>

    <p class="no-print">If the print dialog doesn't open, press <strong>Ctrl+P</strong>.</p>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>