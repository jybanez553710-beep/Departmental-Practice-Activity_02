<!DOCTYPE html>
<html>
<head>
    <title>Pickleball Equipment Report</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
        .footer { margin-top: 30px; text-align: right; font-size: 12px; color: #555; }
    </style>
</head>
<body>
    <h2>Pickleball Equipment Inventory Report</h2>
    <p>Generated on: {{ date('F j, Y, g:i a') }}</p>
    
    <table>
        <thead>
            <tr>
                <th>Equipment Name</th>
                <th>Category</th>
                <th>Unit Price (₱)</th>
                <th>Availability</th>
            </tr>
        </thead>
        <tbody>
            @foreach($equipment as $item)
            <tr>
                <td>{{ $item->equipment_name }}</td>
                <td>{{ ucfirst($item->category) }}</td>
                <td>₱{{ number_format($item->unit_price, 2) }}</td>
                <td>{{ ucfirst($item->availability_status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Total Items Listed: {{ count($equipment) }}
    </div>
</body>
</html>