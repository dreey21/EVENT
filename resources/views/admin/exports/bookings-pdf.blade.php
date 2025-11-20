<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bookings Export</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; color: #333; }
        .stats { margin-bottom: 20px; }
        .stats table { width: 100%; border-collapse: collapse; }
        .stats td { padding: 5px; border: 1px solid #ddd; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #4472C4; color: white; padding: 8px; text-align: left; font-size: 9px; }
        td { padding: 6px; border: 1px solid #ddd; font-size: 9px; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .status-pending { background-color: #FFF3CD; color: #856404; padding: 2px 6px; border-radius: 3px; }
        .status-approved { background-color: #D4EDDA; color: #155724; padding: 2px 6px; border-radius: 3px; }
        .status-denied { background-color: #F8D7DA; color: #721C24; padding: 2px 6px; border-radius: 3px; }
        .footer { margin-top: 20px; text-align: center; font-size: 8px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Facility Booking System - Bookings Report</h1>
        <p>Generated on: {{ $exportDate }}</p>
    </div>

    <div class="stats">
        <h3>Summary Statistics</h3>
        <table>
            <tr>
                <td><strong>Total Bookings:</strong> {{ $stats['total'] }}</td>
                <td><strong>Pending:</strong> {{ $stats['pending'] }}</td>
                <td><strong>Approved:</strong> {{ $stats['approved'] }}</td>
                <td><strong>Denied:</strong> {{ $stats['denied'] }}</td>
            </tr>
            <tr>
                <td><strong>Conflicts:</strong> {{ $stats['conflicts'] }}</td>
                <td><strong>Today's Events:</strong> {{ $stats['today'] }}</td>
                <td><strong>Completed:</strong> {{ $stats['completed'] }}</td>
                <td><strong>Overdue:</strong> {{ $stats['overdue'] }}</td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Event Name</th>
                <th>Requester</th>
                <th>Department</th>
                <th>Facility</th>
                <th>Event Date</th>
                <th>Time</th>
                <th>Attendees</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $booking)
            <tr>
                <td>{{ $booking->id }}</td>
                <td>{{ $booking->event_name }}</td>
                <td>{{ $booking->requested_by }}</td>
                <td>{{ $booking->department }}</td>
                <td>{{ $booking->facility->name ?? 'N/A' }}</td>
                <td>{{ \Carbon\Carbon::parse($booking->event_date)->format('M j, Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($booking->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('g:i A') }}</td>
                <td>{{ $booking->expected_attendees }}</td>
                <td><span class="status-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>This is a computer-generated document. No signature is required.</p>
    </div>
</body>
</html>