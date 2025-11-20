@extends('layouts.users')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Facility Booking System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -10px rgba(59, 130, 246, 0.15);
        }
        .fade-in {
            animation: fadeIn 0.6s ease-out forwards;
            opacity: 0;
        }
        @keyframes fadeIn {
            from { 
                opacity: 0; 
                transform: translateY(30px); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0); 
            }
        }
        .calendar-day {
            position: relative;
            transition: all 0.2s ease;
            min-height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }
        .calendar-day:hover {
            background-color: #dbeafe;
        }
        .calendar-day.has-event {
            background-color: #3b82f6;
            color: white;
            font-weight: 500;
        }
        .calendar-day.has-event:hover {
            background-color: #2563eb;
        }
        .calendar-day.today {
            background-color: #1e40af;
            color: white;
            font-weight: 600;
            border: 2px solid #1d4ed8;
        }
        .calendar-day.today.has-event {
            background-color: #3b82f6;
            border: 2px solid #1e40af;
        }
        .calendar-day.other-month {
            color: #9ca3af;
            opacity: 0.5;
        }
        .loading {
            opacity: 0.6;
            pointer-events: none;
        }
        .skeleton {
            background: linear-gradient(90deg, #f3f4f6 25%, #e5e7eb 50%, #f3f4f6 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }
        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        
        /* Enhanced tooltip styles */
        .tooltip {
            position: absolute;
            bottom: calc(100% + 8px);
            left: 50%;
            transform: translateX(-50%);
            background-color: #1f2937;
            color: white;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.4;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.2s ease;
            z-index: 1000;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.25);
            max-width: 250px;
        }
        
        .tooltip::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            border: 6px solid transparent;
            border-top-color: #1f2937;
        }
        
        .calendar-day:hover .tooltip {
            opacity: 1;
            visibility: visible;
            bottom: calc(100% + 12px);
        }
        
        .tooltip.multi-event {
            white-space: normal;
            max-width: 280px;
            text-align: left;
        }
        
        .tooltip-event {
            margin-bottom: 8px;
            padding-bottom: 8px;
            border-bottom: 1px solid #4b5563;
        }
        
        .tooltip-event:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        /* Quick action buttons */
        .quick-action-btn {
            transition: all 0.3s ease;
            background: white;
            border: 2px solid #e5e7eb;
        }
        .quick-action-btn:hover {
            border-color: #3b82f6;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px -5px rgba(59, 130, 246, 0.25);
        }

        /* Status indicators */
        .status-indicator {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        /* Progress bars */
        .progress-bar {
            transition: width 1s ease-out;
        }

        /* Notification styles */
        .notification {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(59, 130, 246, 0.2);
        }

        /* Mobile responsiveness */
        @media (max-width: 768px) {
            .calendar-day {
                min-height: 35px;
                font-size: 14px;
            }
            
            .tooltip {
                font-size: 12px;
                padding: 8px 12px;
                max-width: 200px;
            }
        }

        /* Enhanced card styles */
        .stat-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 24px;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            border-color: #3b82f6;
            box-shadow: 0 8px 25px -5px rgba(59, 130, 246, 0.15);
        }

        /* Enhanced button styles */
        .btn-primary {
            background-color: #3b82f6;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            background-color: #2563eb;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

        .btn-secondary {
            background-color: white;
            color: #3b82f6;
            border: 2px solid #3b82f6;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .btn-secondary:hover {
            background-color: #3b82f6;
            color: white;
            transform: translateY(-1px);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Enhanced Header -->
    <div class="bg-white shadow-sm border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between py-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Event Booking Dashboard</h1>
                    <p class="text-gray-600 mt-2">Manage your facility bookings and events efficiently</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="hidden sm:flex items-center space-x-2 bg-blue-50 px-3 py-2 rounded-lg">
                        <div class="w-2 h-2 bg-green-400 rounded-full status-indicator"></div>
                        <span class="text-sm text-blue-700">Welcome, <span class="font-semibold">{{ $user->name ?? 'User' }}</span></span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="btn-secondary text-sm">
                            <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Flash Messages -->
        @if (session('success'))
        <div class="mb-6 notification border-blue-200 text-blue-800 px-4 py-3 rounded-lg" role="alert">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="block sm:inline">{{ session('success') }}</span>
                <button class="ml-auto" onclick="this.parentElement.parentElement.remove()">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
        @endif

        @if (session('error'))
        <div class="mb-6 notification border-red-200 text-red-800 px-4 py-3 rounded-lg" role="alert">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-3 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 6v-3a2 2 0 00-2-2H7a2 2 0 00-2 2v3a2 2 0 002 2h3a2 2 0 002-2z"></path>
                </svg>
                <span class="block sm:inline">{{ session('error') }}</span>
                <button class="ml-auto" onclick="this.parentElement.parentElement.remove()">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
        @endif

        <div id="flash-message" class="mb-6 notification border-blue-200 text-blue-800 px-4 py-3 rounded-lg hidden" role="alert">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="block sm:inline" id="flash-text"></span>
                <button class="ml-auto" onclick="this.parentElement.parentElement.classList.add('hidden')">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Enhanced Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="stat-card card-hover fade-in" style="animation-delay: 0.1s">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="flex items-center space-x-2 mb-2">
                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-500">Total Bookings</span>
                        </div>
                        <div class="text-3xl font-bold text-gray-900" id="total-bookings">{{ $stats['total'] ?? 0 }}</div>
                        <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                            <div class="progress-bar bg-blue-600 h-2 rounded-full" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="stat-card card-hover fade-in" style="animation-delay: 0.2s">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="flex items-center space-x-2 mb-2">
                            <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-500">Pending</span>
                        </div>
                        <div class="text-3xl font-bold text-yellow-600" id="pending-bookings">{{ $stats['pending'] ?? 0 }}</div>
                        <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                            <div class="progress-bar bg-yellow-500 h-2 rounded-full" style="width: {{ $stats['total'] > 0 ? ($stats['pending'] / $stats['total']) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="stat-card card-hover fade-in" style="animation-delay: 0.3s">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="flex items-center space-x-2 mb-2">
                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-500">Approved</span>
                        </div>
                        <div class="text-3xl font-bold text-green-600" id="approved-bookings">{{ $stats['approved'] ?? 0 }}</div>
                        <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                            <div class="progress-bar bg-green-500 h-2 rounded-full" style="width: {{ $stats['total'] > 0 ? ($stats['approved'] / $stats['total']) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="stat-card card-hover fade-in" style="animation-delay: 0.4s">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="flex items-center space-x-2 mb-2">
                            <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-500">Denied</span>
                        </div>
                        <div class="text-3xl font-bold text-red-600" id="denied-bookings">{{ $stats['denied'] ?? 0 }}</div>
                        <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                            <div class="progress-bar bg-red-500 h-2 rounded-full" style="width: {{ $stats['total'] > 0 ? ($stats['denied'] / $stats['total']) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            <!-- Left Column - Calendar and Quick Actions -->
            <div class="xl:col-span-2 space-y-8">
                <!-- Enhanced Event Calendar -->
                <div class="bg-white shadow-sm rounded-xl border border-gray-100 fade-in" style="animation-delay: 0.5s">
                    <div class="px-6 py-5 border-b border-gray-100">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xl font-semibold text-gray-900">Event Calendar</h3>
                            <div class="flex items-center space-x-3">
                                <button id="prev-month" class="p-2 hover:bg-blue-50 rounded-lg transition-colors">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                    </svg>
                                </button>
                                <h4 id="calendar-month" class="text-lg font-semibold text-gray-900 min-w-[180px] text-center">{{ now()->format('F Y') }}</h4>
                                <button id="next-month" class="p-2 hover:bg-blue-50 rounded-lg transition-colors">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <!-- Calendar Grid -->
                        <div class="grid grid-cols-7 gap-2 mb-4">
                            <div class="p-3 text-center text-sm font-semibold text-gray-700 bg-gray-50 rounded">Sun</div>
                            <div class="p-3 text-center text-sm font-semibold text-gray-700 bg-gray-50 rounded">Mon</div>
                            <div class="p-3 text-center text-sm font-semibold text-gray-700 bg-gray-50 rounded">Tue</div>
                            <div class="p-3 text-center text-sm font-semibold text-gray-700 bg-gray-50 rounded">Wed</div>
                            <div class="p-3 text-center text-sm font-semibold text-gray-700 bg-gray-50 rounded">Thu</div>
                            <div class="p-3 text-center text-sm font-semibold text-gray-700 bg-gray-50 rounded">Fri</div>
                            <div class="p-3 text-center text-sm font-semibold text-gray-700 bg-gray-50 rounded">Sat</div>
                        </div>
                        <div id="calendar-grid" class="grid grid-cols-7 gap-2">
                            <!-- Calendar days will be populated by JavaScript -->
                        </div>
                        <!-- Enhanced Legend -->
                        <div class="mt-6 flex items-center justify-center space-x-8 text-sm bg-gray-50 p-4 rounded-lg">
                            <div class="flex items-center space-x-2">
                                <div class="w-4 h-4 bg-blue-500 rounded"></div>
                                <span class="text-gray-700 font-medium">Your Events</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <div class="w-4 h-4 bg-blue-800 rounded"></div>
                                <span class="text-gray-700 font-medium">Today</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Enhanced Quick Actions -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Create New Booking -->
                    <div class="quick-action-btn p-6 rounded-xl card-hover fade-in" style="animation-delay: 0.6s">
                        <div class="flex items-center mb-4">
                            <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mr-4">
                                <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Create New Booking</h3>
                                <p class="text-sm text-gray-600 mt-1">Schedule a new facility booking</p>
                            </div>
                        </div>
                        <a href="{{ route('users.create-booking') }}" class="btn-primary w-full text-center inline-block">
                            <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 002 2z"></path>
                            </svg>
                            Start Booking
                        </a>
                    </div>

                    <!-- View My Bookings -->
                    <div class="quick-action-btn p-6 rounded-xl card-hover fade-in" style="animation-delay: 0.7s">
                        <div class="flex items-center mb-4">
                            <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mr-4">
                                <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">My Bookings</h3>
                                <p class="text-sm text-gray-600 mt-1">View and manage all bookings</p>
                            </div>
                        </div>
                        <a href="{{ route('users.my-bookings') }}" class="btn-secondary w-full text-center inline-block">
                            <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            View All Bookings
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Column - Recent Activity and Upcoming Events -->
            <div class="space-y-6">
                <!-- Enhanced Upcoming Events -->
                <div class="bg-white shadow-sm rounded-xl border border-gray-100 fade-in" style="animation-delay: 0.8s">
                    <div class="px-6 py-5 border-b border-gray-100">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900">Upcoming Events</h3>
                            @if(count($upcomingBookings ?? []) > 3)
                            <span class="text-sm text-blue-600 font-medium">{{ count($upcomingBookings) }} total</span>
                            @endif
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4" id="upcoming-events">
                            @forelse(($upcomingBookings ?? [])->take(5) as $booking)
                            <div class="flex items-start space-x-4 p-4 rounded-lg border border-gray-100 hover:border-blue-200 transition-all duration-200 hover:shadow-sm">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-gray-900 truncate">{{ $booking->event_name }}</p>
                                    <p class="text-sm text-gray-600 mt-1">{{ $booking->facility->name ?? 'Unknown Facility' }}</p>
                                    <div class="flex items-center space-x-4 mt-2 text-xs text-gray-500">
                                        <span class="flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 002 2z"></path>
                                            </svg>
                                            {{ \Carbon\Carbon::parse($booking->event_date)->format('M j, Y') }}
                                        </span>
                                        <span class="flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            {{ \Carbon\Carbon::parse($booking->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('g:i A') }}
                                        </span>
                                    </div>
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                        @if($booking->status === 'approved') bg-green-100 text-green-800
                                        @elseif($booking->status === 'pending') bg-yellow-100 text-yellow-800
                                        @else bg-gray-100 text-gray-800
                                        @endif mt-2">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-8">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No upcoming events</h3>
                                <p class="mt-1 text-sm text-gray-500">Create your first booking to get started.</p>
                                <div class="mt-4">
                                    <a href="{{ route('users.create-booking') }}" class="btn-primary text-sm">
                                        <svg class="-ml-1 mr-2 h-4 w-4 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                        Create Booking
                                    </a>
                                </div>
                            </div>
                            @endforelse
                        </div>
                        @if(count($upcomingBookings ?? []) > 5)
                        <div class="mt-6 text-center">
                            <a href="{{ route('users.my-bookings') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium inline-flex items-center">
                                View All Events
                                <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Enhanced Recent Activity -->
                <div class="bg-white shadow-sm rounded-xl border border-gray-100 fade-in" style="animation-delay: 0.9s">
                    <div class="px-6 py-5 border-b border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-900">Recent Activity</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4" id="recent-activity">
                            @forelse(($recentBookings ?? [])->take(5) as $booking)
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0">
                                    <div class="w-10 h-10 @if($booking->status === 'approved') bg-green-100 @elseif($booking->status === 'pending') bg-yellow-100 @elseif($booking->status === 'denied') bg-red-100 @else bg-blue-100 @endif rounded-lg flex items-center justify-center">
                                        @if($booking->status === 'approved')
                                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        @elseif($booking->status === 'pending')
                                        <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        @elseif($booking->status === 'denied')
                                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        @else
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900">
                                        @if($booking->status === 'approved') Booking Approved
                                        @elseif($booking->status === 'pending') Booking Submitted
                                        @elseif($booking->status === 'denied') Booking Denied
                                        @else Booking Created
                                        @endif
                                    </p>
                                    <p class="text-sm text-gray-600 truncate">{{ $booking->event_name }} at {{ $booking->facility->name ?? 'Unknown Facility' }}</p>
                                    <p class="text-xs text-gray-400 mt-1">{{ $booking->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-8">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No recent activity</h3>
                                <p class="mt-1 text-sm text-gray-500">Your booking activity will appear here.</p>
                            </div>
                            @endforelse
                        </div>
                        @if(count($recentBookings ?? []) > 5)
                        <div class="mt-6 text-center">
                            <a href="{{ route('users.my-bookings') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium inline-flex items-center">
                                View All Activity
                                <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Browse Facilities Quick Link -->
                <div class="bg-blue-50 rounded-xl border border-blue-100 p-6 fade-in" style="animation-delay: 1s">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="text-sm font-semibold text-blue-900 mb-1">Explore Facilities</h4>
                            <p class="text-sm text-blue-700 mb-3">Browse available spaces and their amenities</p>
                            <a href="{{ route('users.facilities') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium inline-flex items-center">
                                Browse All Facilities
                                <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php
        $calendarEvents = [];
        // Use calendarBookings for all approved future events
        if (isset($calendarBookings) && $calendarBookings->count() > 0) {
            $calendarEvents = $calendarBookings->map(function($booking) {
                return [
                    'date' => Carbon\Carbon::parse($booking->event_date)->format('Y-m-d'),
                    'title' => $booking->event_name,
                    'status' => $booking->status,
                    'id' => $booking->id,
                    'start_time' => $booking->start_time,
                    'end_time' => $booking->end_time,
                    'facility' => $booking->facility->name ?? 'Unknown'
                ];
            })->toArray();
        }
    @endphp

    <script>
        // Real events data from Laravel backend
        let userEvents = @json($calendarEvents);
        
        console.log('Loaded events:', userEvents);

        let currentDate = new Date();
        let currentMonth = currentDate.getMonth();
        let currentYear = currentDate.getFullYear();

        // CSRF token for AJAX requests
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

        function generateCalendar(month, year) {
            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const daysInPrevMonth = new Date(year, month, 0).getDate();
            
            const monthNames = [
                "January", "February", "March", "April", "May", "June",
                "July", "August", "September", "October", "November", "December"
            ];

            document.getElementById('calendar-month').textContent = `${monthNames[month]} ${year}`;
            
            const calendarGrid = document.getElementById('calendar-grid');
            calendarGrid.innerHTML = '';

            // Previous month's trailing days
            for (let i = firstDay - 1; i >= 0; i--) {
                const day = daysInPrevMonth - i;
                const dayElement = createDayElement(day, true, month, year, -1);
                calendarGrid.appendChild(dayElement);
            }

            // Current month's days
            for (let day = 1; day <= daysInMonth; day++) {
                const dayElement = createDayElement(day, false, month, year, 0);
                calendarGrid.appendChild(dayElement);
            }

            // Next month's leading days
            const totalCells = calendarGrid.children.length;
            const remainingCells = 42 - totalCells; // 6 rows × 7 days
            for (let day = 1; day <= remainingCells; day++) {
                const dayElement = createDayElement(day, true, month, year, 1);
                calendarGrid.appendChild(dayElement);
            }
        }

        function createDayElement(day, isOtherMonth, month, year, monthOffset) {
            const dayElement = document.createElement('div');
            const actualMonth = month + monthOffset;
            const actualYear = actualMonth < 0 ? year - 1 : actualMonth > 11 ? year + 1 : year;
            const normalizedMonth = actualMonth < 0 ? 11 : actualMonth > 11 ? 0 : actualMonth;
            
            const dateString = `${actualYear}-${String(normalizedMonth + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
            const isToday = dateString === new Date().toISOString().split('T')[0];
            
            // Filter events for this specific date
            const dayEvents = userEvents.filter(event => {
                return event.date === dateString;
            });
            
            const hasEvent = dayEvents.length > 0;

            dayElement.className = 'calendar-day text-center text-sm cursor-pointer';
            dayElement.textContent = day;

            if (isOtherMonth) {
                dayElement.classList.add('other-month');
            }
            if (isToday) {
                dayElement.classList.add('today');
            }
            if (hasEvent && !isOtherMonth) {
                dayElement.classList.add('has-event');
                
                // Create enhanced tooltip
                const tooltip = document.createElement('div');
                tooltip.className = dayEvents.length > 1 ? 'tooltip multi-event' : 'tooltip';
                
                if (dayEvents.length === 1) {
                    const event = dayEvents[0];
                    const startTime = formatTime(event.start_time);
                    const endTime = formatTime(event.end_time);
                    tooltip.innerHTML = `
                        <div class="font-semibold mb-1">${event.title}</div>
                        <div class="text-xs opacity-90">📍 ${event.facility}</div>
                        <div class="text-xs opacity-90">🕒 ${startTime} - ${endTime}</div>
                    `;
                } else {
                    tooltip.innerHTML = dayEvents.map(event => {
                        const startTime = formatTime(event.start_time);
                        const endTime = formatTime(event.end_time);
                        return `
                            <div class="tooltip-event">
                                <div class="font-semibold">${event.title}</div>
                                <div class="text-xs opacity-90">📍 ${event.facility}</div>
                                <div class="text-xs opacity-90">🕒 ${startTime} - ${endTime}</div>
                            </div>
                        `;
                    }).join('');
                }
                
                dayElement.appendChild(tooltip);
                
                // Add event count indicator for multiple events
                if (dayEvents.length > 1) {
                    const countIndicator = document.createElement('div');
                    countIndicator.className = 'absolute -top-1 -right-1 bg-white text-blue-600 rounded-full w-5 h-5 flex items-center justify-center text-xs font-bold border-2 border-blue-500';
                    countIndicator.textContent = dayEvents.length;
                    dayElement.style.position = 'relative';
                    dayElement.appendChild(countIndicator);
                }
            }

            // Add click handler for event details
            dayElement.addEventListener('click', () => {
                if (hasEvent && !isOtherMonth) {
                    showEventDetails(dateString, dayEvents);
                }
            });

            return dayElement;
        }

        function showEventDetails(date, events) {
            if (events.length > 0) {
                const event = events[0];
                let message = `📅 ${event.title} at ${event.facility}`;
                if (event.start_time && event.end_time) {
                    const startTime = formatTime(event.start_time);
                    const endTime = formatTime(event.end_time);
                    message += ` (${startTime} - ${endTime})`;
                }
                
                if (events.length > 1) {
                    message += ` (and ${events.length - 1} more event${events.length - 1 > 1 ? 's' : ''})`;
                }
                
                showNotification(message, 'info');
            }
        }

        function formatTime(timeString) {
            try {
                const [hours, minutes] = timeString.split(':');
                const hour = parseInt(hours);
                const ampm = hour >= 12 ? 'PM' : 'AM';
                const displayHour = hour % 12 || 12;
                return `${displayHour}:${minutes} ${ampm}`;
            } catch (e) {
                return timeString;
            }
        }

        function showNotification(message, type = 'info') {
            const colors = {
                success: 'border-green-200 text-green-800',
                error: 'border-red-200 text-red-800', 
                info: 'border-blue-200 text-blue-800'
            };

            const icons = {
                success: '<svg class="w-5 h-5 mr-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
                error: '<svg class="w-5 h-5 mr-3 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 6v-3a2 2 0 00-2-2H7a2 2 0 00-2 2v3a2 2 0 002 2h3a2 2 0 002-2z"></path></svg>',
                info: '<svg class="w-5 h-5 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>'
            };

            document.getElementById('flash-text').innerHTML = message;
            const flashElement = document.getElementById('flash-message');
            flashElement.className = `mb-6 notification ${colors[type]} px-4 py-3 rounded-lg`;
            flashElement.querySelector('.flex div:first-child').innerHTML = icons[type];
            flashElement.classList.remove('hidden');

            // Auto-hide after 5 seconds
            setTimeout(() => {
                flashElement.classList.add('hidden');
            }, 5000);
        }

        // Calendar navigation
        document.getElementById('prev-month').addEventListener('click', () => {
            currentMonth--;
            if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            }
            generateCalendar(currentMonth, currentYear);
        });

        document.getElementById('next-month').addEventListener('click', () => {
            currentMonth++;
            if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            }
            generateCalendar(currentMonth, currentYear);
        });

        // Initialize calendar and animations
        document.addEventListener('DOMContentLoaded', function() {
            generateCalendar(currentMonth, currentYear);
            
            // Trigger fade-in animations
            const fadeElements = document.querySelectorAll('.fade-in');
            fadeElements.forEach((el, index) => {
                setTimeout(() => {
                    el.style.opacity = '1';
                }, index * 100);
            });

            // Add hover effects to activity items
            const activityItems = document.querySelectorAll('#recent-activity > div, #upcoming-events > div');
            activityItems.forEach(item => {
                item.addEventListener('mouseenter', () => {
                    item.style.transform = 'translateX(4px)';
                    item.style.transition = 'transform 0.2s ease';
                });
                
                item.addEventListener('mouseleave', () => {
                    item.style.transform = 'translateX(0)';
                });
            });
        });

        // Keyboard navigation for calendar
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft' && e.ctrlKey) {
                document.getElementById('prev-month').click();
            } else if (e.key === 'ArrowRight' && e.ctrlKey) {
                document.getElementById('next-month').click();
            }
        });

        // Progressive enhancement for mobile
        function handleResize() {
            const isMobile = window.innerWidth < 768;
            const calendarGrid = document.getElementById('calendar-grid');
            
            if (isMobile) {
                calendarGrid.classList.add('gap-1');
                document.querySelectorAll('.calendar-day').forEach(day => {
                    day.style.minHeight = '35px';
                });
            } else {
                calendarGrid.classList.remove('gap-1');
                document.querySelectorAll('.calendar-day').forEach(day => {
                    day.style.minHeight = '40px';
                });
            }
        }

        window.addEventListener('resize', handleResize);
        handleResize();

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
@endsection