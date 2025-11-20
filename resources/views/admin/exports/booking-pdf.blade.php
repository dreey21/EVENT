<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Booking Details - {{ $booking->id }}</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            font-size: 11px; 
            line-height: 1.5; 
            margin: 20px;
        }
        .header { 
            text-align: center; 
            margin-bottom: 20px; 
            border-bottom: 3px solid #4472C4; 
            padding-bottom: 10px; 
        }
        .header h1 { 
            margin: 0; 
            color: #4472C4; 
            font-size: 20px;
        }
        .step-header {
            background-color: #4472C4;
            color: white;
            padding: 10px 12px;
            font-size: 14px;
            font-weight: bold;
            margin: 12px 0 10px 0;
        }
        .step-1 { background-color: #1E40AF; }
        .step-2 { background-color: #15803D; }
        .step-3 { background-color: #7C3AED; }
        .step-4 { background-color: #DC2626; }
        
        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 10px;
        }
        .info-row {
            display: table-row;
        }
        .info-label {
            display: table-cell;
            font-weight: bold;
            width: 35%;
            padding: 8px;
            background-color: #f5f5f5;
            border-bottom: 1px solid #ddd;
            font-size: 11px;
        }
        .info-value {
            display: table-cell;
            padding: 8px;
            border-bottom: 1px solid #ddd;
            font-size: 11px;
        }
        .subsection-title {
            font-weight: bold;
            font-size: 12px;
            margin: 15px 0 10px 0;
            color: #374151;
        }
        .committee-grid {
            margin: 10px 0 15px 0;
        }
        .committee-item {
            padding: 6px 10px;
            margin: 3px 0;
            background-color: #f9fafb;
            border-left: 3px solid #10b981;
            font-size: 10.5px;
        }
        .committee-item.unassigned {
            border-left-color: #d1d5db;
        }
        .equipment-list {
            margin: 10px 0;
        }
        .equipment-item {
            padding: 4px 10px;
            margin: 3px 3px;
            background-color: #eff6ff;
            display: inline-block;
            border-radius: 4px;
            font-size: 10px;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 14px;
            border-radius: 12px;
            font-weight: bold;
            font-size: 11px;
        }
        .status-pending { background-color: #FEF3C7; color: #92400E; }
        .status-approved { background-color: #D1FAE5; color: #065F46; }
        .status-denied { background-color: #FEE2E2; color: #991B1B; }
        .status-cancelled { background-color: #F3F4F6; color: #374151; }
        .post-event-box {
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            padding: 8px;
            margin: 8px 0;
            border-radius: 4px;
        }
        .post-event-item {
            padding: 6px;
            margin: 4px 0;
            border-radius: 4px;
        }
        .post-event-submitted {
            background-color: #d1fae5;
            border-left: 3px solid #10b981;
        }
        .post-event-required {
            background-color: #fee2e2;
            border-left: 3px solid #ef4444;
        }
        .conflict-box {
            background-color: #FEF3C7;
            border-left: 4px solid #F59E0B;
            padding: 8px;
            margin: 5px 0;
            font-size: 9px;
        }
        .footer { 
            margin-top: 20px; 
            padding-top: 10px; 
            border-top: 1px solid #ddd; 
            text-align: center; 
            font-size: 8px; 
            color: #666; 
        }
        .page-break {
            page-break-after: always;
            page-break-inside: avoid;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>FACILITY BOOKING SYSTEM</h1>
        <p style="margin: 5px 0;">Booking Details #{{ $booking->id }}</p>
        <p style="margin: 0; font-size: 9px; color: #666;">Generated on: {{ $exportDate }}</p>
    </div>

    @php
        $committees = is_string($booking->committees) ? json_decode($booking->committees, true) : ($booking->committees ?? []);
        $equipment = is_string($booking->equipment) ? json_decode($booking->equipment, true) : ($booking->equipment ?? []);
        if (!is_array($equipment)) {
            $equipment = $equipment ? [$equipment] : [];
        }
        
        $committeeLabels = [
            'invitation' => 'Invitation Committee',
            'program' => 'Program Committee',
            'sound_system' => 'Sound System Committee',
            'stage_decoration' => 'Stage Decoration Committee',
            'demolition_cleanup' => 'Demolition/Clean-up Committee',
            'food_refreshments' => 'Food/Refreshments Committee',
            'safety_security' => 'Safety & Security Committee',
            'documentation' => 'Documentation Committee',
            'registration' => 'Registration Committee',
            'evaluation' => 'Evaluation Committee'
        ];
    @endphp

    {{-- STEP 1: REQUEST DETAILS --}}
    <div class="step-header step-1">STEP 1: REQUEST DETAILS</div>
    <div class="info-grid">
        <div class="info-row">
            <div class="info-label">Booking ID</div>
            <div class="info-value">BK-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Date of Submission</div>
            <div class="info-value">{{ $booking->created_at->format('F d, Y h:i A') }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Requested By</div>
            <div class="info-value">{{ $booking->requested_by }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Department</div>
            <div class="info-value">{{ $booking->department }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Contact Information</div>
            <div class="info-value">{{ $booking->contact_info }}</div>
        </div>
    </div>

    {{-- STEP 2: EVENT INFORMATION --}}
    <div class="step-header step-2">STEP 2: EVENT INFORMATION</div>
    <div class="info-grid">
        <div class="info-row">
            <div class="info-label">Event Name</div>
            <div class="info-value">{{ $booking->event_name }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Event Date</div>
            <div class="info-value">{{ \Carbon\Carbon::parse($booking->event_date)->format('F d, Y') }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Start Time</div>
            <div class="info-value">{{ \Carbon\Carbon::parse($booking->start_time)->format('g:i A') }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">End Time</div>
            <div class="info-value">{{ \Carbon\Carbon::parse($booking->end_time)->format('g:i A') }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Duration</div>
            <div class="info-value">{{ $booking->duration_hours }} hours</div>
        </div>
        <div class="info-row">
            <div class="info-label">Expected Attendees</div>
            <div class="info-value">{{ $booking->expected_attendees }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Modality</div>
            <div class="info-value">{{ $booking->modality ?? 'N/A' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Overall In-Charge</div>
            <div class="info-value">{{ $booking->overall_in_charge ?? 'N/A' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Purpose/Description</div>
            <div class="info-value">{{ $booking->description ?? 'No description provided' }}</div>
        </div>
    </div>

    <div class="subsection-title">Committee Assignments</div>
    <div class="committee-grid">
        @foreach($committeeLabels as $key => $label)
            @php
                $assignee = $committees[$key] ?? null;
            @endphp
            <div class="committee-item {{ $assignee ? '' : 'unassigned' }}">
                <strong>{{ $label }}:</strong> {{ $assignee ?? 'Not Assigned' }}
            </div>
        @endforeach
    </div>

    {{-- PAGE BREAK HERE --}}
    <div class="page-break"></div>

    {{-- STEP 3: FACILITY & REQUIREMENTS --}}
    <div class="step-header step-3">STEP 3: FACILITY & REQUIREMENTS</div>
    <div class="info-grid">
        <div class="info-row">
            <div class="info-label">Selected Facility</div>
            <div class="info-value">{{ $booking->facility->name ?? 'N/A' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Facility Type</div>
            <div class="info-value">{{ $booking->facility->type ?? 'N/A' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Facility Capacity</div>
            <div class="info-value">{{ $booking->facility->capacity ?? 'N/A' }} persons</div>
        </div>
        <div class="info-row">
            <div class="info-label">Venue</div>
            <div class="info-value">{{ $booking->venue ?? ($booking->facility->name ?? 'N/A') }}</div>
        </div>
        @if($booking->classroom_number || $booking->custom_classroom_number)
        <div class="info-row">
            <div class="info-label">Classroom Number</div>
            <div class="info-value">{{ $booking->classroom_number ?? $booking->custom_classroom_number }}</div>
        </div>
        @endif
        @if($booking->additional_notes)
        <div class="info-row">
            <div class="info-label">Additional Notes</div>
            <div class="info-value">{{ $booking->additional_notes }}</div>
        </div>
        @endif
    </div>

    <div class="subsection-title">Equipment Requested</div>
    @if(count($equipment) > 0)
        <div class="equipment-list">
            @foreach($equipment as $item)
                <span class="equipment-item">{{ $item }}</span>
            @endforeach
        </div>
    @else
        <p style="margin: 10px 0; color: #6b7280;">No equipment requested</p>
    @endif

    {{-- STEP 4: STATUS & UPDATES --}}
    <div class="step-header step-4">STEP 4: STATUS & UPDATES</div>
    <div class="info-grid">
        <div class="info-row">
            <div class="info-label">Current Status</div>
            <div class="info-value">
                <span class="status-badge status-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span>
            </div>
        </div>
        <div class="info-row">
            <div class="info-label">Last Updated</div>
            <div class="info-value">{{ $booking->updated_at->format('F d, Y h:i A') }}</div>
        </div>
        @if($booking->approved_at)
        <div class="info-row">
            <div class="info-label">Approved Date</div>
            <div class="info-value">{{ $booking->approved_at->format('F d, Y h:i A') }}</div>
        </div>
        @endif
        @if($booking->denied_at)
        <div class="info-row">
            <div class="info-label">Denied Date</div>
            <div class="info-value">{{ $booking->denied_at->format('F d, Y h:i A') }}</div>
        </div>
        @endif
        @if($booking->admin_notes)
        <div class="info-row">
            <div class="info-label">Admin Notes</div>
            <div class="info-value">{{ $booking->admin_notes }}</div>
        </div>
        @endif
        @if($booking->denial_reason)
        <div class="info-row">
            <div class="info-label">Denial Reason</div>
            <div class="info-value">{{ $booking->denial_reason }}</div>
        </div>
        @endif
        @if($booking->cancellation_reason)
        <div class="info-row">
            <div class="info-label">Cancellation Reason</div>
            <div class="info-value">{{ $booking->cancellation_reason }}</div>
        </div>
        @endif
    </div>

    {{-- Post-Event Requirements --}}
    @if($booking->status === 'approved' && \Carbon\Carbon::parse($booking->event_date)->isPast())
    <div class="subsection-title">Post-Event Requirements Status</div>
    <div class="post-event-box">
        <div class="post-event-item {{ $booking->post_evaluation_path ? 'post-event-submitted' : 'post-event-required' }}">
            <strong>Post-Evaluation Result:</strong> {{ $booking->post_evaluation_path ? 'Submitted ✓' : 'Required' }}
        </div>
        <div class="post-event-item {{ $booking->accomplishment_report_path ? 'post-event-submitted' : 'post-event-required' }}">
            <strong>Accomplishment Report:</strong> {{ $booking->accomplishment_report_path ? 'Submitted ✓' : 'Required' }}
        </div>
    </div>
    @endif

    {{-- Conflicts --}}
    @if($conflicts && count($conflicts) > 0)
    <div class="subsection-title" style="margin-top: 15px;">⚠ Scheduling Conflicts Detected</div>
    @foreach($conflicts as $conflict)
    <div class="conflict-box">
        <strong>{{ $conflict->event_name }}</strong><br>
        {{ \Carbon\Carbon::parse($conflict->event_date)->format('M j, Y') }} • 
        {{ \Carbon\Carbon::parse($conflict->start_time)->format('g:i A') }} - 
        {{ \Carbon\Carbon::parse($conflict->end_time)->format('g:i A') }}<br>
        Requested by: {{ $conflict->requested_by }} ({{ $conflict->department }})
    </div>
    @endforeach
    @endif

    <div class="footer">
        <p>This is a computer-generated document. No signature is required.</p>
        <p>Facility Booking System © {{ date('Y') }}</p>
    </div>
</body>
</html>