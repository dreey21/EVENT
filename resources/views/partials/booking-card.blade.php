@php
    $statusColors = [
        'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
        'approved' => 'bg-green-100 text-green-800 border-green-200',
        'denied' => 'bg-red-100 text-red-800 border-red-200',
        'cancelled' => 'bg-gray-100 text-gray-800 border-gray-200'
    ];
    
    
    // Parse equipment
    $equipment = [];
    if ($booking->equipment) {
        $equipment = is_string($booking->equipment) ? json_decode($booking->equipment, true) ?? [] : $booking->equipment;
    }
    
    // Parse committees
    $committees = [];
    if ($booking->committees) {
        $committees = is_string($booking->committees) ? json_decode($booking->committees, true) ?? [] : $booking->committees;
    }
    $filledCommittees = collect($committees)->filter(function($value) {
        return !empty(trim($value));
    });
    
    // Check file upload status
    $preEventFiles = [
        'letter_of_request_path' => ['label' => 'Letter of Request', 'required' => true],
        'student_board_resolution_path' => ['label' => 'Board Resolution', 'required' => false],
        'event_program_path' => ['label' => 'Event Program', 'required' => false],
        'permits_list_path' => ['label' => 'Permits List', 'required' => false],
        'certificate_copy_path' => ['label' => 'Certificate', 'required' => false]
    ];
    
    $uploadedFiles = collect($preEventFiles)->filter(function($file, $field) use ($booking) {
        return !empty($booking->$field);
    });
    
    $requiredFiles = collect($preEventFiles)->where('required', true);
    $requiredUploaded = $requiredFiles->filter(function($file, $field) use ($booking) {
        return !empty($booking->$field);
    });
    
    // Post-event status for completed events
    $isCompleted = $booking->status === 'approved' && \Carbon\Carbon::parse($booking->event_date)->isPast();
    $postEventComplete = $isCompleted && $booking->post_evaluation_path && $booking->accomplishment_report_path;
    $postEventPartial = $isCompleted && ($booking->post_evaluation_path || $booking->accomplishment_report_path);
@endphp

