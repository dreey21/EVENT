<x-admin-layout>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OSAS Assistance Requests - Admin Dashboard</title>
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
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b">
        <div class="max-w-full mx-auto px-6">
            <div class="flex items-center justify-between py-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">OSAS Assistance Requests</h1>
                    <p class="text-sm text-gray-600 mt-1">{{ $requests->total() }} total requests</p>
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
                    <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                    <span class="text-sm text-gray-600">Completed</span>
                    <span class="font-semibold text-purple-600">{{ $stats['completed'] }}</span>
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
                <form id="filter-form" method="GET" action="{{ route('admin.osas-view.index') }}">
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Event, requester, dept..." 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                                <option value="">All Status</option>
                                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="acknowledged" {{ request('status') === 'acknowledged' ? 'selected' : '' }}>Acknowledged</option>
                                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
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
                        <th style="min-width: 150px;">Facility</th>
                        <th style="min-width: 110px;">Event Date</th>
                        <th style="min-width: 120px;">Time</th>
                        <th style="min-width: 150px;">Requested By</th>
                        <th style="min-width: 100px;">Status</th>
                        <th style="min-width: 100px;">Submitted</th>
                        <th style="min-width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $request)
                        @php
                            $osasStatus = $request->osas_status ?? 'pending';
                            $statusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'acknowledged' => 'bg-green-100 text-green-800',
                                'completed' => 'bg-green-100 text-green-800',
                            ];
                            $statusStyle = $statusColors[$osasStatus] ?? 'bg-gray-100 text-gray-800';
                            $statusText = ucfirst($osasStatus);
                            $isViewer = auth()->user()->role === 'viewer';
                        @endphp
                        <tr>
                            <td><span class="font-mono text-xs text-gray-500">OS-{{ str_pad($request->id, 4, '0', STR_PAD_LEFT) }}</span></td>
                            <td>
                                <div class="font-medium text-gray-900">{{ $request->event_name }}</div>
                                <div class="flex flex-wrap gap-1 mt-1">
                                    <span class="tag bg-blue-100 text-blue-800">{{ $request->department }}</span>
                                    @if($request->osas_notes)
                                        <span class="tag bg-gray-100 text-gray-800">
                                            <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                                            </svg>
                                            Notes
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="text-sm text-gray-900">{{ $request->facility->name }}</div>
                                <div class="text-xs text-gray-500">{{ $request->facility->locationRecord->name ?? 'N/A' }}</div>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($request->event_date)->format('M j, Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($request->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($request->end_time)->format('g:i A') }}</td>
                            <td>
                                <div class="text-sm text-gray-900">{{ $request->requested_by }}</div>
                                <div class="text-xs text-gray-500">{{ $request->user->email }}</div>
                            </td>
                            <td>
                                <span class="status-badge {{ $statusStyle }}">{{ $statusText }}</span>
                                @if($request->osas_acknowledged_at)
                                    <div class="text-xs text-gray-500 mt-1">
                                        {{ \Carbon\Carbon::parse($request->osas_acknowledged_at)->format('M j, g:i A') }}
                                    </div>
                                @endif
                            </td>
                            <td class="text-xs text-gray-500">{{ $request->created_at->format('M j, H:i') }}</td>
                            <td>
                                <div class="flex items-center space-x-2">
                                    <button onclick="viewDetails({{ $request->id }})" 
                                            class="action-button bg-blue-600 text-white hover:bg-blue-700"
                                            title="View Details">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </button>
                                    
                                    @if(!$isViewer)
                                        @if($osasStatus === 'pending')
                                            <button onclick="acknowledgeRequest({{ $request->id }})" 
                                                    class="action-button bg-green-600 text-white hover:bg-green-700"
                                                    title="Acknowledge">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            </button>
                                        @endif
                                        
                                        @if($osasStatus === 'acknowledged')
                                            <button onclick="completeRequest({{ $request->id }})" 
                                                    class="action-button bg-green-600 text-white hover:bg-green-700"
                                                    title="Complete">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </button>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-12">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No OSAS assistance requests found</h3>
                                <p class="mt-1 text-sm text-gray-500">Requests will appear here when users request OSAS assistance</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($requests->hasPages())
            <div class="mt-6 flex items-center justify-between">
                <div class="text-sm text-gray-600">
                    Showing {{ $requests->firstItem() }}-{{ $requests->lastItem() }} of {{ $requests->total() }} requests
                </div>
                <div class="flex items-center space-x-2">
                    {{ $requests->appends(request()->query())->links() }}
                </div>
            </div>
        @endif
    </div>

    <!-- Details Modal -->
    <div id="detailsModal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4" onclick="closeModal()">
            <div class="bg-white rounded-xl shadow-2xl max-w-4xl w-full fade-in max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
                <div class="sticky top-0 bg-white border-b z-10">
                    <div class="flex items-center justify-between px-6 py-4">
                        <h3 class="text-xl font-semibold text-gray-900">OSAS Request Details</h3>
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

    <!-- Complete Request Modal -->
    <div id="completeModal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4" onclick="closeCompleteModal()">
            <div class="bg-white rounded-xl shadow-2xl max-w-md w-full fade-in" onclick="event.stopPropagation()">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Complete OSAS Assistance</h3>
                        <button onclick="closeCompleteModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <form id="completeForm" onsubmit="submitComplete(event)">
                        @csrf
                        <div class="mb-4">
                            <label for="completion_notes" class="block text-sm font-medium text-gray-700 mb-2">
                                Completion Notes (Optional)
                            </label>
                            <textarea id="completion_notes"
                                      name="completion_notes" 
                                      rows="4" 
                                      maxlength="1000"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" 
                                      placeholder="Add any notes about the assistance provided..."></textarea>
                            <p class="mt-1 text-xs text-gray-500">
                                <span id="charCount">0</span>/1000 characters
                            </p>
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="closeCompleteModal()" class="px-4 py-2 text-gray-600 hover:text-gray-800">
                                Cancel
                            </button>
                            <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                                Mark Complete
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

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

    <!-- Toast Notification -->
    <div id="toast" class="hidden fixed bottom-4 right-4 px-6 py-3 rounded-lg shadow-lg text-white font-medium z-50 max-w-sm"></div>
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
                            <h3 class="ml-3 text-lg font-semibold text-gray-900">Acknowledge Request</h3>
                        </div>
                        <button onclick="closeAcknowledgeModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <div class="mb-6">
                        <p class="text-gray-600">Are you sure you want to acknowledge this OSAS request?</p>
                        <p class="text-sm text-gray-500 mt-2">This action will notify the requester that their request has been received and is being processed.</p>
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
    <!-- Reply to Event Modal -->
    <div id="reply-modal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4" onclick="closeReplyModal()">
            <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full fade-in max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
                <div class="sticky top-0 bg-white border-b z-10">
                    <div class="flex items-center justify-between px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">Reply to Event Management Department</h3>
                        <button onclick="closeReplyModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="p-6">
                    <!-- Event Info -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                        <h4 class="font-semibold text-blue-900 mb-2" id="reply-event-name"></h4>
                        <div class="text-sm text-blue-800" id="reply-event-details"></div>
                    </div>

                    <!-- Existing Request from Event Management -->
                    <div class="mb-4" id="reply-notes-section">
                        <!-- Notes will be loaded here -->
                    </div>

                    <!-- OSAS Reply Form -->
                    <form id="reply-form" onsubmit="handleOsasReply(event)">
                        <input type="hidden" id="reply-booking-id">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Your Response (from OSAS):</label>
                            <textarea id="reply-message" 
                                    rows="4" 
                                    required
                                    maxlength="1000"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" 
                                    placeholder="Type your response from OSAS to the Event Management Department..."></textarea>
                            <p class="mt-1 text-xs text-gray-500">Max 1000 characters • This message will be sent to the Event Management Department</p>
                        </div>

                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="closeReplyModal()" class="px-4 py-2 text-gray-600 hover:text-gray-800">
                                Cancel
                            </button>
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                Send to Event Management
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    let currentRequestId = null;
    let pendingAcknowledgeId = null;
    const csrfToken = '{{ csrf_token() }}';
    const isViewer = {{ auth()->user()->role === 'viewer' ? 'true' : 'false' }};
    let filtersExpanded = true;

    document.addEventListener('DOMContentLoaded', function() {
        console.log('OSAS View initialized');
        
        const notesField = document.getElementById('completion_notes');
        if (notesField) {
            notesField.addEventListener('input', (e) => {
                document.getElementById('charCount').textContent = e.target.value.length;
            });
        }
        
        setupKeyboardShortcuts();
    });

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

    function viewDetails(bookingId) {
        console.log('Viewing details for booking:', bookingId);
        
        const modal = document.getElementById('detailsModal');
        const content = document.getElementById('modalContent');
        
        if (!modal || !content) {
            console.error('Modal elements not found');
            return;
        }
        
        modal.classList.remove('hidden');
        content.innerHTML = '<div class="flex justify-center py-12"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div></div>';
        
        fetch(`/admin/osas-view/${bookingId}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Details loaded:', data);
            
            if (data.success) {
                content.innerHTML = buildDetailsHTML(data.booking);
            } else {
                console.error('Error in response:', data);
                showToast(data.message || 'Error loading details', 'error');
                closeModal();
            }
        })
        .catch(error => {
            console.error('Error loading details:', error);
            content.innerHTML = '<div class="text-center py-12 text-red-600">Error loading details: ' + error.message + '</div>';
            showToast('Failed to load details', 'error');
        });
    }

    function buildDetailsHTML(booking) {
        // Parse equipment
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
        
        // Parse committees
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

        // Determine status
        const status = booking.osas_status || 'pending';
        const statusColors = {
            'pending': 'bg-yellow-100 text-yellow-800',
            'acknowledged': 'bg-green-100 text-green-800',
            'completed': 'bg-purple-100 text-purple-800'
        };

        let eventManagementReplies = [];
        let osasReplies = [];

        // Event Management replies TO OSAS
        if (booking.event_management_replies_to_osas) {
            try {
                eventManagementReplies = typeof booking.event_management_replies_to_osas === 'string' 
                    ? JSON.parse(booking.event_management_replies_to_osas) 
                    : booking.event_management_replies_to_osas;
            } catch (e) {
                console.error('Error parsing event_management_replies_to_osas:', e);
            }
        }

        // OSAS replies TO Event Management
        if (booking.osas_replies_to_event_management) {
            try {
                osasReplies = typeof booking.osas_replies_to_event_management === 'string' 
                    ? JSON.parse(booking.osas_replies_to_event_management) 
                    : booking.osas_replies_to_event_management;
            } catch (e) {
                console.error('Error parsing osas_replies_to_event_management:', e);
            }
        }

        // BACKWARD COMPATIBILITY: Check old column if no new data exists
        if (osasReplies.length === 0 && booking.osas_admin_replies) {
            try {
                const oldReplies = typeof booking.osas_admin_replies === 'string' 
                    ? JSON.parse(booking.osas_admin_replies) 
                    : booking.osas_admin_replies;
                
                if (Array.isArray(oldReplies) && oldReplies.length > 0) {
                    osasReplies = oldReplies;
                    console.log('Using old osas_admin_replies:', oldReplies);
                }
            } catch (e) {
                console.error('Error parsing osas_admin_replies:', e);
            }
        }

        console.log('Event Management Replies:', eventManagementReplies);
        console.log('OSAS Replies:', osasReplies);
        
        let html = `
            <div class="space-y-6">
                <!-- Header Section with Facility Image -->
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg p-6 text-white">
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
                            <div class="text-sm opacity-90 mb-1">Booking ID: OS-${String(booking.id).padStart(4, '0')}</div>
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
                                <span class="status-badge ${statusColors[status]}">${status.charAt(0).toUpperCase() + status.slice(1)}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Event Information -->
                <div class="bg-white border rounded-lg p-5">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                        <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                
                <!-- Communication Thread with Event Management Department -->
                ${booking.osas_notes || eventManagementReplies.length > 0 || osasReplies.length > 0 ? `
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-2 border-blue-300 rounded-lg p-5">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-lg font-semibold text-blue-900 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                            </svg>
                            Communication with Event Management Department
                        </h4>
                        ${!isViewer ? `
                            <button onclick="showReplyModal(${booking.id}, '${escapeHtml(booking.event_name).replace(/'/g, "\\'")}', '${formatDate(booking.event_date)}', '${formatTime(booking.start_time)}')" 
                                    class="px-3 py-1 bg-blue-600 text-white rounded-lg text-xs hover:bg-blue-700 shadow-md">
                                <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                                </svg>
                                Reply to Event Management
                            </button>
                        ` : ''}
                    </div>
                    
                    <!-- Original Request to OSAS from Event Management -->
                    ${booking.osas_notes ? `
                        <div class="bg-white border-l-4 border-blue-500 p-4 rounded mb-3 shadow-sm">
                            <div class="flex items-start mb-2">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white font-bold text-xs shadow">
                                        EM
                                    </div>
                                </div>
                                <div class="ml-3 flex-1">
                                    <div class="flex items-center justify-between">
                                        <p class="text-sm font-semibold text-gray-900">Event Management Department</p>
                                        <span class="text-xs text-gray-500">${formatDateTime(booking.osas_assistance_requested_at || booking.created_at)}</span>
                                    </div>
                                    <p class="text-xs text-gray-600 mt-0.5">Initial Request for Assistance</p>
                                </div>
                            </div>
                            <div class="ml-11">
                                <p class="text-sm text-gray-800 whitespace-pre-wrap">${escapeHtml(booking.osas_notes)}</p>
                            </div>
                        </div>
                    ` : ''}
                    
                    <!-- Conversation Thread -->
                    ${eventManagementReplies.length > 0 || osasReplies.length > 0 ? `
                        <div class="space-y-3">
                            <div class="text-sm font-semibold text-blue-900 mb-2">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                                </svg>
                                Conversation Thread:
                            </div>
                            
                            ${(function() {
                                // Merge and sort all replies by timestamp
                                const allReplies = [
                                    ...eventManagementReplies.map(r => ({...r, source: 'Event Management'})),
                                    ...osasReplies.map(r => ({...r, source: 'OSAS'}))
                                ].sort((a, b) => new Date(a.replied_at) - new Date(b.replied_at));
                                
                                return allReplies.map((reply, index) => {
                                    const isOsas = reply.source === 'OSAS';
                                    return `
                                        <div class="bg-white border-l-4 ${isOsas ? 'border-amber-500' : 'border-blue-500'} p-4 rounded shadow-sm">
                                            <div class="flex items-start mb-2">
                                                <div class="flex-shrink-0">
                                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br ${isOsas ? 'from-orange-500 to-orange-600' : 'from-blue-500 to-blue-600'} flex items-center justify-center text-white font-bold text-xs shadow">
                                                        ${isOsas ? 'OS' : 'EM'}
                                                    </div>
                                                </div>
                                                <div class="ml-3 flex-1">
                                                    <div class="flex items-center justify-between">
                                                        <p class="text-sm font-semibold text-gray-900">${reply.source}</p>
                                                        <span class="text-xs text-gray-500">${formatDateTime(reply.replied_at)}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="ml-11">
                                                <p class="text-sm text-gray-800 whitespace-pre-wrap">${escapeHtml(reply.reply)}</p>
                                            </div>
                                        </div>
                                    `;
                                }).join('');
                            })()}
                        </div>
                    ` : ''}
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
                        <!-- Submitted -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-3 flex-1">
                                <div class="text-sm font-medium text-gray-900">Request Submitted</div>
                                <div class="text-xs text-gray-500">${formatDateTime(booking.created_at)}</div>
                            </div>
                        </div>
                        
                        ${booking.osas_acknowledged_at ? `
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-3 flex-1">
                                    <div class="text-sm font-medium text-gray-900">Acknowledged by OSAS</div>
                                    <div class="text-xs text-gray-500">${formatDateTime(booking.osas_acknowledged_at)}</div>
                                    ${booking.osas_acknowledged_by_user ? `
                                        <div class="text-xs text-gray-600 mt-1">by ${escapeHtml(booking.osas_acknowledged_by_user.name)}</div>
                                    ` : ''}
                                </div>
                            </div>
                        ` : ''}
                        
                        ${booking.osas_completed_at ? `
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-3 flex-1">
                                    <div class="text-sm font-medium text-gray-900">Assistance Completed</div>
                                    <div class="text-xs text-gray-500">${formatDateTime(booking.osas_completed_at)}</div>
                                    ${booking.osas_completion_notes ? `
                                        <div class="mt-2 text-sm text-gray-700 bg-gray-50 rounded p-2 whitespace-pre-wrap">${escapeHtml(booking.osas_completion_notes)}</div>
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
        const modal = document.getElementById('detailsModal');
        if (modal) {
            modal.classList.add('hidden');
        }
    }

    function acknowledgeRequest(bookingId) {
        if (isViewer) {
            showToast('Viewers cannot acknowledge requests', 'error');
            return;
        }

        pendingAcknowledgeId = bookingId;
        document.getElementById('acknowledgeModal').classList.remove('hidden');
    }

    function closeAcknowledgeModal() {
        document.getElementById('acknowledgeModal').classList.add('hidden');
        pendingAcknowledgeId = null;
    }

    function confirmAcknowledge() {
        if (!pendingAcknowledgeId) return;
        
        const bookingId = pendingAcknowledgeId;
        closeAcknowledgeModal();
        
        const btn = document.querySelector(`button[onclick="acknowledgeRequest(${bookingId})"]`);
        if (btn) {
            const originalHTML = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"></div>';
            
            fetch(`/admin/osas-view/${bookingId}/acknowledge`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showToast(data.message || 'Error occurred', 'error');
                    btn.disabled = false;
                    btn.innerHTML = originalHTML;
                }
            })
            .catch(error => {
                console.error('Error acknowledging request:', error);
                showToast('Failed to acknowledge request', 'error');
                btn.disabled = false;
                btn.innerHTML = originalHTML;
            });
        }
    }
    function showReplyModal(bookingId, eventName, eventDate, eventTime) {
        document.getElementById('reply-booking-id').value = bookingId;
        document.getElementById('reply-event-name').textContent = eventName;
        document.getElementById('reply-event-details').innerHTML = `
            <div class="flex items-center space-x-4 text-sm">
                <span><strong>Date:</strong> ${eventDate}</span>
                <span><strong>Time:</strong> ${eventTime}</span>
            </div>
        `;
        
        // Fetch full booking details to get conversation thread
        fetch(`/admin/osas-view/${bookingId}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const booking = data.booking;
                
                // Parse replies
                let eventManagementReplies = [];
                let osasReplies = [];

                if (booking.event_management_replies_to_osas) {
                    try {
                        eventManagementReplies = typeof booking.event_management_replies_to_osas === 'string' 
                            ? JSON.parse(booking.event_management_replies_to_osas) 
                            : booking.event_management_replies_to_osas;
                    } catch (e) {
                        console.error('Error parsing event_management_replies_to_osas:', e);
                    }
                }

                if (booking.osas_replies_to_event_management) {
                    try {
                        osasReplies = typeof booking.osas_replies_to_event_management === 'string' 
                            ? JSON.parse(booking.osas_replies_to_event_management) 
                            : booking.osas_replies_to_event_management;
                    } catch (e) {
                        console.error('Error parsing osas_replies_to_event_management:', e);
                    }
                }

                // Build conversation HTML
                let conversationHTML = '';
                
                // Original Request from Event Management
                if (booking.osas_notes) {
                    conversationHTML += `
                        <div class="bg-white border-l-4 border-blue-500 p-4 rounded mb-3 shadow-sm">
                            <div class="flex items-start mb-2">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white font-bold text-xs shadow">
                                        EM
                                    </div>
                                </div>
                                <div class="ml-3 flex-1">
                                    <div class="flex items-center justify-between">
                                        <p class="text-sm font-semibold text-gray-900">Event Management Department</p>
                                        <span class="text-xs text-gray-500">${formatDateTime(booking.osas_assistance_requested_at || booking.created_at)}</span>
                                    </div>
                                    <p class="text-xs text-gray-600 mt-0.5">Initial Request for Assistance</p>
                                </div>
                            </div>
                            <div class="ml-11">
                                <p class="text-sm text-gray-800 whitespace-pre-wrap">${escapeHtml(booking.osas_notes)}</p>
                            </div>
                        </div>
                    `;
                }

                // Conversation Thread
                if (eventManagementReplies.length > 0 || osasReplies.length > 0) {
                    // Merge and sort all replies by timestamp
                    const allReplies = [
                        ...eventManagementReplies.map(r => ({...r, source: 'Event Management'})),
                        ...osasReplies.map(r => ({...r, source: 'OSAS'}))
                    ].sort((a, b) => new Date(a.replied_at) - new Date(b.replied_at));
                    
                    conversationHTML += `
                        <div class="mb-3">
                            <div class="text-sm font-semibold text-blue-900 mb-2">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                                </svg>
                                Conversation Thread:
                            </div>
                            <div class="space-y-3">
                    `;
                    
                    allReplies.forEach(reply => {
                        const isOsas = reply.source === 'OSAS';
                        conversationHTML += `
                            <div class="bg-white border-l-4 ${isOsas ? 'border-amber-500' : 'border-blue-500'} p-4 rounded shadow-sm">
                                <div class="flex items-start mb-2">
                                    <div class="flex-shrink-0">
                                        <div class="w-8 h-8 rounded-full bg-gradient-to-br ${isOsas ? 'from-orange-500 to-orange-600' : 'from-blue-500 to-blue-600'} flex items-center justify-center text-white font-bold text-xs shadow">
                                            ${isOsas ? 'OS' : 'EM'}
                                        </div>
                                    </div>
                                    <div class="ml-3 flex-1">
                                        <div class="flex items-center justify-between">
                                            <p class="text-sm font-semibold text-gray-900">${reply.source}</p>
                                            <span class="text-xs text-gray-500">${formatDateTime(reply.replied_at)}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="ml-11">
                                    <p class="text-sm text-gray-800 whitespace-pre-wrap">${escapeHtml(reply.reply)}</p>
                                </div>
                            </div>
                        `;
                    });
                    
                    conversationHTML += `
                            </div>
                        </div>
                    `;
                }

                // Display the conversation
                const notesSection = document.getElementById('reply-notes-section');
                if (conversationHTML) {
                    notesSection.innerHTML = `
                        <label class="block text-sm font-medium text-gray-700 mb-2">Conversation History:</label>
                        <div class="max-h-96 overflow-y-auto space-y-3 mb-4 pr-2">
                            ${conversationHTML}
                        </div>
                    `;
                } else {
                    notesSection.innerHTML = '';
                }
            }
        })
        .catch(error => {
            console.error('Error fetching conversation:', error);
            const notesSection = document.getElementById('reply-notes-section');
            notesSection.innerHTML = `
                <div class="bg-red-50 border border-red-200 rounded p-3 text-sm text-red-800">
                    Error loading conversation history
                </div>
            `;
        });
        
        document.getElementById('reply-modal').classList.remove('hidden');
        document.getElementById('reply-message').focus();
    }

