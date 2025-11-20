@extends('layouts.users')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - User Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .booking-card {
            transition: all 0.2s ease;
        }
        .booking-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }
        .status-dot {
            width: 8px;
            height: 8px;
        }
        .fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .filter-panel {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        .filter-panel.expanded {
            max-height: 500px;
        }
       
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .section-header {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
            font-weight: bold;
            padding: 0.75rem 1rem;
            margin: -2rem -2rem 1.5rem -2rem;
            font-size: 1.1rem;
        }
        .section-tab {
            transition: all 0.2s ease;
        }
        .section-tab.active {
            border-bottom: 3px solid #3b82f6;
            background-color: #eff6ff;
        }
        .section-content {
            display: none;
        }
        .section-content.active {
            display: block;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between py-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">My Bookings</h1>
                    <p class="text-sm text-gray-600">{{ $bookings->count() }} total bookings</p>
                </div>
                <div class="flex items-center space-x-3">
                    <button onclick="toggleFilters()" class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                        </svg>
                        Filters
                    </button>
                    <button onclick="exportBookings()" class="inline-flex items-center px-3 py-2 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Export
                    </button>
                    <a href="{{ route('users.create-booking') }}" class="inline-flex items-center px-3 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        New Booking
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Bar -->
    <div class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex overflow-x-auto py-3 space-x-6">
                {{-- Use stats from controller - no need to recalculate --}}
                
                <div class="flex items-center space-x-2 flex-shrink-0">
                    <div class="status-dot bg-yellow-500 rounded-full"></div>
                    <span class="text-sm text-gray-600">Pending</span>
                    <span class="font-semibold text-yellow-600">{{ $stats['pending'] }}</span>
                </div>
                <div class="flex items-center space-x-2 flex-shrink-0">
                    <div class="status-dot bg-green-500 rounded-full"></div>
                    <span class="text-sm text-gray-600">Approved</span>
                    <span class="font-semibold text-green-600">{{ $stats['approved'] }}</span>
                </div>
                <div class="flex items-center space-x-2 flex-shrink-0">
                    <div class="status-dot bg-red-500 rounded-full"></div>
                    <span class="text-sm text-gray-600">Denied</span>
                    <span class="font-semibold text-red-600">{{ $stats['denied'] }}</span>
                </div>
                <div class="flex items-center space-x-2 flex-shrink-0">
                    <div class="status-dot bg-gray-500 rounded-full"></div>
                    <span class="text-sm text-gray-600">Cancelled</span>
                    <span class="font-semibold text-gray-600">{{ $stats['cancelled'] }}</span>
                </div>
                <div class="flex items-center space-x-2 flex-shrink-0">
                    <div class="status-dot bg-blue-500 rounded-full"></div>
                    <span class="text-sm text-gray-600">Upcoming</span>
                    <span class="font-semibold text-blue-600">{{ $stats['upcoming'] }}</span>
                </div>
                <div class="flex items-center space-x-2 flex-shrink-0">
                    <div class="status-dot bg-purple-500 rounded-full"></div>
                    <span class="text-sm text-gray-600">Completed</span>
                    <span class="font-semibold text-purple-600">{{ $stats['past'] }}</span>
                </div>
                @if($stats['overdue'] > 0)
                <div class="flex items-center space-x-2 flex-shrink-0">
                    <div class="status-dot bg-red-600 rounded-full animate-ping"></div>
                    <span class="text-sm text-red-600 font-semibold">OVERDUE</span>
                    <span class="font-bold text-red-700 text-lg">{{ $stats['overdue'] }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
                <span class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.style.display='none'">
                    <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <title>Close</title>
                        <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
                    </svg>
                </span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
                <span class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.style.display='none'">
                    <svg class="fill-current h-6 w-6 text-red-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <title>Close</title>
                        <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
                    </svg>
                </span>
            </div>
        @endif

        <!-- Filters Panel -->
        <div id="filter-panel" class="filter-panel bg-white rounded-lg shadow-sm border mb-6">
            <div class="p-6">
                <form id="filter-form" onsubmit="return false;">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Month</label>
                            <select name="month_filter" id="month_filter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                                <option value="">All Months</option>
                                <option value="01">January</option>
                                <option value="02">February</option>
                                <option value="03">March</option>
                                <option value="04">April</option>
                                <option value="05">May</option>
                                <option value="06">June</option>
                                <option value="07">July</option>
                                <option value="08">August</option>
                                <option value="09">September</option>
                                <option value="10">October</option>
                                <option value="11">November</option>
                                <option value="12">December</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                            <select name="department" id="department_filter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                                <option value="">All Departments</option>
                                <option value="BLIS">BLIS - Bachelor in Library Information Science</option>
                                <option value="BPED">BPED - Bachelor in Physical Education</option>
                                <option value="BEED">BEED - Bachelor of Elementary Education</option>
                                <option value="BSAIS">BSAIS - Bachelor of Science in Accounting Information System</option>
                                <option value="BSBA FM">BSBA FM - Bachelor of Science in Business Administration major in Financial Management</option>
                                <option value="BSBA HRM">BSBA HRM - Bachelor of Science in Business Administration major in Human Resource Management</option>
                                <option value="BSBA MM">BSBA MM - Bachelor of Science in Business Administration major in Marketing Management</option>
                                <option value="BSCPE">BSCPE - Bachelor of Science in Computer Engineering</option>
                                <option value="BSCRIM">BSCRIM - Bachelor of Science in Criminology</option>
                                <option value="BSENTREP">BSENTREP - Bachelor of Science in Entrepreneurship</option>
                                <option value="BSHM">BSHM - Bachelor of Science in Hospitality Management</option>
                                <option value="BSIT">BSIT - Bachelor of Science in Information Technology</option>
                                <option value="BSOA">BSOA - Bachelor of Science in Office Administration</option>
                                <option value="BSP">BSP - Bachelor of Science in Psychology</option>
                                <option value="BSTM">BSTM - Bachelor of Science in Tourism Management</option>
                                <option value="BSED English">BSED English - Bachelor of Secondary Education major in English</option>
                                <option value="BSED Filipino">BSED Filipino - Bachelor of Secondary Education major in Filipino</option>
                                <option value="BSED Math">BSED Math - Bachelor of Secondary Education major in Mathematics</option>
                                <option value="BSED Science">BSED Science - Bachelor of Secondary Education major in Science</option>
                                <option value="BSED Social Studies">BSED Social Studies - Bachelor of Secondary Education major in Social Studies</option>
                                <option value="BSED Values">BSED Values - Bachelor of Secondary Education major in Values</option>
                                <option value="BTLED">BTLED - Bachelor of Technology and Livelihood Education</option>
                                <option value="CPE">CPE - Certificate of Professional Education</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select name="status" id="status_filter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                                <option value="">All Statuses</option>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="denied">Denied</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                            <input type="text" name="search" id="search_filter" 
                                placeholder="Search by event name, facility, department..." 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                        <div class="flex items-end justify-end space-x-3">
                            <button type="button" onclick="resetFilters()" class="text-sm text-blue-600 hover:text-blue-800">
                                Reset
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Active Filters Display -->
        <div id="active-filters" class="mb-6 hidden">
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex flex-wrap gap-2 items-center">
                    <span class="text-sm font-medium text-blue-700">Active filters:</span>
                    <div id="filter-badges" class="flex flex-wrap gap-2"></div>
                    <button onclick="clearAllFilters()" class="text-sm text-red-600 hover:text-red-800 font-medium ml-2">
                        Clear all
                    </button>
                </div>
            </div>
        </div>

        <!-- Section Navigation -->
        <div class="bg-white rounded-lg shadow-sm border mb-6 overflow-hidden">
            <div class="flex border-b">
                <button onclick="switchSection('ongoing')" id="tab-ongoing" class="section-tab flex-1 px-6 py-4 text-center font-medium text-sm bg-white hover:bg-gray-50 active">
                    <div class="flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Ongoing & Pending</span>
                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full" id="ongoing-count">{{ $stats['pending'] + $stats['upcoming'] }}</span>
                    </div>
                </button>
                <button onclick="switchSection('completed')" id="tab-completed" class="section-tab flex-1 px-6 py-4 text-center font-medium text-sm bg-white hover:bg-gray-50">
                    <div class="flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Completed Events</span>
                        <span class="bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded-full" id="completed-count">{{ $stats['past'] }}</span>
                    </div>
                </button>
                <button onclick="switchSection('cancelled-denied')" id="tab-cancelled-denied" class="section-tab flex-1 px-6 py-4 text-center font-medium text-sm bg-white hover:bg-gray-50">
                    <div class="flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        <span>Cancelled & Denied</span>
                        <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full" id="cancelled-denied-count">{{ $stats['cancelled'] + $stats['denied'] }}</span>
                    </div>
                </button>
            </div>
        </div>

        @php
            // Organize bookings into sections
            $ongoingBookings = $bookings->filter(function($booking) {
                return $booking->status === 'pending' || 
                       ($booking->status === 'approved' && \Carbon\Carbon::parse($booking->event_date)->isFuture());
            });

            $completedBookings = $bookings->filter(function($booking) {
                return $booking->status === 'approved' && \Carbon\Carbon::parse($booking->event_date)->isPast();
            });

            $cancelledDeniedBookings = $bookings->filter(function($booking) {
                return $booking->status === 'cancelled' || $booking->status === 'denied';
            });
        @endphp

        <!-- Ongoing & Pending Section -->
        <div id="section-ongoing" class="section-content active">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-xl font-bold text-gray-900">Ongoing & Pending Bookings</h2>
                <span class="text-sm text-gray-500">{{ $ongoingBookings->count() }} bookings</span>
            </div>
            
            <div class="space-y-4">
                @forelse($ongoingBookings as $booking)
                    @include('partials.booking-card', ['booking' => $booking])
                @empty
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No ongoing bookings</h3>
                        <p class="mt-1 text-sm text-gray-500">All your current bookings have been completed or cancelled.</p>
                        <div class="mt-6">
                            <a href="{{ route('users.create-booking') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Create New Booking
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Completed Events Section -->
        <div id="section-completed" class="section-content">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-xl font-bold text-gray-900">Completed Events</h2>
                <span class="text-sm text-gray-500">{{ $completedBookings->count() }} events</span>
            </div>
            
            <div class="space-y-4">
                @forelse($completedBookings as $booking)
                    @include('partials.booking-card', ['booking' => $booking, 'showPostEventStatus' => true])
                @empty
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No completed events</h3>
                        <p class="mt-1 text-sm text-gray-500">Your approved events will appear here after they've taken place.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Cancelled & Denied Section -->
        <div id="section-cancelled-denied" class="section-content">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-xl font-bold text-gray-900">Cancelled & Denied Bookings</h2>
                <span class="text-sm text-gray-500">{{ $cancelledDeniedBookings->count() }} bookings</span>
            </div>
            
            <div class="space-y-4">
                @forelse($cancelledDeniedBookings as $booking)
                    @include('partials.booking-card', ['booking' => $booking, 'showReason' => true])
                @empty
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No cancelled or denied bookings</h3>
                        <p class="mt-1 text-sm text-gray-500">This section will show bookings that have been cancelled or denied.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Modals (Details, Post-Event Upload, Cancel) -->
    <!-- Booking Details Modal -->
    <div id="details-modal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-2xl max-w-6xl w-full fade-in max-h-[90vh] overflow-y-auto">
                <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 rounded-t-xl">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-semibold text-gray-900">Booking Details</h3>
                        <button onclick="closeDetailsModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <div id="booking-details-content" class="p-6"></div>
            </div>
        </div>
    </div>

    <!-- Post-Event Upload Modal -->
    <div id="post-event-modal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full fade-in">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-semibold text-gray-900">Upload Post-Event Requirements</h3>
                        <button onclick="closePostEventModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <form id="post-event-form" enctype="multipart/form-data">
                        <input type="hidden" id="post-event-booking-id" name="booking_id">
                        
                        <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                            <h4 class="text-sm font-medium text-blue-900 mb-2">Required Documents</h4>
                            <ul class="text-sm text-blue-800 space-y-1">
                                <li>• Post-Evaluation Result</li>
                                <li>• Accomplishment / Narrative Report</li>
                            </ul>
                        </div>

                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Post-Evaluation Result *</label>
                                <input type="file" id="post_evaluation" name="post_evaluation" accept=".pdf,.docx,.doc" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Accomplishment Report *</label>
                                <input type="file" id="accomplishment_report" name="accomplishment_report" accept=".pdf,.docx,.doc" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            </div>
                        </div>

                        <div class="flex justify-end space-x-3 mt-6">
                            <button type="button" onclick="closePostEventModal()" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancel</button>
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Upload</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Cancel Booking Modal -->
    <div id="cancel-modal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-2xl max-w-md w-full fade-in">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Cancel Booking</h3>
                        <button onclick="closeCancelModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <p class="text-gray-600 mb-4">Are you sure you want to cancel this booking? This action cannot be undone.</p>
                    <div class="flex justify-end space-x-3">
                        <button onclick="closeCancelModal()" class="px-4 py-2 text-gray-600 hover:text-gray-800">Keep Booking</button>
                        <button onclick="confirmCancel()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Yes, Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    let currentBookingToCancel = null;
    let filtersExpanded = false;
    let currentSection = 'ongoing';

    // Real-time filtering variables
    let activeFilters = {
    search: '',
    month: '',
    department: '',
    status: ''
};

    document.addEventListener('DOMContentLoaded', function() {
        setupEventListeners();
        setupRealtimeFilters();
        updateInitialCounts();
        // Check if we have a booking_id parameter (from notification)
        const urlParams = new URLSearchParams(window.location.search);
        const bookingId = urlParams.get('booking_id');
        
        if (bookingId) {
            // Wait a bit for the page to fully load, then show the booking
            setTimeout(() => {
                showBookingDetails(bookingId);
                
                // Optional: Scroll to the booking card if it exists
                const bookingCard = document.querySelector(`.booking-card[data-booking-id="${bookingId}"]`);
                if (bookingCard) {
                    bookingCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    // Highlight the card briefly
                    bookingCard.classList.add('ring-2', 'ring-blue-500');
                    setTimeout(() => {
                        bookingCard.classList.remove('ring-2', 'ring-blue-500');
                    }, 3000);
                }
                
                // Clean up URL
                window.history.replaceState({}, document.title, window.location.pathname);
            }, 500);
        }
    });
    


    function setupEventListeners() {
        // Close modals on outside click
        const modals = ['details-modal', 'post-event-modal', 'cancel-modal'];
        modals.forEach(modalId => {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.addEventListener('click', function(e) {
                    if (e.target === this) {
                        this.classList.add('hidden');
                    }
                });
            }
        });

        // Post-event form submission
        const postEventForm = document.getElementById('post-event-form');
        if (postEventForm) {
            postEventForm.addEventListener('submit', handlePostEventSubmit);
        }
    }

   function setupRealtimeFilters() {
    // Search with debounce
    let searchTimeout;
    const searchInput = document.getElementById('search_filter');
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                activeFilters.search = e.target.value.toLowerCase();
                applyFilters();
            }, 300);
        });
    }

    // Filter dropdowns
    const monthFilter = document.getElementById('month_filter');
    const departmentFilter = document.getElementById('department_filter');
    const statusFilter = document.getElementById('status_filter');

    if (monthFilter) {
        monthFilter.addEventListener('change', function(e) {
            activeFilters.month = e.target.value;
            applyFilters();
        });
    }

    if (departmentFilter) {
        departmentFilter.addEventListener('change', function(e) {
            activeFilters.department = e.target.value.toLowerCase();
            applyFilters();
        });
    }

    if (statusFilter) {
        statusFilter.addEventListener('change', function(e) {
            activeFilters.status = e.target.value.toLowerCase();
            applyFilters();
        });
    }
}
    function applyFilters() {
    const sections = ['ongoing', 'completed', 'cancelled-denied'];
    
    sections.forEach(sectionId => {
        filterSection(sectionId);
    });
    
    updateActiveFiltersDisplay();
    updateTabCounts();
}
function updateActiveFiltersDisplay() {
    const activeFiltersDiv = document.getElementById('active-filters');
    const badgesContainer = document.getElementById('filter-badges');
    
    if (!activeFiltersDiv || !badgesContainer) return;
    
    // Clear existing badges
    badgesContainer.innerHTML = '';
    
    let hasActiveFilters = false;
    
    // Add filter badges
    Object.entries(activeFilters).forEach(([key, value]) => {
        if (value && value.trim() !== '') {
            hasActiveFilters = true;
            const badge = createFilterBadge(key, value);
            badgesContainer.appendChild(badge);
        }
    });
    
    // Show/hide active filters section
    if (hasActiveFilters) {
        activeFiltersDiv.classList.remove('hidden');
    } else {
        activeFiltersDiv.classList.add('hidden');
    }
}

