<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Subscriptions PDF</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 12mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #000;
            margin: 0;
            padding: 0;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        h2 {
            text-align: center;
            font-size: 16px;
            margin: 0 0 12px 0;
        }
        table {
            width: 100%;
            max-width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        th, td {
            border: 1px solid #999;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
            word-wrap: break-word;
            word-break: break-word;
            overflow-wrap: break-word;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        tr {
            page-break-inside: avoid;
        }
    </style>
</head>
<body>
    <h2>Subscription List</h2>
    <table>
        <thead>
            <tr>
                <th style="width: 8%; text-align: center;">S.No</th>
                <th style="width: 52%;">Email</th>
                <th style="width: 18%; text-align: center;">Status</th>
                <th style="width: 22%;">Created At</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($subscriptions as $subscription)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td>{{ $subscription->email }}</td>
                    <td style="text-align: center;">{{ $subscription->is_active ? 'Active' : 'Inactive' }}</td>
                    <td>{{ \Carbon\Carbon::parse($subscription->created_at)->setTimezone('Asia/Kolkata')->format('d/m/Y, h:i A') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
