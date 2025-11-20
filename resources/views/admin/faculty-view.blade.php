<x-admin-layout>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Event Notifications - Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .tab-button {
            padding: 12px 24px;
            font-weight: 500;
            border-bottom: 3px solid transparent;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .tab-button:hover {
            background: #f3f4f6;
        }
        .tab-button.active {
            color: #2563eb;
            border-bottom-color: #2563eb;
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
        .table-container {
            overflow-x: auto;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        thead {
            position: sticky;
            top: 0;
            z-index: 10;
            background: #f9fafb;
        }
        thead th {
            background: #f9fafb;
            border-bottom: 2px solid #e5e7eb;
            padding: 12px 16px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            color: #6b7280;
            white-space: nowrap;
        }
        tbody tr {
            background: white;
            border-bottom: 1px solid #e5e7eb;
            transition: all 0.15s ease;
        }
        tbody tr:hover {
            background: #f9fafb;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        tbody td {
            padding: 12px 16px;
            font-size: 14px;
            color: #374151;
        }
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
            white-space: nowrap;
        }
        .filter-panel {
            max-height: 600px;
            overflow: visible;
        }
        .filter-panel.collapsed {
            max-height: 0;
            overflow: hidden;
        }
        .fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .action-button {
            padding: 6px 12px;
            font-size: 13px;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.15s ease;
            white-space: nowrap;
        }
        .tag {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 500;
            margin-right: 4px;
            margin-bottom: 2px;
        }
        .info-card {
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
        }
        .announcement-box {
            border-left: 4px solid #10b981;
            background: #f0fdf4;
            padding: 1rem;
            border-radius: 0.5rem;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b">
        <div class="max-w-full mx-auto px-6">
            <div class="flex items-center justify-between py-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Faculty Event Notifications</h1>
                    <p class="text-sm text-gray-600 mt-1">{{ $events->total() }} total events</p>
                </div>
                <div class="flex items-center space-x-3">
                    <button onclick="toggleFilters()" class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                        </svg>
                        Filters
                    </button>
                    <button onclick="window.print()" class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                        </svg>
                        Print
                    </button>
                    <button onclick="location.reload()" class="inline-flex items-center px-3 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Refresh
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Bar -->
    <div class="bg-white border-b">
        <div class="max-w-full mx-auto px-6">
            <div class="flex overflow-x-auto py-3 space-x-6">
                <div class="flex items-center space-x-2 flex-shrink-0">
                    <div class="w-2 h-2 bg-indigo-500 rounded-full"></div>
                    <span class="text-sm text-gray-600">Total Events</span>
                    <span class="font-semibold text-indigo-600">{{ $stats['total'] }}</span>
                </div>
                <div class="flex items-center space-x-2 flex-shrink-0">
                    <div class="w-2 h-2 bg-yellow-500 rounded-full"></div>
                    <span class="text-sm text-gray-600">Pending</span>
                    <span class="font-semibold text-yellow-600">{{ $stats['pending'] }}</span>
                </div>
                <div class="flex items-center space-x-2 flex-shrink-0">
                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                    <span class="text-sm text-gray-600">Acknowledged</span>
                    <span class="font-semibold text-green-600">{{ $stats['acknowledged'] }}</span>
                </div>
                <div class="flex items-center space-x-2 flex-shrink-0">
                    <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                    <span class="text-sm text-gray-600">Upcoming</span>
                    <span class="font-semibold text-red-600">{{ $stats['upcoming'] }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-full mx-auto px-6 py-6">
        <!-- Filters Panel -->
        <div id="filter-panel" class="filter-panel bg-white rounded-lg shadow-sm border mb-6">
            <div class="p-6">
                <form id="filter-form" method="GET" action="{{ route('admin.faculty-view.index') }}">
                    <div class="grid grid-cols-1 md:grid-cols-6 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Event, requester..." 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                                <option value="">All Status</option>
                                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="acknowledged" {{ request('status') === 'acknowledged' ? 'selected' : '' }}>Acknowledged</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date Range</label>
                            <select name="date_range" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                                <option value="">All Dates</option>
                                <option value="today" {{ request('date_range') === 'today' ? 'selected' : '' }}>Today</option>
                                <option value="this_week" {{ request('date_range') === 'this_week' ? 'selected' : '' }}>This Week</option>
                                <option value="this_month" {{ request('date_range') === 'this_month' ? 'selected' : '' }}>This Month</option>
                                <option value="upcoming" {{ request('date_range') === 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Facility</label>
                            <select name="facility_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                                <option value="">All Facilities</option>
                                @foreach($facilities as $facility)
                                    <option value="{{ $facility->id }}" {{ request('facility_id') == $facility->id ? 'selected' : '' }}>
                                        {{ $facility->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                            <select name="department" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                                <option value="">All Departments</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department }}" {{ request('department') == $department ? 'selected' : '' }}>
                                        {{ $department }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-end space-x-2">
                            <button type="button" onclick="resetFilters()" class="text-sm text-blue-600 hover:text-blue-800">
                                Reset
                            </button>
                            <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">
                                Apply
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-lg shadow-sm table-container">
            <table>
                <thead>
                    <tr>
                        <th style="width: 100px;">ID</th>
                        <th style="min-width: 250px;">Event Details</th>
                        <th style="min-width: 150px;">Venue/Location</th>
                        <th style="min-width: 110px;">Event Date</th>
                        <th style="min-width: 120px;">Time</th>
                        <th style="min-width: 150px;">Organizer</th>
                        <th style="min-width: 100px;">Status</th>
                        <th style="min-width: 100px;">Comments</th>
                        <th style="min-width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($events as $event)
                        @php
                            $status = $event->faculty_status ?? 'pending';
                            $statusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'acknowledged' => 'bg-green-100 text-green-800',
                            ];
                            $statusStyle = $statusColors[$status] ?? 'bg-gray-100 text-gray-800';
                            $statusText = ucfirst($status);

                            $comments = [];
                            if ($event->faculty_comments) {
                                if (is_string($event->faculty_comments)) {
                                    $comments = json_decode($event->faculty_comments, true) ?? [];
                                } elseif (is_array($event->faculty_comments)) {
                                    $comments = $event->faculty_comments;
                                }
                            }
                            $commentCount = count($comments);
                        @endphp
                        <tr>
                            <td><span class="font-mono text-xs text-gray-500">FE-{{ str_pad($event->id, 4, '0', STR_PAD_LEFT) }}</span></td>
                            <td>
                                <div class="font-medium text-gray-900">{{ $event->event_name }}</div>
                                <div class="flex flex-wrap gap-1 mt-1">
                                    <span class="tag bg-blue-100 text-blue-800">{{ $event->department }}</span>
                                    
                                </div>
                            </td>
                            <td>
                                <div class="text-sm text-gray-900">{{ $event->facility->name }}</div>
                                <div class="text-xs text-gray-500">{{ $event->facility->locationRecord->name ?? 'N/A' }}</div>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($event->event_date)->format('M j, Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($event->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($event->end_time)->format('g:i A') }}</td>
                            <td>
                                <div class="text-sm text-gray-900">{{ $event->requested_by }}</div>
                                <div class="text-xs text-gray-500">{{ $event->user->email }}</div>
                            </td>
                            <td>
                                <span class="status-badge {{ $statusStyle }}">{{ $statusText }}</span>
                                @if($event->faculty_acknowledged_at)
                                    <div class="text-xs text-gray-500 mt-1">
                                        {{ \Carbon\Carbon::parse($event->faculty_acknowledged_at)->format('M j, g:i A') }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if($commentCount > 0)
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                                        </svg>
                                        {{ $commentCount }}
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400">No comments</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center space-x-2">
                                    <button onclick="viewDetails({{ $event->id }})" 
                                            class="action-button bg-blue-600 text-white hover:bg-blue-700"
                                            title="View Details">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </button>
                                    
                                    @if($status === 'pending')
                                        @cannot('viewOnly')
                                        <button onclick="acknowledgeEvent({{ $event->id }})" 
                                                class="action-button bg-green-600 text-white hover:bg-green-700"
                                                title="Acknowledge">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </button>
                                        @endcannot
                                    @endif
                                    
                                    @cannot('viewOnly')
                                    <button onclick="addComment({{ $event->id }})" 
                                            class="action-button bg-purple-600 text-white hover:bg-purple-700"
                                            title="Add Comment">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                                        </svg>
                                    </button>
                                    @endcannot
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-12">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No faculty events found</h3>
                                <p class="mt-1 text-sm text-gray-500">Events sent to faculty will appear here</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($events->hasPages())
            <div class="mt-6 flex items-center justify-between">
                <div class="text-sm text-gray-600">
                    Showing {{ $events->firstItem() }}-{{ $events->lastItem() }} of {{ $events->total() }} events
                </div>
                <div class="flex items-center space-x-2">
                    {{ $events->appends(request()->query())->links() }}
                </div>
            </div>
        @endif
    </div>

    <!-- Details Modal -->
    <div id="detailsModal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4" onclick="closeModal()">
            <div class="bg-white rounded-xl shadow-2xl max-w-5xl w-full fade-in max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
                <div class="sticky top-0 bg-white border-b z-10">
                    <div class="flex items-center justify-between px-6 py-4">
                        <h3 class="text-xl font-semibold text-gray-900">Event Announcement Details</h3>
                        <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <div id="modalContent" class="p-6">
                    <div class="flex justify-center py-12">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Modal -->
    <div id="imageModal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black bg-opacity-90 flex items-center justify-center p-4" onclick="closeImageModal()">
            <div class="relative max-w-7xl w-full h-full flex items-center justify-center" onclick="event.stopPropagation()">
                <button onclick="closeImageModal()" class="absolute top-4 right-4 text-white hover:text-gray-300 z-10">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
                <img id="imageModalImg" src="" alt="Facility" class="max-w-full max-h-full object-contain rounded-lg shadow-2xl">
            </div>
        </div>
    </div>

    <!-- Acknowledge Confirmation Modal -->
    <div id="acknowledgeModal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4" onclick="closeAcknowledgeModal()">
            <div class="bg-white rounded-xl shadow-2xl max-w-md w-full fade-in" onclick="event.stopPropagation()">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="ml-3 text-lg font-semibold text-gray-900">Acknowledge Event</h3>
                        </div>
                        <button onclick="closeAcknowledgeModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <div class="mb-6">
                        <p class="text-gray-600">Are you sure you want to acknowledge this event?</p>
                        <p class="text-sm text-gray-500 mt-2">This confirms you have received the event details and will announce it to students.</p>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeAcknowledgeModal()" class="px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 font-medium">
                            Cancel
                        </button>
                        <button type="button" onclick="confirmAcknowledge()" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium">
                            Acknowledge
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Comment Modal -->
    <div id="commentModal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4" onclick="closeCommentModal()">
            <div class="bg-white rounded-xl shadow-2xl max-w-md w-full fade-in" onclick="event.stopPropagation()">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Add Faculty Comment</h3>
                        <button onclick="closeCommentModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <form id="commentForm" onsubmit="submitComment(event)">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Comment</label>
                            <textarea name="comment" 
                                      rows="4" 
                                      required
                                      maxlength="500"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" 
                                      placeholder="Add notes, questions, or feedback about this event..."></textarea>
                            <p class="mt-1 text-xs text-gray-500">Max 500 characters</p>
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="closeCommentModal()" class="px-4 py-2 text-gray-600 hover:text-gray-800">
                                Cancel
                            </button>
                            <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                                Add Comment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="hidden fixed bottom-4 right-4 px-6 py-3 rounded-lg shadow-lg text-white font-medium z-50 max-w-sm"></div>

    <script>
        let currentEventId = null;
        let pendingAcknowledgeId = null;
        let filtersExpanded = true;

        function toggleFilters() {
            const panel = document.getElementById('filter-panel');
            filtersExpanded = !filtersExpanded;
            panel.classList.toggle('collapsed', !filtersExpanded);
        }

        function resetFilters() {
            document.querySelectorAll('#filter-form input, #filter-form select').forEach(input => {
                if (input.type === 'checkbox') input.checked = false;
                else if (input.tagName === 'SELECT') input.selectedIndex = 0;
                else input.value = '';
            });
            document.getElementById('filter-form').submit();
        }

        function viewDetails(eventId) {
            currentEventId = eventId;
            const modal = document.getElementById('detailsModal');
            const content = document.getElementById('modalContent');
            
            modal.classList.remove('hidden');
            content.innerHTML = '<div class="flex justify-center py-12"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div></div>';
            
            fetch(`/admin/faculty-view/${eventId}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    content.innerHTML = buildDetailsHTML(data.booking);
                } else {
                    showToast(data.message || 'Error loading details', 'error');
                    closeModal();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Failed to load details', 'error');
                closeModal();
            });
        }

        function buildDetailsHTML(booking) {
            const status = booking.faculty_status || 'pending';
            const statusColors = {
                'pending': 'bg-yellow-100 text-yellow-800',
                'acknowledged': 'bg-green-100 text-green-800'
            };
            
            // Parse comments safely
            let comments = [];
            if (booking.faculty_comments) {
                try {
                    // Check if it's already an array
                    if (Array.isArray(booking.faculty_comments)) {
                        comments = booking.faculty_comments;
                    } else if (typeof booking.faculty_comments === 'string') {
                        comments = JSON.parse(booking.faculty_comments);
                    }
                } catch (e) {
                    console.error('Error parsing faculty comments:', e);
                    comments = [];
                }
            }

        
            
            // Parse equipment if it exists
            let equipment = [];
            if (booking.equipment) {
                try {
                    equipment = typeof booking.equipment === 'string' 
                        ? JSON.parse(booking.equipment) 
                        : booking.equipment;
                    if (!Array.isArray(equipment)) {
                        equipment = equipment ? [equipment] : [];
                    }
                } catch (e) {
                    console.error('Error parsing equipment:', e);
                }
            }
            
            // Parse committees if they exist
            let committees = {};
            if (booking.committees) {
                try {
                    committees = typeof booking.committees === 'string' 
                        ? JSON.parse(booking.committees) 
                        : booking.committees;
                } catch (e) {
                    console.error('Error parsing committees:', e);
                }
            }
            
            let html = `
                <div class="space-y-6">
                    <!-- Header Section with Facility Image -->
                    <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg p-6 text-white">
                        <div class="flex items-start gap-6">
                            ${booking.facility?.image_url ? `
                                <div class="flex-shrink-0 cursor-pointer group" onclick="openImageModal('${booking.facility.image_url.startsWith('http') ? booking.facility.image_url : '/storage/' + booking.facility.image_url}')">
                                    <div class="relative">
                                        <img src="${booking.facility.image_url.startsWith('http') ? booking.facility.image_url : '/storage/' + booking.facility.image_url}" 
                                            alt="${escapeHtml(booking.facility.name)}"
                                            class="w-32 h-32 rounded-lg object-cover shadow-lg border-2 border-white transition-transform group-hover:scale-105"
                                            onerror="this.src='/storage/facilities/default.jpg'; this.onerror=null;">
                                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all rounded-lg flex items-center justify-center">
                                            <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            ` : `
                                <div class="flex-shrink-0">
                                    <div class="w-32 h-32 rounded-lg bg-white/20 flex items-center justify-center border-2 border-white">
                                        <svg class="w-16 h-16 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                        </svg>
                                    </div>
                                </div>
                            `}
                            <div class="flex-1">
                                <div class="text-sm opacity-90 mb-1">Event ID: FE-${String(booking.id).padStart(4, '0')}</div>
                                <h3 class="text-2xl font-bold mb-2">${escapeHtml(booking.event_name)}</h3>
                                <div class="flex flex-wrap gap-2 mb-3">
                                    <span class="px-3 py-1 bg-white/20 rounded-full text-sm backdrop-blur-sm flex items-center">
                                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                        </svg>
                                        ${escapeHtml(booking.facility?.name || 'N/A')}
                                    </span>
                                    <span class="px-3 py-1 bg-white/20 rounded-full text-sm backdrop-blur-sm flex items-center">
                                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                        </svg>
                                        ${escapeHtml(booking.department || 'N/A')}
                                    </span>
                                    <span class="status-badge ${statusColors[status]}">${ucfirst(status)}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Event Information -->
                    <div class="bg-white border rounded-lg p-5">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Event Details
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Event Date</label>
                                <div class="text-base text-gray-900 font-medium">${formatDate(booking.event_date)}</div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Time</label>
                                <div class="text-base text-gray-900 font-medium">${formatTime(booking.start_time)} - ${formatTime(booking.end_time)}</div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Expected Attendance</label>
                                <div class="text-base text-gray-900">${booking.expected_attendees || 'N/A'} people</div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Modality</label>
                                <div class="text-base text-gray-900">${escapeHtml(booking.modality || 'N/A')}</div>
                            </div>
                            ${booking.venue ? `
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Venue</label>
                                    <div class="text-base text-gray-900">${escapeHtml(booking.venue)}</div>
                                </div>
                            ` : ''}
                            ${booking.classroom_number ? `
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Classroom Number</label>
                                    <div class="text-base text-gray-900">${escapeHtml(booking.classroom_number)}</div>
                                </div>
                            ` : ''}
                            ${booking.overall_in_charge ? `
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Overall In-Charge</label>
                                    <div class="text-base text-gray-900">${escapeHtml(booking.overall_in_charge)}</div>
                                </div>
                            ` : ''}
                        </div>
                        ${booking.description ? `
                            <div class="mt-4">
                                <label class="block text-xs font-medium text-gray-500 mb-1">Event Description</label>
                                <div class="text-sm text-gray-700 whitespace-pre-wrap bg-gray-50 rounded p-3">${escapeHtml(booking.description)}</div>
                            </div>
                        ` : ''}
                    </div>

                    <!-- Requester Information -->
                    <div class="bg-white border rounded-lg p-5">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Requester Information
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Name</label>
                                <div class="text-base text-gray-900">${escapeHtml(booking.requested_by || 'N/A')}</div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Email</label>
                                <div class="text-base text-gray-900">${escapeHtml(booking.user?.email || 'N/A')}</div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Department</label>
                                <div class="text-base text-gray-900">${escapeHtml(booking.department || 'N/A')}</div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Contact Information</label>
                                <div class="text-base text-gray-900">${escapeHtml(booking.contact_info || 'N/A')}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Equipment & Requirements -->
                    ${equipment.length > 0 || booking.additional_notes ? `
                        <div class="bg-white border rounded-lg p-5">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                                Equipment & Requirements
                            </h4>
                            ${equipment.length > 0 ? `
                                <div class="mb-4">
                                    <label class="block text-xs font-medium text-gray-500 mb-2">Requested Equipment</label>
                                    <div class="flex flex-wrap gap-2">
                                        ${equipment.map(item => `
                                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">
                                                ${escapeHtml(item)}
                                            </span>
                                        `).join('')}
                                    </div>
                                </div>
                            ` : ''}
                            ${booking.additional_notes ? `
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Additional Notes</label>
                                    <div class="text-sm text-gray-700 whitespace-pre-wrap bg-gray-50 rounded p-3">${escapeHtml(booking.additional_notes)}</div>
                                </div>
                            ` : ''}
                        </div>
                    ` : ''}

                    <!-- Committee Assignments -->
                    ${Object.keys(committees).length > 0 ? `
                        <div class="bg-white border rounded-lg p-5">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                Committee Assignments
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                ${Object.entries(committees).map(([key, value]) => {
                                    const labels = {
                                        'invitation': 'Invitation Committee',
                                        'program': 'Program Committee',
                                        'sound_system': 'Sound System Committee',
                                        'stage_decoration': 'Stage Decoration Committee',
                                        'demolition_cleanup': 'Demolition/Clean-up Committee',
                                        'food_refreshments': 'Food/Refreshments Committee',
                                        'safety_security': 'Safety & Security Committee',
                                        'documentation': 'Documentation Committee',
                                        'registration': 'Registration Committee',
                                        'evaluation': 'Evaluation Committee'
                                    };
                                    return value ? `
                                        <div class="flex items-start">
                                            <div class="flex-shrink-0 w-2 h-2 bg-indigo-500 rounded-full mt-2 mr-2"></div>
                                            <div class="flex-1">
                                                <div class="text-xs text-gray-500">${labels[key] || key}</div>
                                                <div class="text-sm text-gray-900">${escapeHtml(value)}</div>
                                            </div>
                                        </div>
                                    ` : '';
                                }).join('')}
                            </div>
                        </div>
                    ` : ''}

                    ${booking.faculty_notes ? `
                        <div class="bg-white border rounded-lg p-5">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                                </svg>
                                Notes from Event Management
                            </h4>
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                <p class="text-sm text-gray-700 whitespace-pre-wrap">${escapeHtml(booking.faculty_notes)}</p>
                            </div>
                        </div>
                    ` : ''}

                    <!-- Faculty Comments Section -->
                    ${comments.length > 0 ? `
                        <div class="bg-gradient-to-r from-purple-50 to-pink-50 border-2 border-purple-300 rounded-lg p-5">
                            <div class="flex items-center justify-between mb-4">
                                <h4 class="text-lg font-semibold text-purple-900 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    Faculty Comments
                                </h4>
                            </div>
                            
                            <div class="space-y-3">
                                ${comments.map((comment, commentIndex) => `
                                    <div class="bg-white border-l-4 border-purple-500 p-4 rounded shadow-sm">
                                        <div class="flex items-start mb-2">
                                            <div class="flex-shrink-0">
                                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-purple-500 to-purple-700 flex items-center justify-center text-white font-bold text-xs shadow">
                                                    F
                                                </div>
                                            </div>
                                            <div class="ml-3 flex-1">
                                                <div class="flex items-center justify-between">
                                                    <p class="text-sm font-semibold text-gray-900">Faculty</p>
                                                    <span class="text-xs text-gray-500">${formatDateTime(comment.created_at)}</span>
                                                </div>
                                                <p class="text-xs text-gray-600 mt-0.5">Comment ${comments.length > 1 ? '#' + (commentIndex + 1) : ''}</p>
                                            </div>
                                        </div>
                                        <div class="ml-11">
                                            <p class="text-sm text-gray-800 whitespace-pre-wrap">${escapeHtml(comment.comment)}</p>
                                        </div>
                                        
                                        ${comment.admin_replies && comment.admin_replies.length > 0 ? `
                                            <div class="ml-11 mt-3 space-y-3">
                                                ${comment.admin_replies.map((reply, replyIndex) => `
                                                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded shadow-sm">
                                                        <div class="flex items-start mb-2">
                                                            <div class="flex-shrink-0">
                                                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white font-bold text-xs shadow">
                                                                    EM
                                                                </div>
                                                            </div>
                                                            <div class="ml-3 flex-1">
                                                                <div class="flex items-center justify-between">
                                                                    <p class="text-sm font-semibold text-gray-900">Event Management</p>
                                                                    <span class="text-xs text-gray-500">${formatDateTime(reply.replied_at)}</span>
                                                                </div>
                                                                <p class="text-xs text-gray-600 mt-0.5">Response ${comment.admin_replies.length > 1 ? '#' + (replyIndex + 1) : ''} • by ${escapeHtml(reply.replied_by)}</p>
                                                            </div>
                                                        </div>
                                                        <div class="ml-11">
                                                            <p class="text-sm text-gray-800 whitespace-pre-wrap">${escapeHtml(reply.reply)}</p>
                                                        </div>
                                                    </div>
                                                `).join('')}
                                            </div>
                                        ` : comment.admin_reply ? `
                                            <!-- Fallback for old format (single reply) -->
                                            <div class="ml-11 mt-3">
                                                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded shadow-sm">
                                                    <div class="flex items-start mb-2">
                                                        <div class="flex-shrink-0">
                                                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white font-bold text-xs shadow">
                                                                EM
                                                            </div>
                                                        </div>
                                                        <div class="ml-3 flex-1">
                                                            <div class="flex items-center justify-between">
                                                                <p class="text-sm font-semibold text-gray-900">Event Management</p>
                                                                <span class="text-xs text-gray-500">${formatDateTime(comment.replied_at)}</span>
                                                            </div>
                                                            <p class="text-xs text-gray-600 mt-0.5">Response</p>
                                                        </div>
                                                    </div>
                                                    <div class="ml-11">
                                                        <p class="text-sm text-gray-800 whitespace-pre-wrap">${escapeHtml(comment.admin_reply)}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        ` : ''}
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    ` : ''}
                    
                    <!-- Status Timeline -->
                    <div class="bg-white border rounded-lg p-5">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Status Timeline
                        </h4>
                        <div class="space-y-4">
                            <!-- Sent to Faculty -->
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-3 flex-1">
                                    <div class="text-sm font-medium text-gray-900">Sent to Faculty</div>
                                    <div class="text-xs text-gray-500">${formatDateTime(booking.created_at)}</div>
                                </div>
                            </div>
                            
                            ${booking.faculty_acknowledged_at ? `
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ml-3 flex-1">
                                        <div class="text-sm font-medium text-gray-900">Acknowledged by Faculty</div>
                                        <div class="text-xs text-gray-500">${formatDateTime(booking.faculty_acknowledged_at)}</div>
                                        ${booking.faculty_acknowledged_by_user ? `
                                            <div class="text-xs text-gray-600 mt-1">by ${escapeHtml(booking.faculty_acknowledged_by_user.name)}</div>
                                        ` : ''}
                                    </div>
                                </div>
                            ` : ''}
                        </div>
                    </div>
                </div>
            `;
            
            return html;
        }

        function closeModal() {
            document.getElementById('detailsModal').classList.add('hidden');
        }

        function openImageModal(imageUrl) {
            const modal = document.getElementById('imageModal');
            const img = document.getElementById('imageModalImg');
            
            if (modal && img) {
                img.src = imageUrl;
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeImageModal() {
            const modal = document.getElementById('imageModal');
            if (modal) {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }

        function acknowledgeEvent(eventId) {
            pendingAcknowledgeId = eventId;
            document.getElementById('acknowledgeModal').classList.remove('hidden');
        }

        function acknowledgeEventFromModal(eventId) {
            closeModal();
            acknowledgeEvent(eventId);
        }

        function closeAcknowledgeModal() {
            document.getElementById('acknowledgeModal').classList.add('hidden');
            pendingAcknowledgeId = null;
        }

        function confirmAcknowledge() {
            if (!pendingAcknowledgeId) return;
            
            const eventId = pendingAcknowledgeId;
            closeAcknowledgeModal();

            const btn = document.querySelector(`button[onclick="acknowledgeEvent(${eventId})"]`);
            if (btn) {
                const originalHTML = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"></div>';

                fetch(`/admin/faculty-view/${eventId}/acknowledge`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        showToast(data.message || 'An error occurred', 'error');
                        btn.disabled = false;
                        btn.innerHTML = originalHTML;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('An error occurred while acknowledging the event', 'error');
                    btn.disabled = false;
                    btn.innerHTML = originalHTML;
                });
            }
        }

        function addComment(eventId) {
            currentEventId = eventId;
            document.getElementById('commentModal').classList.remove('hidden');
            setTimeout(() => {
                const textarea = document.querySelector('#commentForm textarea[name="comment"]');
                if (textarea) textarea.focus();
            }, 100);
        }

        function addCommentFromModal(eventId) {
            closeModal();
            addComment(eventId);
        }

        function closeCommentModal() {
            document.getElementById('commentModal').classList.add('hidden');
            document.getElementById('commentForm').reset();
            currentEventId = null;
        }

        function submitComment(event) {
            event.preventDefault();
            
            if (!currentEventId) {
                showToast('No event selected', 'error');
                return;
            }

            const form = event.target;
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalHTML = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white inline-block mr-2"></div>Submitting...';

            const formData = new FormData(form);

            fetch(`/admin/faculty-view/${currentEventId}/comment`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    closeCommentModal();
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showToast(data.message || 'An error occurred', 'error');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalHTML;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('An error occurred while adding the comment', 'error');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalHTML;
            });
        }

        function showToast(message, type = 'info') {
            const toast = document.getElementById('toast');
            if (!toast) return;
            
            const colors = {
                'success': 'bg-green-600',
                'error': 'bg-red-600',
                'info': 'bg-blue-600',
                'warning': 'bg-yellow-600'
            };
            
            toast.textContent = message;
            toast.className = `fixed bottom-4 right-4 px-6 py-3 rounded-lg shadow-lg text-white font-medium z-50 max-w-sm ${colors[type] || colors.info}`;
            toast.classList.remove('hidden');
            
            setTimeout(() => {
                toast.classList.add('hidden');
            }, 3000);
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function formatDate(dateString) {
            if (!dateString) return 'N/A';
            try {
                return new Date(dateString).toLocaleDateString('en-US', { 
                    weekday: 'long',
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric' 
                });
            } catch (e) {
                return dateString;
            }
        }

        function formatTime(timeString) {
            if (!timeString) return 'N/A';
            try {
                const parts = timeString.split(':');
                const hours = parseInt(parts[0]);
                const minutes = parts[1];
                const ampm = hours >= 12 ? 'PM' : 'AM';
                const displayHours = hours % 12 || 12;
                return `${displayHours}:${minutes} ${ampm}`;
            } catch (e) {
                return timeString;
            }
        }

        function formatDateTime(dateTimeString) {
            if (!dateTimeString) return 'N/A';
            try {
                return new Date(dateTimeString).toLocaleString('en-US', { 
                    year: 'numeric', 
                    month: 'short', 
                    day: 'numeric',
                    hour: 'numeric',
                    minute: '2-digit',
                    hour12: true
                });
            } catch (e) {
                return dateTimeString;
            }
        }

        function ucfirst(str) {
            if (!str) return '';
            return str.charAt(0).toUpperCase() + str.slice(1);
        }

        // Close modals when clicking outside
        document.getElementById('detailsModal')?.addEventListener('click', (e) => {
            if (e.target.id === 'detailsModal') closeModal();
        });

        document.getElementById('acknowledgeModal')?.addEventListener('click', (e) => {
            if (e.target.id === 'acknowledgeModal') closeAcknowledgeModal();
        });

        document.getElementById('commentModal')?.addEventListener('click', (e) => {
            if (e.target.id === 'commentModal') closeCommentModal();
        });

        document.getElementById('imageModal')?.addEventListener('click', (e) => {
            if (e.target.id === 'imageModal') closeImageModal();
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeModal();
                closeAcknowledgeModal();
                closeCommentModal();
                closeImageModal();
            }
        });
    </script>

    <style>
        @media print {
            .no-print,
            button,
            .bg-blue-600,
            .bg-white.border {
                display: none !important;
            }
            
            table {
                page-break-inside: auto;
            }
            
            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
        }

        button:disabled {
            cursor: not-allowed;
            opacity: 0.6;
        }

        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible {
            outline: 2px solid #6366f1;
            outline-offset: 2px;
        }

        button,
        a,
        tr {
            transition: all 0.15s ease-in-out;
        }

        tbody tr:hover {
            background-color: #f9fafb;
        }

        .overflow-x-auto::-webkit-scrollbar {
            height: 8px;
        }

        .overflow-x-auto::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        .overflow-x-auto::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        .overflow-x-auto::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        #detailsModal > div > div,
        #acknowledgeModal > div,
        #commentModal > div,
        #imageModal > div > div {
            animation: modalSlideIn 0.3s ease-out;
        }

        @keyframes modalSlideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        #toast:not(.hidden) {
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .info-card {
            position: relative;
            overflow: hidden;
        }

        .info-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0%, 100% {
                transform: translate(-50%, -50%) rotate(0deg);
            }
            50% {
                transform: translate(-30%, -30%) rotate(180deg);
            }
        }

        .announcement-box {
            animation: pulse-subtle 2s ease-in-out infinite;
        }

        @keyframes pulse-subtle {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.2);
            }
            50% {
                box-shadow: 0 0 0 10px rgba(16, 185, 129, 0);
            }
        }

        /* Print styles for announcement box */
        @media print {
            .announcement-box {
                page-break-inside: avoid;
                border: 2px solid #10b981 !important;
                animation: none;
            }
            
            .info-card {
                page-break-inside: avoid;
                background: #667eea !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }

        /* Hover effects for action buttons */
        .action-button {
            position: relative;
            overflow: hidden;
        }

        .action-button::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .action-button:hover::before {
            width: 300px;
            height: 300px;
        }

        /* Status badge animation */
        .status-badge {
            position: relative;
            overflow: hidden;
        }

        .status-badge.bg-yellow-100 {
            animation: pulse-yellow 2s ease-in-out infinite;
        }

        @keyframes pulse-yellow {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.8;
            }
        }

        /* Tag hover effect */
        .tag {
            transition: all 0.2s ease;
        }

        .tag:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* Image modal zoom effect */
        #imageModalImg {
            transition: transform 0.3s ease;
        }

        #imageModalImg:hover {
            transform: scale(1.02);
        }

        /* Gradient text effect */
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Loading spinner colors */
        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .animate-spin {
            animation: spin 1s linear infinite;
        }

        /* Focus ring colors */
        *:focus-visible {
            outline: 2px solid #667eea;
            outline-offset: 2px;
            border-radius: 4px;
        }

        /* Smooth transitions for all interactive elements */
        button, a, input, select, textarea {
            transition: all 0.2s ease-in-out;
        }

        /* Table row highlight on hover */
        tbody tr {
            position: relative;
        }

        tbody tr::after {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 4px;
            height: 100%;
            background: #667eea;
            transform: scaleY(0);
            transition: transform 0.2s ease;
        }

        tbody tr:hover::after {
            transform: scaleY(1);
        }

        /* Modal overlay backdrop blur */
        .fixed.inset-0.bg-black {
            backdrop-filter: blur(4px);
        }

        /* Comment card hover effect */
        .bg-gradient-to-r.from-gray-50 {
            transition: all 0.3s ease;
        }

        .bg-gradient-to-r.from-gray-50:hover {
            transform: translateX(4px);
        }

        /* Announcement box print background */
        .announcement-box * {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* Status timeline connector */
        .status-timeline {
            position: relative;
        }

        .status-timeline::before {
            content: '';
            position: absolute;
            left: 20px;
            top: 40px;
            bottom: 0;
            width: 2px;
            background: linear-gradient(to bottom, #3b82f6, #10b981);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .info-card {
                padding: 1rem;
            }

            .info-card h3 {
                font-size: 1.25rem;
            }

            table {
                font-size: 12px;
            }

            thead th {
                padding: 8px 12px;
            }

            tbody td {
                padding: 8px 12px;
            }

            .action-button {
                padding: 4px 8px;
            }
        }

        @media (max-width: 640px) {
            .grid.md\:grid-cols-2 {
                grid-template-columns: 1fr;
            }

            .max-w-5xl {
                max-width: 100%;
            }

            .px-6 {
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }

        /* Accessibility improvements */
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border-width: 0;
        }

        /* High contrast mode support */
        @media (prefers-contrast: high) {
            .status-badge {
                border: 2px solid currentColor;
            }

            .action-button {
                border: 2px solid currentColor;
            }
        }

        /* Reduced motion support */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* Dark mode support (if needed in future) */
        @media (prefers-color-scheme: dark) {
            /* Can add dark mode styles here if needed */
        }

        /* Print optimization */
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .no-print {
                display: none !important;
            }

            body {
                background: white !important;
            }

            .shadow-lg,
            .shadow-md,
            .shadow-sm,
            .shadow-xl,
            .shadow-2xl {
                box-shadow: none !important;
            }

            .border {
                border: 1px solid #000 !important;
            }

            .rounded-lg,
            .rounded-xl {
                border-radius: 0 !important;
            }
        }
    </style>
</body>
</html>
</x-admin-layout>