{{-- Booking Card Partial --}}
<div class="booking-card bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow"
     data-booking-id="{{ $booking->id }}"
     data-event-name="{{ $booking->event_name }}"
     data-department="{{ $booking->department }}"
     data-facility="{{ $booking->facility->name ?? 'N/A' }}"
     data-status="{{ $booking->status }}"
     data-event-date="{{ $booking->event_date }}"
     data-created-date="{{ $booking->created_at->format('Y-m-d') }}">
     
    <div class="p-6">
        <!-- Header with Title and Status -->
        <div class="flex items-start justify-between mb-4">
            <div class="flex-1 min-w-0">
                <h3 class="text-lg font-semibold text-gray-900 truncate">{{ $booking->event_name }}</h3>
                <p class="text-sm text-gray-600 mt-1">{{ $booking->department }} • {{ $booking->position_designation }}</p>
            </div>
            <div class="flex flex-col items-end space-y-2 ml-4">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $statusColors[$booking->status] ?? 'bg-gray-100 text-gray-800 border-gray-200' }}">
                    {{ ucfirst($booking->status) }}
                </span>
            </div>
        </div>

        <!-- Event Details Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div class="space-y-2">
                <div class="flex items-center text-sm">
                    <svg class="w-4 h-4 text-gray-400 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span class="text-gray-900">{{ \Carbon\Carbon::parse($booking->event_date)->format('M j, Y') }}</span>
                </div>
                <div class="flex items-center text-sm">
                    <svg class="w-4 h-4 text-gray-400 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                   <span class="text-gray-900">{{ \Carbon\Carbon::createFromFormat('H:i:s', $booking->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::createFromFormat('H:i:s', $booking->end_time)->format('g:i A') }}</span>
                </div>
                <div class="flex items-center text-sm">
                    <svg class="w-4 h-4 text-gray-400 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span class="text-gray-900">{{ $booking->facility->name ?? 'TBD' }}{{ $booking->classroom_number ? ' - Room ' . $booking->classroom_number : '' }}</span>
                </div>
            </div>
            <div class="space-y-2">
                <div class="flex items-center text-sm">
                    <svg class="w-4 h-4 text-gray-400 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                    <span class="text-gray-900">{{ $booking->expected_attendees }} attendees</span>
                </div>
                <div class="flex items-center text-sm">
                    <svg class="w-4 h-4 text-gray-400 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span class="text-gray-900">{{ $booking->requested_by }}</span>
                </div>
                @if($booking->overall_in_charge)
                <div class="flex items-center text-sm">
                    <svg class="w-4 h-4 text-gray-400 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-gray-900">In-charge: {{ $booking->overall_in_charge }}</span>
                </div>
                @endif
            </div>
        </div>

        <!-- Equipment and Committees Row -->
        @if(count($equipment) > 0 || $filledCommittees->count() > 0)
        <div class="mb-4 space-y-3">
            @if(count($equipment) > 0)
            <div>
                <span class="text-xs font-medium text-gray-500 uppercase tracking-wide">Equipment Requested</span>
                <div class="flex flex-wrap gap-1 mt-1">
                    @foreach(array_slice($equipment, 0, 4) as $item)
                        <span class="inline-flex items-center px-2 py-1 rounded text-xs bg-blue-100 text-blue-800">{{ $item }}</span>
                    @endforeach
                    @if(count($equipment) > 4)
                        <span class="inline-flex items-center px-2 py-1 rounded text-xs bg-gray-100 text-gray-600">+{{ count($equipment) - 4 }} more</span>
                    @endif
                </div>
            </div>
            @endif

            @if($filledCommittees->count() > 0)
            <div>
                <span class="text-xs font-medium text-gray-500 uppercase tracking-wide">Committees Assigned</span>
                <div class="flex flex-wrap gap-1 mt-1">
                    @foreach($filledCommittees->take(3) as $role => $person)
                        <span class="inline-flex items-center px-2 py-1 rounded text-xs bg-purple-100 text-purple-800">{{ ucwords(str_replace('_', ' ', $role)) }}</span>
                    @endforeach
                    @if($filledCommittees->count() > 3)
                        <span class="inline-flex items-center px-2 py-1 rounded text-xs bg-gray-100 text-gray-600">+{{ $filledCommittees->count() - 3 }} more</span>
                    @endif
                </div>
            </div>
            @endif
        </div>
        @endif

        <!-- File Upload Status -->
        <div class="mb-4">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-medium text-gray-500 uppercase tracking-wide">Document Status</span>
                <span class="text-xs text-gray-500">{{ $uploadedFiles->count() }}/{{ count($preEventFiles) }} files</span>
            </div>
            <div class="flex items-center space-x-2">
                <div class="flex-1 bg-gray-200 rounded-full h-1.5">
                    <div class="bg-blue-600 h-1.5 rounded-full transition-all duration-300" 
                         style="width: {{ (count($preEventFiles) > 0) ? ($uploadedFiles->count() / count($preEventFiles)) * 100 : 0 }}%"></div>
                </div>
                @if($requiredFiles->count() === $requiredUploaded->count())
                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                @else
                    <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.728-.833-2.498 0L3.316 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                @endif
            </div>
        </div>

        <!-- Post-Event Status for Completed Events -->
        @if($isCompleted)
        <div class="mb-4 p-3 rounded-lg {{ $postEventComplete ? 'bg-green-50 border border-green-200' : ($postEventPartial ? 'bg-yellow-50 border border-yellow-200' : 'bg-red-50 border border-red-200') }}">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium {{ $postEventComplete ? 'text-green-800' : ($postEventPartial ? 'text-yellow-800' : 'text-red-800') }}">
                    Post-Event Requirements
                </span>
                @if($postEventComplete)
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                @elseif($postEventPartial)
                    <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.728-.833-2.498 0L3.316 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                @else
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                @endif
            </div>
            <div class="text-xs {{ $postEventComplete ? 'text-green-600' : ($postEventPartial ? 'text-yellow-600' : 'text-red-600') }} mt-1">
                {{ $postEventComplete ? 'All documents submitted' : ($postEventPartial ? 'Partially complete' : 'Documents required') }}
            </div>
        </div>
        @endif

        <!-- Reason Display for Denied/Cancelled -->
        @if(isset($showReason) && $showReason && ($booking->denial_reason || $booking->cancellation_reason))
        <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
            <span class="text-sm font-medium text-red-800">
                {{ $booking->status === 'denied' ? 'Denial' : 'Cancellation' }} Reason:
            </span>
            <p class="text-sm text-red-700 mt-1">
                {{ $booking->denial_reason ?? $booking->cancellation_reason }}
            </p>
        </div>
        @endif

        <!-- Additional Notes Preview -->
        @if($booking->additional_notes && strlen($booking->additional_notes) > 0)
        <div class="mb-4">
            <span class="text-xs font-medium text-gray-500 uppercase tracking-wide">Notes</span>
            <p class="text-sm text-gray-600 mt-1 line-clamp-2">{{ Str::limit($booking->additional_notes, 100) }}</p>
        </div>
        @endif

        <!-- Action Buttons -->
        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
            <div class="flex flex-wrap gap-2">
                <button onclick="showBookingDetails({{ $booking->id }})" 
                        class="inline-flex items-center px-3 py-1.5 border border-gray-300 shadow-sm text-sm font-medium rounded text-gray-700 bg-white hover:bg-gray-50">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    Details
                </button>

                {{-- Edit button - only for pending bookings --}}
                @if($booking->status === 'pending')
                    <a href="{{ route('users.bookings.edit', $booking->id) }}" 
                    class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-blue-600 bg-blue-50 border border-blue-300 rounded hover:bg-blue-100 hover:text-blue-700 transition-colors">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Edit
                    </a>
                @endif

                {{-- Download All Files button - only if files exist --}}
                @if($uploadedFiles->count() > 0)
                    <button onclick="downloadAllFiles({{ $booking->id }})" 
                            class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-green-600 bg-green-50 border border-green-300 rounded hover:bg-green-100 hover:text-green-700 transition-colors">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Download All
                    </button>
                @endif

                @if($booking->status === 'approved' && \Carbon\Carbon::parse($booking->event_date)->isFuture())
                    <button onclick="addToCalendar({{ json_encode($booking) }})" 
                            class="inline-flex items-center px-3 py-1.5 border border-green-300 text-sm font-medium rounded text-green-700 bg-green-50 hover:bg-green-100">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        Add to Calendar
                    </button>
                @endif

                @if($isCompleted && (!$booking->post_evaluation_path || !$booking->accomplishment_report_path))
                    <button onclick="showPostEventUpload({{ $booking->id }})" 
                            class="inline-flex items-center px-3 py-1.5 border border-blue-300 text-sm font-medium rounded text-blue-700 bg-blue-50 hover:bg-blue-100">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                        Upload Documents
                    </button>
                @endif
            </div>

            <div class="flex items-center space-x-2">
                @if($booking->status === 'pending')
                    <button onclick="showCancelModal({{ $booking->id }})" 
                            class="text-red-600 hover:text-red-800 text-sm font-medium">
                        Cancel
                    </button>
                @endif
                
                <span class="text-xs text-gray-500">
                    {{ \Carbon\Carbon::parse($booking->updated_at)->diffForHumans() }}
                </span>
            </div>
        </div>
    </div>
</div>