function closeReplyModal() {
    document.getElementById('reply-modal').classList.add('hidden');
    document.getElementById('reply-form').reset();
}

function handleOsasReply(e) {
    e.preventDefault();
    const bookingId = document.getElementById('reply-booking-id').value;
    const message = document.getElementById('reply-message').value;

    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalHTML = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white inline-block mr-2"></div>Sending...';

    fetch(`/admin/osas-view/${bookingId}/reply`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        body: JSON.stringify({ 
            reply: message
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message || 'Reply sent successfully', 'success');
            closeReplyModal();
            closeModal();
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showToast(data.message || 'Error sending reply', 'error');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalHTML;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error sending reply', 'error');
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalHTML;
    });
}

    function completeRequest(bookingId) {
        if (isViewer) {
            showToast('Viewers cannot complete requests', 'error');
            return;
        }

        currentRequestId = bookingId;
        const modal = document.getElementById('completeModal');
        if (modal) {
            modal.classList.remove('hidden');
            setTimeout(() => {
                const notesField = document.getElementById('completion_notes');
                if (notesField) {
                    notesField.focus();
                }
            }, 100);
        }
    }

    function closeCompleteModal() {
        const modal = document.getElementById('completeModal');
        if (modal) {
            modal.classList.add('hidden');
        }
        
        const form = document.getElementById('completeForm');
        if (form) {
            form.reset();
        }
        
        const charCount = document.getElementById('charCount');
        if (charCount) {
            charCount.textContent = '0';
        }
        
        currentRequestId = null;
    }

    function submitComplete(event) {
        event.preventDefault();
        
        if (!currentRequestId) {
            showToast('No request selected', 'error');
            return;
        }
        
        const form = event.target;
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalHTML = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white inline-block mr-2"></div>Processing...';
        
        const formData = new FormData(form);
        
        fetch(`/admin/osas-view/${currentRequestId}/complete`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                closeCompleteModal();
                setTimeout(() => location.reload(), 1500);
            } else {
                showToast(data.message || 'Error occurred', 'error');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalHTML;
            }
        })
        .catch(error => {
            console.error('Error completing request:', error);
            showToast('Failed to complete request', 'error');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalHTML;
        });
    }

    function showToast(message, type = 'info') {
        const toast = document.getElementById('toast');
        if (!toast) {
            console.error('Toast element not found');
            return;
        }
        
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
                year: 'numeric', 
                month: 'short', 
                day: 'numeric' 
            });
        } catch (e) {
            console.error('Error formatting date:', e);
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
            console.error('Error formatting time:', e);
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
            console.error('Error formatting datetime:', e);
            return dateTimeString;
        }
    }

    function setupKeyboardShortcuts() {
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeModal();
                closeCompleteModal();
                closeAcknowledgeModal();
                closeImageModal();
                closeReplyModal();
            }
        });
    }
    function openImageModal(imageUrl) {
        const modal = document.getElementById('imageModal');
        const img = document.getElementById('imageModalImg');
        
        if (modal && img) {
            img.src = imageUrl;
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden'; // Prevent background scrolling
        }
    }

    function closeImageModal() {
        const modal = document.getElementById('imageModal');
        if (modal) {
            modal.classList.add('hidden');
            document.body.style.overflow = ''; // Restore scrolling
        }
    }

    // Close modals when clicking outside
    const detailsModal = document.getElementById('detailsModal');
    if (detailsModal) {
        detailsModal.addEventListener('click', (e) => {
            if (e.target.id === 'detailsModal') {
                closeModal();
            }
        });
    }

    const completeModal = document.getElementById('completeModal');
    if (completeModal) {
        completeModal.addEventListener('click', (e) => {
            if (e.target.id === 'completeModal') {
                closeCompleteModal();
            }
        });
    }

    const acknowledgeModal = document.getElementById('acknowledgeModal');
    if (acknowledgeModal) {
        acknowledgeModal.addEventListener('click', (e) => {
            if (e.target.id === 'acknowledgeModal') {
                closeAcknowledgeModal();
            }
        });
    }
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
        #completeModal > div {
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

        .fas {
            pointer-events: none;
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
    </style>
</body>
</html>
</x-admin-layout>