function createFilterBadge(key, value) {
    const badge = document.createElement('span');
    badge.className = 'inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800';
    
    const labelMap = {
        search: 'Search',
        month: 'Month',
        department: 'Department',
        status: 'Status'
    };
    
    let displayValue = value;
    if (key === 'month') {
        const monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'];
        displayValue = monthNames[parseInt(value) - 1];
    }
    
    badge.innerHTML = `
        ${labelMap[key] || key}: ${displayValue}
        <button onclick="removeFilter('${key}')" class="ml-2 text-blue-600 hover:text-blue-800">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    `;
    
    return badge;
}

function removeFilter(filterKey) {
    activeFilters[filterKey] = '';
    
    // Clear form element
    const elementMap = {
        search: 'search_filter',
        month: 'month_filter',
        department: 'department_filter',
        status: 'status_filter'
    };
    
    const element = document.getElementById(elementMap[filterKey]);
    if (element) {
        element.value = '';
    }
    
    applyFilters();
}

function clearAllFilters() {
    // Reset filter state
    activeFilters = {
        search: '',
        month: '',
        department: '',
        status: ''
    };
    
    // Clear form elements
    document.getElementById('search_filter').value = '';
    document.getElementById('month_filter').value = '';
    document.getElementById('department_filter').value = '';
    document.getElementById('status_filter').value = '';
    
    applyFilters();
}
    function filterSection(sectionId) {
        const sectionElement = document.getElementById(`section-${sectionId}`);
        if (!sectionElement) return;

        const bookingsContainer = sectionElement.querySelector('.space-y-4');
        if (!bookingsContainer) return;

        const cards = bookingsContainer.querySelectorAll('.booking-card');
        let visibleCount = 0;
        
        cards.forEach(card => {
            if (shouldShowBookingCard(card, sectionId)) {
                card.classList.remove('hidden');
                card.style.display = '';
                visibleCount++;
            } else {
                card.classList.add('hidden');
                card.style.display = 'none';
            }
        });
        
        // Update visible count in section
        const visibleCountElement = sectionElement.querySelector('.text-gray-500 span');
        if (visibleCountElement) {
            visibleCountElement.textContent = visibleCount;
        }
        
        // Handle no results state
        let noResultsElement = sectionElement.querySelector('.no-results-filter');
        if (visibleCount === 0) {
            if (!noResultsElement) {
                noResultsElement = createNoResultsElement(sectionId);
                bookingsContainer.appendChild(noResultsElement);
            }
            noResultsElement.style.display = 'block';
            
            // Hide the original empty state if it exists
            const originalEmpty = sectionElement.querySelector('.text-center.py-12');
            if (originalEmpty && !originalEmpty.classList.contains('no-results-filter')) {
                originalEmpty.style.display = 'none';
            }
        } else {
            if (noResultsElement) {
                noResultsElement.style.display = 'none';
            }
            // Show original empty state if no cards exist at all
            const originalEmpty = sectionElement.querySelector('.text-center.py-12');
            if (originalEmpty && !originalEmpty.classList.contains('no-results-filter') && cards.length === 0) {
                originalEmpty.style.display = 'block';
            }
        }
    }

        function shouldShowBookingCard(card, sectionId) {
        const cardData = {
            eventName: card.dataset.eventName || '',
            department: card.dataset.department || '',
            facility: card.dataset.facility || '',
            status: card.dataset.status || '',
            eventDate: card.dataset.eventDate || '',
            createdDate: card.dataset.createdDate || ''
        };

        // Search filter
        if (activeFilters.search && activeFilters.search.trim() !== '') {
            const searchContent = [
                cardData.eventName,
                cardData.department,
                cardData.facility
            ].join(' ').toLowerCase();
            
            if (!searchContent.includes(activeFilters.search)) {
                return false;
            }
        }

        // Status filter
        if (activeFilters.status && cardData.status !== activeFilters.status) {
            return false;
        }

        // Department filter
        if (activeFilters.department && !cardData.department.includes(activeFilters.department)) {
            return false;
        }

        // Month filter
        if (activeFilters.month) {
            const eventDate = new Date(cardData.eventDate);
            const filterMonth = parseInt(activeFilters.month);
            
            if (eventDate.getMonth() + 1 !== filterMonth) {
                return false;
            }
        }

        return true;
    }

    function extractCardData(card) {
        const eventNameElement = card.querySelector('h3');
        const departmentElement = card.querySelector('.text-gray-600');
        const statusElement = card.querySelector('.rounded-full');
        const dateElements = card.querySelectorAll('.text-gray-900');
        
        // Find the date element (usually the first one with a date format)
        let eventDate = '';
        dateElements.forEach(el => {
            const text = el.textContent.trim();
            if (text.match(/\w+ \d+, \d+/)) { // Match "Jan 15, 2024" format
                eventDate = text;
            }
        });
        
        return {
            eventName: eventNameElement ? eventNameElement.textContent.trim() : '',
            department: departmentElement ? departmentElement.textContent.split('•')[0].trim() : '',
            status: statusElement ? statusElement.textContent.toLowerCase().trim() : '',
            eventDate: eventDate,
            facility: extractFacilityName(card),
            requestedBy: extractRequestedBy(card),
            position: departmentElement ? (departmentElement.textContent.split('•')[1]?.trim() || '') : ''
        };
    }

    function extractFacilityName(card) {
        // Look for facility name in the card content
        const facilityElement = card.querySelector('svg[viewBox="0 0 24 24"] + span');
        if (facilityElement && facilityElement.textContent.includes('Room')) {
            return facilityElement.textContent.trim();
        }
        
        // Fallback: search in all text content
        const textContent = card.textContent;
        const facilityMatch = textContent.match(/(?:Main Auditorium|Conference Room [A-Z]|Gymnasium|Lecture Hall|Room \d+)/i);
        return facilityMatch ? facilityMatch[0] : '';
    }

    function extractRequestedBy(card) {
        // Look for person name - this might be in different places depending on your card structure
        // You may need to adjust this based on where the requester name appears in your cards
        const nameElements = card.querySelectorAll('.text-gray-900');
        for (let element of nameElements) {
            const text = element.textContent.trim();
            // Skip dates, numbers, and common facility words
            if (!text.match(/\d/) && !text.includes('attendees') && !text.includes('AM') && !text.includes('PM')) {
                if (text.length > 5 && text.length < 50) { // Reasonable name length
                    return text;
                }
            }
        }
        return '';
    }

    function matchesDateRange(eventDateText, range) {
        if (!eventDateText) return true;
        
        try {
            const eventDate = new Date(eventDateText);
            const now = new Date();
            const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
            
            switch (range) {
                case 'this_week':
                    const startOfWeek = new Date(today);
                    startOfWeek.setDate(today.getDate() - today.getDay());
                    const endOfWeek = new Date(startOfWeek);
                    endOfWeek.setDate(startOfWeek.getDate() + 6);
                    return eventDate >= startOfWeek && eventDate <= endOfWeek;
                
                case 'this_month':
                    return eventDate.getMonth() === now.getMonth() && 
                           eventDate.getFullYear() === now.getFullYear();
                
                case 'last_month':
                    const lastMonth = new Date(now.getFullYear(), now.getMonth() - 1, 1);
                    return eventDate.getMonth() === lastMonth.getMonth() && 
                           eventDate.getFullYear() === lastMonth.getFullYear();
                
                default:
                    return true;
            }
        } catch (e) {
            return true;
        }
    }

    function updateFilterBadges() {
        // Create active filters display if it doesn't exist
        let activeFiltersDiv = document.getElementById('active-filters-realtime');
        if (!activeFiltersDiv) {
            activeFiltersDiv = document.createElement('div');
            activeFiltersDiv.id = 'active-filters-realtime';
            activeFiltersDiv.className = 'mb-4 hidden';
            activeFiltersDiv.innerHTML = `
                <div class="flex flex-wrap gap-2 items-center">
                    <span class="text-sm font-medium text-gray-700">Active filters:</span>
                    <div id="filter-badges-realtime" class="flex flex-wrap gap-2"></div>
                    <button onclick="clearAllRealtimeFilters()" class="text-sm text-red-600 hover:text-red-800 font-medium">
                        Clear all
                    </button>
                </div>
            `;
            
            // Insert after filter panel
            const filterPanel = document.getElementById('filter-panel');
            if (filterPanel && filterPanel.nextSibling) {
                filterPanel.parentNode.insertBefore(activeFiltersDiv, filterPanel.nextSibling);
            }
        }
        
        const badgesContainer = document.getElementById('filter-badges-realtime');
        const filterBadge = document.getElementById('active-filters-badge');
        
        badgesContainer.innerHTML = '';
        let activeCount = 0;
        
        // Add badges for active filters
        Object.entries(activeFilters).forEach(([key, value]) => {
            if (value && value.trim() !== '') {
                activeCount++;
                const badge = createFilterBadge(key, value);
                badgesContainer.appendChild(badge);
            }
        });
        
        // Show/hide active filters section
        if (activeCount > 0) {
            activeFiltersDiv.classList.remove('hidden');
        } else {
            activeFiltersDiv.classList.add('hidden');
        }
        
        // Update filter badge count in header
        if (filterBadge) {
            if (activeCount > 0) {
                filterBadge.textContent = activeCount;
                filterBadge.classList.remove('hidden');
            } else {
                filterBadge.classList.add('hidden');
            }
        }
    }

    function createFilterBadge(key, value) {
        const badge = document.createElement('span');
        badge.className = 'inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800';
        
        const labelMap = {
            search: 'Search',
            dateRange: 'Date',
            department: 'Department',
            status: 'Status'
        };
        
        badge.innerHTML = `
            ${labelMap[key] || key}: ${value}
            <button onclick="removeRealtimeFilter('${key}')" class="ml-2 text-blue-600 hover:text-blue-800">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        `;
        
        return badge;
    }

    function removeRealtimeFilter(filterKey) {
        activeFilters[filterKey] = '';
        
        // Clear corresponding form elements
        const elementMap = {
            search: 'input[name="search"]',
            dateRange: 'select[name="date_range"]',
            department: 'select[name="department"]',
            status: 'select[name="status"]'
        };
        
        const element = document.querySelector(`#filter-form ${elementMap[filterKey]}`);
        if (element) {
            element.value = '';
        }
        
        applyFilters();
    }

    function updateTabCounts() {
        const sections = [
            { id: 'ongoing', countElementId: 'ongoing-count' },
            { id: 'completed', countElementId: 'completed-count' },
            { id: 'cancelled-denied', countElementId: 'cancelled-denied-count' }
        ];
        
        sections.forEach(section => {
            const sectionElement = document.getElementById(`section-${section.id}`);
            if (!sectionElement) return;
            
            const visibleCards = sectionElement.querySelectorAll('.booking-card:not(.hidden)');
            const countElement = document.getElementById(section.countElementId);
            
            if (countElement) {
                countElement.textContent = visibleCards.length;
            }
        });
    }

    function updateInitialCounts() {
        updateTabCounts();
    }

    function clearAllRealtimeFilters() {
    activeFilters = {
        search: '',
        month: '',
        department: '',
        status: ''
    };
    
    // Clear form elements
    const searchInput = document.querySelector('#filter-form input[name="search"]');
    const monthSelect = document.querySelector('#filter-form select[name="month_filter"]');
    const departmentSelect = document.querySelector('#filter-form select[name="department"]');
    const statusSelect = document.querySelector('#filter-form select[name="status"]');
    
    if (searchInput) searchInput.value = '';
    if (monthSelect) monthSelect.value = '';
    if (departmentSelect) departmentSelect.value = '';
    if (statusSelect) statusSelect.value = '';
    
    applyFilters();
}

    function createNoResultsElement(sectionId) {
        const noResults = document.createElement('div');
        noResults.className = 'no-results-filter text-center py-12';
        noResults.style.display = 'none';
        
        const messages = {
            ongoing: {
                icon: 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                title: 'No ongoing bookings match your filters',
                subtitle: 'Try adjusting your search criteria or clear the filters.'
            },
            completed: {
                icon: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                title: 'No completed events match your filters',
                subtitle: 'Try adjusting your search criteria or clear the filters.'
            },
            'cancelled-denied': {
                icon: 'M6 18L18 6M6 6l12 12',
                title: 'No cancelled or denied bookings match your filters',
                subtitle: 'Try adjusting your search criteria or clear the filters.'
            }
        };
        
        const message = messages[sectionId] || messages.ongoing;
        
        noResults.innerHTML = `
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${message.icon}"></path>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">${message.title}</h3>
            <p class="mt-1 text-sm text-gray-500">${message.subtitle}</p>
        `;
        
        return noResults;
    }

    function switchSection(section) {
        // Remove active class from all tabs and sections
        document.querySelectorAll('.section-tab').forEach(tab => {
            tab.classList.remove('active');
        });
        document.querySelectorAll('.section-content').forEach(content => {
            content.classList.remove('active');
        });

        // Add active class to selected tab and section
        document.getElementById('tab-' + section).classList.add('active');
        document.getElementById('section-' + section).classList.add('active');
        
        currentSection = section;
        
        // Reapply filters when switching sections
        applyFilters();
    }

    function toggleFilters() {
        const panel = document.getElementById('filter-panel');
        filtersExpanded = !filtersExpanded;
        
        if (filtersExpanded) {
            panel.classList.add('expanded');
        } else {
            panel.classList.remove('expanded');
        }
    }

    function showBookingDetails(bookingId) {
        const loadingHTML = `
            <div class="flex items-center justify-center py-12">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                <span class="ml-3 text-gray-600">Loading booking details...</span>
            </div>
        `;
        
        document.getElementById('booking-details-content').innerHTML = loadingHTML;
        document.getElementById('details-modal').classList.remove('hidden');

        fetch(`/users/bookings/${bookingId}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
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
                renderBookingDetails(data.booking);
            } else {
                throw new Error(data.message || 'Failed to load booking details');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('booking-details-content').innerHTML = `
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Error Loading Details</h3>
                    <p class="mt-1 text-sm text-gray-500">${error.message}</p>
                    <button onclick="closeDetailsModal()" class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Close
                    </button>
                </div>
            `;
            showNotification('Error loading booking details: ' + error.message, 'error');
        });
    }

    function renderBookingDetails(booking) {
        const statusColors = {
            pending: 'bg-yellow-100 text-yellow-800',
            approved: 'bg-green-100 text-green-800',
            denied: 'bg-red-100 text-red-800',
            cancelled: 'bg-gray-100 text-gray-800'
        };

        // Safely parse committees
        let committees = {};
        if (booking.committees) {
            if (typeof booking.committees === 'string') {
                try {
                    committees = JSON.parse(booking.committees);
                } catch (e) {
                    committees = {};
                }
            } else {
                committees = booking.committees;
            }
        }

        // Safely parse equipment
        let equipment = [];
        if (booking.equipment) {
            if (typeof booking.equipment === 'string') {
                try {
                    equipment = JSON.parse(booking.equipment);
                } catch (e) {
                    equipment = booking.equipment ? [booking.equipment] : [];
                }
            } else if (Array.isArray(booking.equipment)) {
                equipment = booking.equipment;
            }
        }

        // Helper function to safely get nested properties
        const get = (obj, path, defaultValue = 'N/A') => {
            const keys = path.split('.');
            let result = obj;
            for (let key of keys) {
                result = result && result[key];
                if (result === undefined || result === null) return defaultValue;
            }
            return result;
        };

        // All committee fields with proper labels
        const committeeFields = {
            invitation: 'Invitation Committee',
            program: 'Program Committee',
            sound_system: 'Sound System Committee',
            stage_decoration: 'Stage Decoration Committee',
            demolition_cleanup: 'Demolition/Clean-up Committee',
            food_refreshments: 'Food/Refreshments Committee',
            safety_security: 'Safety & Security Committee',
            documentation: 'Documentation Committee',
            registration: 'Registration Committee',
            evaluation: 'Evaluation Committee'
        };

        // Function to generate file download section
        const generateFileSection = (files, sectionTitle, isPostEvent = false) => {
            const fileEntries = Object.entries(files).filter(([key, file]) => file.exists);
            
            if (fileEntries.length === 0) {
                return `
                    <div class="mt-6">
                        <h3 class="text-sm font-medium text-gray-700 mb-3">${sectionTitle}</h3>
                        <p class="text-sm text-gray-500">No files uploaded</p>
                    </div>
                `;
            }

            return `
                <div class="mt-6">
                    <h3 class="text-sm font-medium text-gray-700 mb-3">${sectionTitle}</h3>
                    <div class="space-y-2">
                        ${fileEntries.map(([key, file]) => `
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border">
                                <div class="flex items-center space-x-3">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">${file.label}</div>
                                        <div class="text-xs text-gray-500">${file.name || 'Uploaded file'}</div>
                                        ${file.required ? '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800 mt-1">Required</span>' : ''}
                                    </div>
                                </div>
                                <button onclick="downloadFile(${booking.id}, '${key}', ${isPostEvent})" 
                                        class="inline-flex items-center px-3 py-1.5 border border-gray-300 rounded-md text-xs font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    Download
                                </button>
                            </div>
                        `).join('')}
                    </div>
                </div>
            `;
        };

        // Define file information
        const preEventFiles = {
            letter_of_request: {
                label: 'Letter of Request',
                required: true,
                name: booking.letter_of_request_name,
                exists: booking.letter_of_request_path
            },
            student_board_resolution: {
                label: 'Student Board Resolution',
                required: false,
                name: booking.student_board_resolution_name,
                exists: booking.student_board_resolution_path
            },
            event_program: {
                label: 'Event Program/Invitation',
                required: false,
                name: booking.event_program_name,
                exists: booking.event_program_path
            },
            permits_list: {
                label: 'List of Permits',
                required: false,
                name: booking.permits_list_name,
                exists: booking.permits_list_path
            },
            certificate_copy: {
                label: 'Copy of Certificate',
                required: false,
                name: booking.certificate_copy_name,
                exists: booking.certificate_copy_path
            }
        };

        const postEventFiles = {
            post_evaluation: {
                label: 'Post-Evaluation Result',
                required: true,
                name: booking.post_evaluation_name,
                exists: booking.post_evaluation_path
            },
            accomplishment_report: {
                label: 'Accomplishment Report',
                required: true,
                name: booking.accomplishment_report_name,
                exists: booking.accomplishment_report_path
            }
        };

        const detailsHTML = `
            <div class="space-y-8">
                <!-- Header Section -->
                <div class="flex items-start justify-between pb-6 border-b border-gray-200">
                    <div class="flex-1">
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">${booking.event_name || 'Untitled Event'}</h2>
                        <div class="flex flex-wrap gap-3 mb-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium ${statusColors[booking.status] || 'bg-gray-100 text-gray-800'}">
                                ${booking.status ? booking.status.charAt(0).toUpperCase() + booking.status.slice(1) : 'Unknown'}
                            </span>
                        </div>
                    </div>
                    <div class="text-right text-sm text-gray-500">
                        <div>Request ID: #${booking.id || 'Unknown'}</div>
                        <div>Submitted: ${formatDate(booking.created_at)}</div>
                    </div>
                </div>

                <!-- Step 1: Request Details -->
                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                    <div class="section-header bg-gradient-to-r from-blue-800 to-blue-600 text-white font-bold py-3 px-6 text-lg">
                        STEP 1: REQUEST DETAILS
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Date of Submission</label>
                                    <div class="text-base font-semibold text-gray-900">${formatDate(booking.created_at)}</div>
                                </div>
                            </div>
                        </div>

                        ${generateFileSection(preEventFiles, 'Pre-Event Documents', false)}
                    </div>
                </div>

                <!-- Step 2: Event Information -->
                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                    <div class="section-header bg-gradient-to-r from-green-800 to-green-600 text-white font-bold py-3 px-6 text-lg">
                        STEP 2: EVENT INFORMATION
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Basic Event Details -->
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Event Name</label>
                                    <div class="text-base font-semibold text-gray-900">${booking.event_name || 'N/A'}</div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Expected Attendees</label>
                                    <div class="text-base font-semibold text-gray-900">${booking.expected_attendees || 'N/A'}</div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Modality</label>
                                    <div class="text-base font-semibold text-gray-900">${booking.modality || 'N/A'}</div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Overall In-Charge</label>
                                    <div class="text-base font-semibold text-gray-900">${booking.overall_in_charge || 'N/A'}</div>
                                </div>
                            </div>
                            
                            <!-- Event Schedule -->
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Event Date</label>
                                    <div class="text-base font-semibold text-gray-900">${formatDate(booking.event_date)}</div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Event Time</label>
                                    <div class="text-base font-semibold text-gray-900">${formatTime(booking.start_time)} - ${formatTime(booking.end_time)}</div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Duration</label>
                                    <div class="text-base font-semibold text-gray-900">${booking.duration_hours ? parseFloat(booking.duration_hours).toFixed(1) + ' hours' : 'N/A'}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Event Description -->
                        <div class="mt-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Purpose / Description</label>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <p class="text-gray-800">${booking.description || 'No description provided'}</p>
                            </div>
                        </div>

                        <!-- Committee Assignments -->
                        <div class="mt-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Event Committee Assignments</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                ${Object.entries(committeeFields).map(([key, label]) => {
                                    const assignee = committees[key];
                                    return `
                                        <div class="flex justify-between items-center py-3 px-4 ${assignee ? 'bg-green-50 border border-green-200' : 'bg-gray-50 border border-gray-200'} rounded-lg">
                                            <span class="text-sm font-medium text-gray-700">${label}:</span>
                                            <span class="text-sm ${assignee ? 'text-green-900 font-medium' : 'text-gray-500'}">${assignee || 'Not Assigned'}</span>
                                        </div>
                                    `;
                                }).join('')}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Facility & Requirements -->
                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                    <div class="section-header bg-gradient-to-r from-purple-800 to-purple-600 text-white font-bold py-3 px-6 text-lg">
                        STEP 3: FACILITY & REQUIREMENTS
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Facility Information -->
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Selected Facility</label>
                                    <div class="text-base font-semibold text-gray-900">${get(booking, 'facility.name')}</div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Facility Type</label>
                                    <div class="text-base text-gray-900">${get(booking, 'facility.type', 'N/A')}</div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Facility Capacity</label>
                                    <div class="text-base text-gray-900">${get(booking, 'facility.capacity')} ${get(booking, 'facility.capacity') !== 'N/A' ? 'persons' : ''}</div>
                                </div>
                                ${booking.classroom_number || booking.custom_classroom_number ? `
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Classroom Number</label>
                                        <div class="text-base font-semibold text-gray-900">${booking.classroom_number || booking.custom_classroom_number}</div>
                                    </div>
                                ` : ''}
                            </div>

                            <!-- Additional Information -->
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Venue</label>
                                    <div class="text-base text-gray-900">${booking.venue || get(booking, 'facility.name')}</div>
                                </div>
                                ${booking.additional_notes ? `
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Additional Notes</label>
                                        <div class="bg-gray-50 rounded p-3 text-sm text-gray-800">${booking.additional_notes}</div>
                                    </div>
                                ` : ''}
                            </div>
                        </div>

                        <!-- Equipment Requested -->
                        ${equipment.length > 0 ? `
                            <div class="mt-6">
                                <h3 class="text-sm font-medium text-gray-700 mb-3">Equipment Requested</h3>
                                <div class="flex flex-wrap gap-2">
                                    ${equipment.map(item => 
                                        `<span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800">${item}</span>`
                                    ).join('')}
                                </div>
                            </div>
                        ` : '<div class="mt-6"><h3 class="text-sm font-medium text-gray-700 mb-3">Equipment Requested</h3><p class="text-sm text-gray-500">No equipment requested</p></div>'}
                    </div>
                </div>

                <!-- Step 4: Status & Updates -->
                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                    <div class="section-header bg-gradient-to-r from-red-800 to-red-600 text-white font-bold py-3 px-6 text-lg">
                        STEP 4: STATUS & UPDATES
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Status Information -->
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Current Status</label>
                                    <div class="flex items-center space-x-2">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium ${statusColors[booking.status] || 'bg-gray-100 text-gray-800'}">
                                            ${booking.status ? booking.status.charAt(0).toUpperCase() + booking.status.slice(1) : 'Unknown'}
                                        </span>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Last Updated</label>
                                    <div class="text-base text-gray-900">${formatDate(booking.updated_at)}</div>
                                </div>
                                ${booking.approved_at ? `
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Approved Date</label>
                                        <div class="text-base text-green-600 font-medium">${formatDate(booking.approved_at)}</div>
                                    </div>
                                ` : ''}
                                ${booking.denied_at ? `
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Denied Date</label>
                                        <div class="text-base text-red-600 font-medium">${formatDate(booking.denied_at)}</div>
                                    </div>
                                ` : ''}
                            </div>

                            <!-- Admin Information -->
                            <div class="space-y-4">
                                ${booking.admin_notes ? `
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Admin Notes</label>
                                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                                            <p class="text-sm text-blue-800">${booking.admin_notes}</p>
                                        </div>
                                    </div>
                                ` : ''}
                                
                                ${booking.denial_reason ? `
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Denial Reason</label>
                                        <div class="bg-red-50 border border-red-200 rounded-lg p-3">
                                            <p class="text-sm text-red-800">${booking.denial_reason}</p>
                                        </div>
                                    </div>
                                ` : ''}
                                
                                ${booking.cancellation_reason ? `
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Cancellation Reason</label>
                                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-3">
                                            <p class="text-sm text-gray-700">${booking.cancellation_reason}</p>
                                        </div>
                                    </div>
                                ` : ''}
                            </div>
                        </div>

                        <!-- Post-Event Requirements Status -->
                        ${booking.status === 'approved' && formatDate(booking.event_date) !== 'N/A' && new Date(booking.event_date) < new Date() ? `
                            <div class="mt-6">
                                <h3 class="text-sm font-medium text-gray-700 mb-3">Post-Event Requirements Status</h3>
                                <div class="space-y-2">
                                    <div class="p-3 ${booking.post_evaluation_path ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200'} border rounded">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center">
                                                <svg class="w-5 h-5 ${booking.post_evaluation_path ? 'text-green-600' : 'text-red-600'} mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${booking.post_evaluation_path ? 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z' : 'M6 18L18 6M6 6l12 12'}"></path>
                                                </svg>
                                                <div>
                                                    <div class="text-sm font-medium ${booking.post_evaluation_path ? 'text-green-800' : 'text-red-800'}">Post-Evaluation Result</div>
                                                    <span class="text-xs ${booking.post_evaluation_path ? 'text-green-600' : 'text-red-600'} font-medium">${booking.post_evaluation_path ? 'Submitted' : 'Required'}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="p-3 ${booking.accomplishment_report_path ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200'} border rounded">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center">
                                                <svg class="w-5 h-5 ${booking.accomplishment_report_path ? 'text-green-600' : 'text-red-600'} mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${booking.accomplishment_report_path ? 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z' : 'M6 18L18 6M6 6l12 12'}"></path>
                                                </svg>
                                                <div>
                                                    <div class="text-sm font-medium ${booking.accomplishment_report_path ? 'text-green-800' : 'text-red-800'}">Accomplishment Report</div>
                                                    <span class="text-xs ${booking.accomplishment_report_path ? 'text-green-600' : 'text-red-600'} font-medium">${booking.accomplishment_report_path ? 'Submitted' : 'Required'}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                ${(booking.post_evaluation_path || booking.accomplishment_report_path) ? 
                                    generateFileSection(postEventFiles, 'Post-Event Documents', true) : ''
                                }
                                
                                ${(!booking.post_evaluation_path || !booking.accomplishment_report_path) ? `
                                    <div class="mt-4">
                                        <button onclick="closeDetailsModal(); showPostEventUpload(${booking.id})" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                            Upload Missing Documents
                                        </button>
                                    </div>
                                ` : ''}
                            </div>
                        ` : ''}
                    </div>
                </div>
            </div>
        `;

        document.getElementById('booking-details-content').innerHTML = detailsHTML;
    }

    // Add the download function
    function downloadFile(bookingId, fileType, isPostEvent = false) {
        const baseUrl = '/users/bookings/' + bookingId + '/';
        const downloadUrl = isPostEvent 
            ? baseUrl + 'post-event-download/' + fileType
            : baseUrl + 'download/' + fileType;
        
        // Create a temporary link and click it to trigger download
        const link = document.createElement('a');
        link.href = downloadUrl;
        link.style.display = 'none';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    function closeDetailsModal() {
        document.getElementById('details-modal').classList.add('hidden');
    }

    function showPostEventUpload(bookingId) {
        document.getElementById('post-event-booking-id').value = bookingId;
        document.getElementById('post-event-modal').classList.remove('hidden');
    }

    function closePostEventModal() {
        document.getElementById('post-event-modal').classList.add('hidden');
        document.getElementById('post-event-form').reset();
    }

    function handlePostEventSubmit(e) {
        e.preventDefault();
        
        const formData = new FormData(e.target);
        const bookingId = document.getElementById('post-event-booking-id').value;
        
        const postEvalFile = document.getElementById('post_evaluation').files[0];
        const reportFile = document.getElementById('accomplishment_report').files[0];
        
        if (!postEvalFile || !reportFile) {
            showNotification('Please upload both required documents', 'error');
            return;
        }
        
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
        
        const submitBtn = e.target.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Uploading...';
        submitBtn.disabled = true;
        
        fetch(`/users/bookings/${bookingId}/post-event-upload`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Post-event documents uploaded successfully!', 'success');
                closePostEventModal();
                setTimeout(() => window.location.reload(), 1000);
            } else {
                showNotification(data.message || 'Error uploading documents', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error uploading documents', 'error');
        })
        .finally(() => {
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        });
    }

    function showCancelModal(bookingId) {
        currentBookingToCancel = bookingId;
        document.getElementById('cancel-modal').classList.remove('hidden');
    }

    function closeCancelModal() {
        document.getElementById('cancel-modal').classList.add('hidden');
        currentBookingToCancel = null;
    }

    function confirmCancel() {
        if (currentBookingToCancel) {
            const submitBtn = document.querySelector('#cancel-modal button[onclick="confirmCancel()"]');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Cancelling...';
            submitBtn.disabled = true;

            const formData = new FormData();
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
            formData.append('_method', 'POST');
            formData.append('reason', 'Cancelled by user');

            fetch(`/users/bookings/${currentBookingToCancel}/cancel`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Booking cancelled successfully', 'success');
                    closeCancelModal();
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    throw new Error(data.message || 'Error cancelling booking');
                }
            })
            .catch(error => {
                console.error('Cancel error:', error);
                showNotification(error.message || 'Error cancelling booking', 'error');
            })
            .finally(() => {
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            });
        }
    }

    function addToCalendar(booking) {
        const startDate = new Date(booking.event_date + 'T' + booking.start_time);
        const endDate = new Date(booking.event_date + 'T' + booking.end_time);
        
        const googleUrl = `https://calendar.google.com/calendar/render?action=TEMPLATE` +
            `&text=${encodeURIComponent(booking.event_name)}` +
            `&dates=${startDate.toISOString().replace(/[-:]/g, '').split('.')[0]}Z/${endDate.toISOString().replace(/[-:]/g, '').split('.')[0]}Z` +
            `&details=${encodeURIComponent(booking.description || '')}` +
            `&location=${encodeURIComponent(booking.facility ? booking.facility.name : '')}`;
        
        window.open(googleUrl, '_blank');
    }

    function resetFilters() {
        clearAllFilters();
    }

    function exportBookings() {
        const currentParams = new URLSearchParams(window.location.search);
        currentParams.set('export', 'true');
        window.open(`${window.location.pathname}?${currentParams.toString()}`, '_blank');
    }

    function formatDate(dateString) {
        if (!dateString) return 'N/A';
        const options = { year: 'numeric', month: 'short', day: 'numeric' };
        return new Date(dateString).toLocaleDateString('en-US', options);
    }

    function formatTime(timeString) {
        if (!timeString) return 'N/A';
        return new Date(`2000-01-01 ${timeString}`).toLocaleTimeString('en-US', {
            hour: 'numeric',
            minute: '2-digit',
            hour12: true
        });
    }
    function downloadAllFiles(bookingId) {
        // Show loading state
        showNotification('Preparing download...', 'info');
        
        // Create a temporary link and click it to trigger download
        const link = document.createElement('a');
        link.href = `/users/bookings/${bookingId}/download-all`;
        link.style.display = 'none';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        // Show success message after a delay
        setTimeout(() => {
            showNotification('Files downloaded successfully!', 'success');
        }, 1000);
    }

    function showNotification(message, type = 'success') {
        const colors = {
            success: 'bg-green-100 text-green-800 border-green-200',
            error: 'bg-red-100 text-red-800 border-red-200',
            info: 'bg-blue-100 text-blue-800 border-blue-200'
        };

        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 z-50 px-4 py-3 rounded-lg border ${colors[type]} fade-in shadow-lg`;
        notification.innerHTML = `
            <div class="flex items-center">
                <span class="mr-2">${message}</span>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-2 text-current opacity-70 hover:opacity-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.remove();
        }, 5000);
    }

    // Global functions for real-time filtering
    window.clearAllRealtimeFilters = clearAllRealtimeFilters;
    window.removeRealtimeFilter = removeRealtimeFilter;
</script>
</body>
</html>

@endsection