@extends('layouts.users')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facility Browser</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .status-marker {
            position: absolute;
            top: 2px;
            right: 2px;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            border: 1px solid white;
            z-index: 5;
        }
        .blocked-marker {
            background: #6b7280;
            box-shadow: 0 0 3px rgba(107, 114, 128, 0.5);
        }

        .calendar-day.blocked,
        .heatmap-day.blocked {
            background: linear-gradient(135deg, #6b7280, #4b5563);
            color: white;
            cursor: not-allowed;
        }
        .available-marker {
            background: #10b981;
            box-shadow: 0 0 3px rgba(16, 185, 129, 0.5);
        }

        .limited-marker {
            background: #f59e0b;
            box-shadow: 0 0 3px rgba(245, 158, 11, 0.5);
        }

        .booked-marker {
            background: #ef4444;
            box-shadow: 0 0 3px rgba(239, 68, 68, 0.5);
        }
        .facility-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .availability-pulse {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        .tooltip-content.tooltip-blocked {
            background: #6b7280;
            border-left: 3px solid #4b5563;
        }
        .calendar-day {
            transition: all 0.2s ease;
            position: relative;
        }
        .calendar-day:hover {
            transform: scale(1.05);
            z-index: 10;
        }
        .calendar-day.available {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            cursor: pointer;
        }
        .calendar-day.partially-available {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            cursor: pointer;
        }
        .calendar-day.booked {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }
        .calendar-day.past {
            background: #f3f4f6;
            color: #9ca3af;
        }
        .calendar-day.today {
            border: 2px solid #3b82f6;
            font-weight: bold;
        }
        .calendar-day.selected {
            border: 2px solid #8b5cf6;
            transform: scale(1.1);
        }
        .availability-bar {
            background: linear-gradient(90deg, #10b981 0%, #f59e0b 50%, #ef4444 100%);
            height: 6px;
            border-radius: 3px;
        }
        .mini-calendar {
            max-height: 300px;
            overflow-y: auto;
        }
        .timeline-indicator {
            background: linear-gradient(90deg, #3b82f6, #1d4ed8);
        }
        .booking-timeline {
            position: relative;
            padding: 1rem 0;
        }
        .timeline-step {
            position: relative;
            display: flex;
            align-items: center;
            margin: 0.5rem 0;
        }
        .timeline-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 0.75rem;
            flex-shrink: 0;
        }
        .timeline-dot.current {
            background: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }
        .timeline-dot.future {
            background: #d1d5db;
        }
        .timeline-dot.available {
            background: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
        }
        .availability-heatmap {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 2px;
            margin: 0.5rem 0;
        }
        .heatmap-day {
            position: relative;
            aspect-ratio: 1;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            min-height: 32px;
            border: 1px solid transparent;
        }
        .heatmap-day .day-number {
            position: relative;
            z-index: 10;
        }
        .heatmap-day:hover {
            transform: scale(1.1);
            z-index: 20;
            position: relative;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        .heatmap-day.available:hover {
            background: linear-gradient(135deg, #059669, #047857);
        }

        .heatmap-day.partially-available:hover {
            background: linear-gradient(135deg, #d97706, #b45309);
        }

        .heatmap-day.booked:hover {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
        }
        .calendar-header {
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 0.75rem;
            margin-bottom: 1rem;
        }

        /* Mini calendar specific improvements */
        .mini-calendar .availability-heatmap {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 1px;
            margin: 0.5rem 0;
        }

        /* Legend improvements */
        .availability-legend {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 0.75rem;
        }

        /* Better visual separation for past dates */
        .heatmap-day.past {
            background: #f3f4f6;
            color: #9ca3af;
            cursor: not-allowed;
        }

        .heatmap-day.past:hover {
            transform: none;
            box-shadow: none;
        }

        /* Today indicator enhancement */
        .heatmap-day.today {
            border: 2px solid #3b82f6;
            font-weight: bold;
            background: rgba(59, 130, 246, 0.1);
        }

        .heatmap-day.today .status-marker {
            top: 1px;
            right: 1px;
        }

        /* Selected date styling */
        .heatmap-day.selected {
            border: 2px solid #8b5cf6;
            transform: scale(1.1);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.2);
        }
        .tooltip-content {
            border-radius: 0.5rem;
            padding: 0.75rem;
        }
        .tooltip-content.tooltip-booked {
            background: #dc2626;
            border-left: 3px solid #b91c1c;
        }

        .tooltip-content.tooltip-available {
            background: #059669;
            border-left: 3px solid #047857;
        }

        .tooltip-content.tooltip-limited {
            background: #d97706;
            border-left: 3px solid #b45309;
        }
        .tooltip-content.tooltip-unavailable {
            background: #6b7280;
            border-left: 3px solid #4b5563;
        }
        .event-info {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            padding: 0.5rem;
            margin-top: 0.25rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .event-info strong {
            display: block;
            margin-bottom: 0.25rem;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.025em;
            opacity: 0.9;
        }

        /* Enhanced tooltip with better max-width and word wrapping */
        .tooltip {
            max-width: 250px;
            word-wrap: break-word;
            line-height: 1.4;
        }

        .tooltip.show {
            opacity: 1;
        }
        .multiple-events {
            max-height: 150px;
            overflow-y: auto;
        }

        .multiple-events::-webkit-scrollbar {
            width: 4px;
        }

        .multiple-events::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 2px;
        }

        .multiple-events::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 2px;
        }

        .multiple-events::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        /* Responsive improvements for mobile */
        @media (max-width: 640px) {
            .heatmap-day {
                min-height: 28px;
                font-size: 0.625rem;
            }
            
            .status-marker {
                width: 4px;
                height: 4px;
                top: 1px;
                right: 1px;
            }
            
            .mini-calendar .availability-heatmap {
                gap: 0.5px;
            }
        }

        /* Animation for markers */
        @keyframes markerPulse {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.2);
                opacity: 0.8;
            }
        }

        .status-marker.animate {
            animation: markerPulse 2s ease-in-out infinite;
        }

        /* Better contrast for accessibility */
        @media (prefers-reduced-motion: reduce) {
            .heatmap-day {
                transition: none;
            }
            
            .heatmap-day:hover {
                transform: none;
            }
            
            .status-marker.animate {
                animation: none;
            }
        }
        .month-section {
            margin-bottom: 1rem;
        }
        .month-section:not(:first-child) {
            border-top: 1px solid #e5e7eb;
            padding-top: 1rem;
        }
        .next-available-highlight {
            background: linear-gradient(45deg, #10b981, #059669);
            animation: glow 2s ease-in-out infinite alternate;
        }
        @keyframes glow {
            from { box-shadow: 0 0 5px rgba(16, 185, 129, 0.5); }
            to { box-shadow: 0 0 20px rgba(16, 185, 129, 0.8); }
        }
        .smart-suggestion {
            background: linear-gradient(135deg, #ddd6fe, #c4b5fd);
            border: 1px solid #a78bfa;
        }
        .availability-legend {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin: 1rem 0;
            font-size: 0.75rem;
        }
        .legend-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .legend-color {
            width: 12px;
            height: 12px;
            border-radius: 2px;
        }
        .time-slot-preview {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1px;
            margin: 0.5rem 0;
        }
        .time-slot {
            padding: 2px 4px;
            text-align: center;
            font-size: 0.6rem;
            border-radius: 2px;
            font-weight: 500;
        }
        .time-slot.available { background: #dcfce7; color: #166534; }
        .time-slot.booked { background: #fee2e2; color: #991b1b; }
        .time-slot.partial { background: #fef3c7; color: #92400e; }
        .tooltip {
            position: absolute;
            background: #1f2937;
            color: white;
            padding: 0.5rem;
            border-radius: 0.375rem;
            font-size: 0.75rem;
            z-index: 50;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.2s;
        }
        .tooltip.show {
            opacity: 1;
        }
        .filter-chip {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.5rem;
            background: #ede9fe;
            color: #6d28d9;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
            margin: 0.125rem;
        }
        .filter-chip .remove-filter {
            margin-left: 0.5rem;
            cursor: pointer;
            font-weight: bold;
        }
        .availability-indicator {
            position: absolute;
            top: 2px;
            right: 2px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }
        .availability-indicator.high { background: #10b981; }
        .availability-indicator.medium { background: #f59e0b; }
        .availability-indicator.low { background: #ef4444; }
        .calendar-navigation {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 1rem;
        }
        .quick-date-button {
            padding: 0.25rem 0.75rem;
            background: #f3f4f6;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            font-size: 0.75rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        .quick-date-button:hover {
            background: #e5e7eb;
        }
        .quick-date-button.active {
            background: #3b82f6;
            color: white;
        }
    </style>
</head>
<body class="bg-gray-50">

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    

    <!-- Enhanced Search and Filters -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
            <!-- Search -->
            <div class="md:col-span-2">
                <label for="search-input" class="block text-sm font-medium text-gray-700 mb-2">Search Facilities</label>
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input type="text" id="search-input" placeholder="Search by name, features, or equipment..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </div>
            
            <!-- Quick Date Filters -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Quick Availability</label>
                <div class="flex flex-wrap gap-1">
                    <button class="quick-date-button" onclick="setQuickFilter('this-week')">This Week</button>
                    <button class="quick-date-button" onclick="setQuickFilter('next-week')">Next Week</button>
                    <button class="quick-date-button" onclick="setQuickFilter('this-month')">This Month</button>
                    <button class="quick-date-button" onclick="setQuickFilter('next-month')">Next Month</button>
                </div>
            </div>

            <!-- Capacity Filter -->
            <div>
                <label for="capacity-filter" class="block text-sm font-medium text-gray-700 mb-2">Min Capacity</label>
                <select id="capacity-filter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Any Size</option>
                    <option value="25">25+ people</option>
                    <option value="50">50+ people</option>
                    <option value="100">100+ people</option>
                    <option value="200">200+ people</option>
                    <option value="300">300+ people</option>
                </select>
            </div>
            
            <!-- Type Filter -->
            <div>
                <label for="type-filter" class="block text-sm font-medium text-gray-700 mb-2">Facility Type</label>
                <select id="type-filter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Types</option>
                    <!-- Options will be populated dynamically -->
                </select>
            </div>
        </div>

        <!-- Advanced Availability Filters -->
        <div class="mt-4 pt-4 border-t border-gray-200">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Availability Amount Filter -->
                <div>
                    <label for="availability-amount" class="block text-sm font-medium text-gray-700 mb-2">Minimum Available Dates</label>
                    <select id="availability-amount" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Any Amount</option>
                        <option value="1">At least 1 date</option>
                        <option value="3">At least 3 dates</option>
                        <option value="5">At least 5 dates</option>
                        <option value="10">At least 10 dates</option>
                    </select>
                </div>

                <!-- Time of Day Filter -->
                <div>
                    <label for="time-filter" class="block text-sm font-medium text-gray-700 mb-2">Preferred Time</label>
                    <select id="time-filter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Any Time</option>
                        <option value="morning">Morning (8AM-12PM)</option>
                        <option value="afternoon">Afternoon (12PM-5PM)</option>
                        <option value="evening">Evening (5PM-10PM)</option>
                    </select>
                </div>

                <!-- Custom Date Range -->
                <div>
                    <label for="custom-start-date" class="block text-sm font-medium text-gray-700 mb-2">From Date</label>
                    <input type="date" id="custom-start-date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <div>
                    <label for="custom-end-date" class="block text-sm font-medium text-gray-700 mb-2">To Date</label>
                    <input type="date" id="custom-end-date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </div>
        </div>

        <!-- Active Filters Display -->
        <div id="active-filters" class="mt-4 pt-4 border-t border-gray-200 hidden">
            <div class="flex items-center justify-between">
                <div class="flex items-center flex-wrap" id="filter-chips">
                    <!-- Active filter chips will be populated here -->
                </div>
                <button onclick="clearAllFilters()" class="text-sm text-red-500 hover:text-red-700">Clear All</button>
            </div>
        </div>
        
        <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-200">
            <div class="flex items-center space-x-4">
                <label class="flex items-center text-sm text-gray-600">
                    <input type="checkbox" id="show-calendar" class="mr-2 rounded border-gray-300 focus:ring-2 focus:ring-blue-500" checked>
                    Show Availability Calendar
                </label>
                <label class="flex items-center text-sm text-gray-600">
                    <input type="checkbox" id="show-time-slots" class="mr-2 rounded border-gray-300 focus:ring-2 focus:ring-blue-500">
                    Show Time Slot Previews
                </label>
                <label class="flex items-center text-sm text-gray-600">
                    <input type="checkbox" id="smart-suggestions" class="mr-2 rounded border-gray-300 focus:ring-2 focus:ring-blue-500" checked>
                    Smart Suggestions
                </label>
            </div>
            <span class="text-sm text-gray-500" id="results-count">Loading facilities...</span>
        </div>
    </div>

    <!-- Booking Timeline Helper -->
    <div id="booking-timeline" class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl shadow-sm border border-blue-100 p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Booking Timeline</h3>
        <div class="booking-timeline">
            <div class="timeline-step">
                <div class="timeline-dot current"></div>
                <div class="flex-1">
                    <div class="font-medium text-gray-900">Today</div>
                    <div class="text-sm text-gray-600" id="current-date">December 15, 2024</div>
                </div>
            </div>
            <div class="timeline-step">
                <div class="timeline-dot future"></div>
                <div class="flex-1">
                    <div class="font-medium text-gray-700">7-Day Minimum Advance Notice</div>
                    <div class="text-sm text-gray-600">Required for all bookings</div>
                </div>
            </div>
            <div class="timeline-step">
                <div class="timeline-dot available"></div>
                <div class="flex-1">
                    <div class="font-medium text-green-700">Earliest Booking Date</div>
                    <div class="text-sm text-green-600" id="earliest-booking-date">December 22, 2024</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Smart Suggestions Panel -->
    <div id="smart-suggestions-panel" class="smart-suggestion rounded-xl shadow-sm p-6 mb-8 hidden">
        <div class="flex items-start justify-between mb-4">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-purple-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                </svg>
                <h3 class="text-lg font-semibold text-purple-800">Smart Suggestions</h3>
            </div>
            <button onclick="hideSuggestions()" class="text-purple-400 hover:text-purple-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div id="suggestions-content" class="space-y-3">
            <!-- Dynamic suggestions will be populated here -->
        </div>
    </div>

    <!-- View Toggle -->
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center space-x-2">
            <span class="text-sm text-gray-600">View:</span>
            <button id="grid-view" onclick="setView('grid')" class="px-3 py-1 bg-blue-600 text-white rounded text-sm">Grid</button>
            <button id="list-view" onclick="setView('list')" class="px-3 py-1 border border-gray-300 text-gray-700 rounded text-sm">List</button>
            <button id="calendar-view" onclick="setView('calendar')" class="px-3 py-1 border border-gray-300 text-gray-700 rounded text-sm">Calendar</button>
        </div>
        <div class="flex items-center space-x-2">
            <span class="text-sm text-gray-600">Sort:</span>
            <select id="sort-filter" class="px-3 py-1 border border-gray-300 rounded text-sm">
                <option value="availability">Next Available</option>
                <option value="name">Name A-Z</option>
                <option value="capacity">Capacity</option>
                <option value="type">Type</option>
                <option value="popularity">Most Available</option>
            </select>
        </div>
    </div>

    <!-- Facilities Container -->
    <div id="facilities-container">
        <!-- Loading state -->
        <div class="text-center py-12" id="loading-state">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
            <p class="mt-4 text-gray-600">Loading facilities and availability data...</p>
        </div>
    </div>
</div>

<!-- Enhanced Facility Details Modal -->
<div id="facility-modal" class="fixed inset-0 z-50 hidden">
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-6xl w-full fade-in max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-semibold text-gray-900">Facility Details & Availability</h3>
                    <button onclick="closeFacilityModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <div id="facility-details-content">
                    <!-- Enhanced facility details will be populated here -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tooltip element -->
<div id="tooltip" class="tooltip"></div>


<script>

// ============================================================================
// GLOBAL STATE
// ============================================================================
let FACILITY_LOCATIONS = {};
let LOCATION_ORDER = [];
let facilities = [];
let filteredFacilities = [];
let currentView = 'grid';
let currentSort = 'availability';
let activeFilters = {};
let selectedDate = null;
let currentCalendarMonth = new Date().getMonth();
let currentCalendarYear = new Date().getFullYear();

const today = new Date();
const minBookingDate = new Date(today);
minBookingDate.setDate(today.getDate() + 7);

    const TYPE_LABELS = {
        auditorium: 'Auditorium',
        conference: 'Conference Room',
        classroom: 'Classroom',
        gymnasium: 'Gymnasium',
        theater: 'Theater',
        library: 'Library',
        outdoor: 'Outdoor Space',
        sports: 'Sports Facility',
        ceremony: 'Ceremony',
        training: 'Training',
        practice: 'Practice'
    };
async function loadLocations() {
    // Don't load separately - we'll extract from facilities data
    console.log('Locations will be extracted from facilities data');
}
// ============================================================================
// UTILITY FUNCTIONS
// ============================================================================

function formatDateString(year, month, day) {
    return `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
}

function getTypeLabel(type) {
    return TYPE_LABELS[type] || type;
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function toggleLoadingState(show) {
    const loadingElement = document.getElementById('loading-state');
    if (loadingElement) {
        loadingElement.classList.toggle('hidden', !show);
    }
}

// ============================================================================
// DATE & BOOKING UTILITIES
// ============================================================================

function getBookingInfoForDate(facility, dateStr) {
    const blockedDatesDetails = facility.availability_data?.blocked_dates_details || {};
    
    if (blockedDatesDetails[dateStr]) {
        return {
            isBooked: false,
            isBlocked: true,
            blockType: blockedDatesDetails[dateStr].type,
            blockReason: blockedDatesDetails[dateStr].reason,
            blockLabel: blockedDatesDetails[dateStr].label
        };
    }
    
    const bookedEventsDetails = facility.availability_data?.booked_events_details || {};
    
    if (bookedEventsDetails[dateStr]) {
        return {
            isBooked: true,
            isBlocked: false,
            eventName: bookedEventsDetails[dateStr].event_name,
            bookingsCount: bookedEventsDetails[dateStr].bookings_count,
            requestedBy: bookedEventsDetails[dateStr].requested_by
        };
    }
    
    return {
        isBooked: facility.booked_dates?.includes(dateStr) || false,
        isBlocked: false,
        eventName: null
    };
}

function calculateDateAvailability(dateStr) {
    let availableFacilities = 0;
    let totalSlots = 0;
    let bookedFacilities = 0;
    let bookedEvents = [];
    
    filteredFacilities.forEach(facility => {
        const bookingInfo = getBookingInfoForDate(facility, dateStr);
        const availableDateInfo = facility.availability_data?.available_dates?.find(d => d.date === dateStr);
        
        if (bookingInfo.isBooked) {
            bookedFacilities++;
            bookedEvents.push({
                facilityName: facility.name,
                eventName: bookingInfo.eventName,
                requestedBy: bookingInfo.requestedBy
            });
        } else if (availableDateInfo) {
            availableFacilities++;
            totalSlots += availableDateInfo.time_slots?.length || 0;
        }
    });
    
    let level = 'none';
    if (availableFacilities > 0) {
        const ratio = availableFacilities / Math.max(filteredFacilities.length, 1);
        if (ratio >= 0.7) level = 'high';
        else if (ratio >= 0.3) level = 'medium';
        else level = 'low';
    }
    
    return {
        count: availableFacilities,
        slots: totalSlots,
        level: level,
        booked: bookedFacilities,
        bookedEvents: bookedEvents
    };
}

function getDayClasses(dateStr, currentDate, facility = null) {
    const isPast = currentDate < today;
    const isToday = currentDate.toDateString() === today.toDateString();
    const isBookable = currentDate >= minBookingDate;
    
    let classes = 'heatmap-day calendar-day';
    let statusMarker = '';
    let tooltipText = '';
    let clickable = false;
    
    if (isPast) {
        classes += ' past cursor-not-allowed';
        tooltipText = 'Past date';
    } else if (!isBookable) {
        classes += ' past cursor-not-allowed';
        tooltipText = 'Booking not allowed (minimum 7 days advance)';
    } else if (facility) {
        const bookingInfo = getBookingInfoForDate(facility, dateStr);
        const availableDateInfo = facility.availability_data?.available_dates?.find(d => d.date === dateStr);
        
        if (bookingInfo.isBlocked) {
            classes += ' blocked cursor-not-allowed';
            statusMarker = '<div class="status-marker blocked-marker"></div>';
            // Fixed: Use proper escaping and safer format
            const blockType = bookingInfo.blockType || 'blocked';
            const blockReason = bookingInfo.blockReason || 'Date unavailable';
            tooltipText = `${blockType.toUpperCase()}: ${blockReason}`;
        }else if (bookingInfo.isBooked) {
            classes += ' booked';
            statusMarker = '<div class="status-marker booked-marker"></div>';
            tooltipText = `Booked: ${bookingInfo.eventName}`;
        } else if (availableDateInfo) {
            clickable = true;
            if (availableDateInfo.availability_level === 'high') {
                classes += ' available cursor-pointer';
                statusMarker = '<div class="status-marker available-marker"></div>';
                tooltipText = `Available - ${availableDateInfo.time_slots?.length || 0} time slots`;
            } else if (availableDateInfo.availability_level === 'medium') {
                classes += ' partially-available cursor-pointer';
                statusMarker = '<div class="status-marker limited-marker"></div>';
                tooltipText = `Limited availability`;
            } else {
                classes += ' partially-available cursor-pointer';
                statusMarker = '<div class="status-marker limited-marker"></div>';
                tooltipText = `Very limited availability`;
            }
        } else {
            classes += ' past';
            tooltipText = 'Not available';
        }
    } else {
        const availability = calculateDateAvailability(dateStr);
        if (availability.level === 'high') {
            classes += ' available';
            statusMarker = '<div class="status-marker available-marker"></div>';
        } else if (availability.level === 'medium') {
            classes += ' partially-available';
            statusMarker = '<div class="status-marker limited-marker"></div>';
        } else if (availability.level === 'low' || availability.bookedEvents.length > 0) {
            classes += ' booked';
            statusMarker = '<div class="status-marker booked-marker"></div>';
        } else {
            classes += ' past';
        }
    }
    
    if (isToday) classes += ' today';
    
    return { classes, statusMarker, tooltipText, clickable };
}

// ============================================================================
// UNIFIED CALENDAR BUILDER
// ============================================================================

function createCalendar(options = {}) {
    const {
        facility = null,
        month,
        year,
        selectedDate = null,
        showHeader = true,
        isModal = false,
        isCompact = false
    } = options;
    
    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const monthName = new Date(year, month).toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
    
    let html = '';
    
    if (showHeader) {
        html += `
            <div class="calendar-header mb-4">
                <h3 class="text-lg font-semibold text-gray-800 text-center">${monthName}</h3>
            </div>
        `;
    }
    
    html += `
        <div class="grid grid-cols-7 gap-1 mb-2">
            ${['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].map(day => 
                `<div class="text-center ${isCompact ? 'text-xs' : 'text-sm'} font-medium text-gray-500 py-${isCompact ? '1' : '2'}">${day}</div>`
            ).join('')}
        </div>
        <div class="grid grid-cols-7 gap-1">
    `;
    
    for (let i = 0; i < firstDay; i++) {
        html += '<div class="aspect-square"></div>';
    }
    
    for (let day = 1; day <= daysInMonth; day++) {
        const currentDate = new Date(year, month, day);
        const dateStr = formatDateString(year, month, day);
        const isSelected = dateStr === selectedDate;
        
        const { classes, statusMarker, tooltipText, clickable } = getDayClasses(dateStr, currentDate, facility);
        
        const clickHandler = clickable && facility 
            ? `onclick="selectModalDate(${facility.id}, '${dateStr}')"`
            : clickable 
            ? `onclick="selectCalendarDate('${dateStr}')"` 
            : '';
        
        html += `
            <div class="${classes} ${isSelected ? 'selected' : ''} ${isCompact ? 'text-xs' : 'text-sm'} flex items-center justify-center aspect-square relative" 
                ${clickHandler}
                data-date="${dateStr}"
                data-booking-info='${JSON.stringify(getBookingInfoForDate(facility, dateStr) || {})}'
                onmouseenter="showTooltipFromElement(event, this)"
                onmouseleave="hideTooltip()">
                <span class="day-number relative z-10">${day}</span>
                ${statusMarker}
            </div>
        `;
    }
    
    html += '</div>';
    return html;
}

// ============================================================================
// UNIFIED TOOLTIP HANDLER
// ============================================================================

function showTooltip(event, dateStr, tooltipText, bookingInfo = null) {
    const tooltip = document.getElementById('tooltip');
    const date = new Date(dateStr + 'T00:00:00');
    
    let statusClass = 'tooltip-unavailable';
    let contentHTML = `
        <div class="font-medium text-white">
            ${date.toLocaleDateString('en-US', { 
                weekday: 'long', 
                month: 'short', 
                day: 'numeric',
                year: 'numeric'
            })}
        </div>
    `;
    
    if (bookingInfo) {
        if (bookingInfo.isBlocked) {
            statusClass = 'tooltip-blocked';
            contentHTML += `
                <div class="mt-2 pt-2 border-t border-white/20">
                    <div class="text-xs font-semibold uppercase tracking-wide mb-1">
                        ${bookingInfo.blockType ? bookingInfo.blockType.toUpperCase() : 'BLOCKED'}
                    </div>
                    <div class="text-xs text-gray-200">${bookingInfo.blockReason || 'Date unavailable'}</div>
                </div>
            `;
        } else if (bookingInfo.isBooked) {
            statusClass = 'tooltip-booked';
            contentHTML += `
                <div class="text-xs text-gray-200 mt-1">
                    ${bookingInfo.eventName}
                    ${bookingInfo.requestedBy ? `<br><span class="text-xs opacity-75">By: ${bookingInfo.requestedBy}</span>` : ''}
                </div>
            `;
        } else {
            // Date is available (not blocked, not booked)
            statusClass = 'tooltip-available';
            contentHTML += `<div class="text-xs text-gray-200 mt-1">${tooltipText}</div>`;
        }
    } else {
        // No booking info, check if tooltipText indicates availability
        if (tooltipText.toLowerCase().includes('available')) {
            statusClass = 'tooltip-available';
        } else if (tooltipText.toLowerCase().includes('limited')) {
            statusClass = 'tooltip-limited';
        } else if (tooltipText.toLowerCase().includes('booked')) {
            statusClass = 'tooltip-booked';
        }
        contentHTML += `<div class="text-xs text-gray-200 mt-1">${tooltipText}</div>`;
    }
    
    tooltip.innerHTML = `<div class="tooltip-content ${statusClass}">${contentHTML}</div>`;
    
    let left = event.pageX + 10;
    let top = event.pageY - 10;
    
    if (left + 250 > window.innerWidth) left = event.pageX - 260;
    if (top < window.scrollY) top = event.pageY + 20;
    
    tooltip.style.left = left + 'px';
    tooltip.style.top = top + 'px';
    tooltip.classList.add('show');
}

function showTooltipFromElement(event, element) {
    const dateStr = element.getAttribute('data-date');
    const bookingInfoStr = element.getAttribute('data-booking-info');
    
    let bookingInfo = null;
    try {
        bookingInfo = bookingInfoStr ? JSON.parse(bookingInfoStr) : null;
    } catch (e) {
        console.error('Error parsing booking info:', e);
    }
    
    const tooltipText = element.title || '';
    showTooltip(event, dateStr, tooltipText, bookingInfo);
}

function hideTooltip() {
    document.getElementById('tooltip')?.classList.remove('show');
}

// ============================================================================
// INITIALIZATION
// ============================================================================

document.addEventListener('DOMContentLoaded', async function() {
    try {
        const requiredElements = ['facilities-container'];
        const missingElements = requiredElements.filter(id => !document.getElementById(id));
        
        if (missingElements.length > 0) {
            console.error('Missing required elements:', missingElements);
            return;
        }
        
        initializeDateInputs();
        await loadLocations();  // ← Load locations FIRST
        loadFacilitiesData();   // ← Then load facilities
        initializeEventListeners();
        updateBookingTimeline();
        
    } catch (error) {
        console.error('Error during initialization:', error);
        showErrorState();
    }
});

function initializeDateInputs() {
    const customStartDate = document.getElementById('custom-start-date');
    const customEndDate = document.getElementById('custom-end-date');
    const currentDateSpan = document.getElementById('current-date');
    const earliestBookingSpan = document.getElementById('earliest-booking-date');
    
    const minDate = minBookingDate.toISOString().split('T')[0];
    customStartDate.min = minDate;
    customEndDate.min = minDate;
    customStartDate.value = minDate;
    
    const defaultEndDate = new Date(minBookingDate);
    defaultEndDate.setDate(minBookingDate.getDate() + 30);
    customEndDate.value = defaultEndDate.toISOString().split('T')[0];
    
    currentDateSpan.textContent = today.toLocaleDateString('en-US', { 
        year: 'numeric', month: 'long', day: 'numeric' 
    });
    earliestBookingSpan.textContent = minBookingDate.toLocaleDateString('en-US', { 
        year: 'numeric', month: 'long', day: 'numeric' 
    });
}

function initializeEventListeners() {
    const listeners = [
        { id: 'search-input', event: 'input', handler: debounce(() => {
            activeFilters.search = document.getElementById('search-input').value;
            updateActiveFilters();
            applyFilters();
        }, 300)},
        { id: 'capacity-filter', event: 'change', handler: function() {
            activeFilters.capacity = this.value;
            updateActiveFilters();
            applyFilters();
        }},
        { id: 'type-filter', event: 'change', handler: function() {
            activeFilters.type = this.value;
            updateActiveFilters();
            applyFilters();
        }},
        { id: 'availability-amount', event: 'change', handler: function() {
            activeFilters.minAvailability = this.value;
            updateActiveFilters();
            applyFilters();
        }},
        { id: 'time-filter', event: 'change', handler: function() {
            activeFilters.timeOfDay = this.value;
            updateActiveFilters();
            applyFilters();
        }},
        { id: 'custom-start-date', event: 'change', handler: function() {
            activeFilters.startDate = this.value;
            updateActiveFilters();
            applyFilters();
        }},
        { id: 'custom-end-date', event: 'change', handler: function() {
            activeFilters.endDate = this.value;
            updateActiveFilters();
            applyFilters();
        }},
        { id: 'sort-filter', event: 'change', handler: function() {
            currentSort = this.value;
            applyFilters();
        }},
        { id: 'show-calendar', event: 'change', handler: renderFacilities },
        { id: 'show-time-slots', event: 'change', handler: renderFacilities },
        { id: 'smart-suggestions', event: 'change', handler: function() {
            this.checked ? generateSmartSuggestions() : hideSuggestions();
        }}
    ];
    
    listeners.forEach(({ id, event, handler }) => {
        const element = document.getElementById(id);
        if (element) element.addEventListener(event, handler);
    });
}

// ============================================================================
// DATA LOADING & FACILITY PROCESSING
// ============================================================================

function loadFacilitiesData() {
    toggleLoadingState(true);
    
    fetch('/users/api/facilities-data')
        .then(response => {
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            return response.json();
        })
        .then(facilitiesData => {
            // Extract unique locations from facilities
            const locationMap = new Map();
            facilitiesData.forEach(facility => {
                if (!locationMap.has(facility.location)) {
                    locationMap.set(facility.location, {
                        address: facility.location,
                        shortName: facility.location.split(',')[0], // First part as short name
                        order: locationMap.size
                    });
                }
            });
            
            FACILITY_LOCATIONS = Object.fromEntries(locationMap);
            LOCATION_ORDER = Array.from(locationMap.keys());
            
            facilities = facilitiesData.map(enhanceFacilityWithRealAvailability);
            filteredFacilities = [...facilities];
            populateTypeFilter(); 
            generateSmartSuggestions();
            applyFilters();
            toggleLoadingState(false);
        })
        .catch(error => {
            console.error('Error loading facilities:', error);
            toggleLoadingState(false);
            showErrorState();
        });
}
function populateTypeFilter() {
    const typeFilter = document.getElementById('type-filter');
    const currentValue = typeFilter.value;
    
    // Get unique types from facilities
    const uniqueTypes = [...new Set(facilities.map(f => f.type))].sort();
    
    // Keep "All Types" option and rebuild the rest
    typeFilter.innerHTML = '<option value="">All Types</option>';
    
    uniqueTypes.forEach(type => {
        const option = document.createElement('option');
        option.value = type;
        option.textContent = TYPE_LABELS[type] || type.charAt(0).toUpperCase() + type.slice(1);
        typeFilter.appendChild(option);
    });
    
    // Restore previous selection if it still exists
    if (currentValue && uniqueTypes.includes(currentValue)) {
        typeFilter.value = currentValue;
    }
}
function enhanceFacilityWithRealAvailability(facility) {
    const availabilityData = facility.availability_data || {};
    const availableDates = availabilityData.available_dates || [];
    
    const nextAvailableDate = availableDates.length > 0 ? new Date(availableDates[0].date) : null;
    const daysUntilAvailable = nextAvailableDate ? 
        Math.ceil((nextAvailableDate - today) / (1000 * 60 * 60 * 24)) : null;
    
    let bookingUrgency = 'low';
    if (facility.total_available_days < 5) bookingUrgency = 'high';
    else if (facility.total_available_days < 15 || facility.occupancy_rate > 70) bookingUrgency = 'medium';
    
    return {
        ...facility,
        next_available_date: nextAvailableDate,
        days_until_available: daysUntilAvailable,
        availability_label: generateAvailabilityLabel(daysUntilAvailable, nextAvailableDate),
        booking_urgency: bookingUrgency,
        total_available_slots: facility.total_available_days || 0
    };
}

function generateAvailabilityLabel(daysUntilAvailable, nextAvailableDate) {
    if (daysUntilAvailable === null) return 'No upcoming availability';
    if (daysUntilAvailable <= 7) return `Available in ${daysUntilAvailable} days`;
    return `Next: ${nextAvailableDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric' })}`;
}

// ============================================================================
// FILTERING & SORTING
// ============================================================================

function applyFilters() {
    filteredFacilities = facilities.filter(facility => {
        const searchTerm = activeFilters.search?.toLowerCase() || '';
        const matchesSearch = !searchTerm || 
            facility.name.toLowerCase().includes(searchTerm) ||
            facility.description.toLowerCase().includes(searchTerm) ||
            facility.features.some(f => f.toLowerCase().includes(searchTerm)) ||
            facility.equipment_available.some(e => e.toLowerCase().includes(searchTerm));
        
        const minCapacity = parseInt(activeFilters.capacity) || 0;
        const matchesCapacity = facility.capacity >= minCapacity;
        
        const matchesType = !activeFilters.type || facility.type === activeFilters.type;
        
        const minAvailable = parseInt(activeFilters.minAvailability) || 0;
        const matchesAvailability = facility.total_available_slots >= minAvailable;
        
        const matchesDateRange = checkDateRangeMatch(facility);
        const matchesTimeOfDay = checkTimeOfDayMatch(facility);
        const matchesUrgency = !activeFilters.urgency || facility.booking_urgency === activeFilters.urgency;
        
        return matchesSearch && matchesCapacity && matchesType && 
               matchesAvailability && matchesDateRange && matchesTimeOfDay && matchesUrgency;
    });
    
    sortFacilities();
    document.getElementById('results-count').textContent = `Showing ${filteredFacilities.length} of ${facilities.length} facilities`;
    renderFacilities();
}

function sortFacilities() {
    filteredFacilities.sort((a, b) => {
        switch (currentSort) {
            case 'availability':
                if (a.days_until_available === null && b.days_until_available === null) return 0;
                if (a.days_until_available === null) return 1;
                if (b.days_until_available === null) return -1;
                return a.days_until_available !== b.days_until_available 
                    ? a.days_until_available - b.days_until_available
                    : b.total_available_slots - a.total_available_slots;
            case 'name':
                return a.name.localeCompare(b.name);
            case 'capacity':
                return b.capacity - a.capacity;
            case 'type':
                return a.type.localeCompare(b.type);
            case 'popularity':
                return b.total_available_slots - a.total_available_slots;
            default:
                return 0;
        }
    });
}

function checkDateRangeMatch(facility) {
    if (activeFilters.dateRange) {
        const now = new Date();
        let startDate, endDate;
        
        switch(activeFilters.dateRange) {
            case 'this-week':
                startDate = new Date(now);
                endDate = new Date(now);
                endDate.setDate(now.getDate() + 7);
                break;
            case 'next-week':
                startDate = new Date(now);
                startDate.setDate(now.getDate() + 7);
                endDate = new Date(now);
                endDate.setDate(now.getDate() + 14);
                break;
            case 'this-month':
                startDate = new Date(now);
                endDate = new Date(now.getFullYear(), now.getMonth() + 1, 0);
                break;
            case 'next-month':
                startDate = new Date(now.getFullYear(), now.getMonth() + 1, 1);
                endDate = new Date(now.getFullYear(), now.getMonth() + 2, 0);
                break;
        }
        
        if (startDate && endDate) {
            const availableDates = facility.availability_data?.available_dates || [];
            return availableDates.some(dateObj => {
                const date = new Date(dateObj.date);
                return date >= startDate && date <= endDate;
            });
        }
    }
    
    if (activeFilters.startDate || activeFilters.endDate) {
        const startDate = activeFilters.startDate ? new Date(activeFilters.startDate) : new Date(minBookingDate);
        const endDate = activeFilters.endDate ? new Date(activeFilters.endDate) : new Date('2025-12-31');
        
        const availableDates = facility.availability_data?.available_dates || [];
        return availableDates.some(dateObj => {
            const date = new Date(dateObj.date);
            return date >= startDate && date <= endDate;
        });
    }
    
    return true;
}

function checkTimeOfDayMatch(facility) {
    if (!activeFilters.timeOfDay) return true;
    
    const availableDates = facility.availability_data?.available_dates || [];
    return availableDates.some(dateObj => {
        return dateObj.time_slots?.some(slot => 
            slot.id === activeFilters.timeOfDay && slot.status === 'available'
        );
    });
}

// ============================================================================
// RENDER FUNCTIONS
// ============================================================================

function renderFacilities() {
    const container = document.getElementById('facilities-container');
    const showCalendar = document.getElementById('show-calendar').checked;
    const showTimeSlots = document.getElementById('show-time-slots').checked;
    
    if (filteredFacilities.length === 0) {
        container.innerHTML = `
            <div class="text-center py-12">
                <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No facilities match your criteria</h3>
                <p class="text-gray-500 mb-4">Try adjusting your search filters or date range</p>
                <button onclick="clearAllFilters()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    Clear All Filters
                </button>
            </div>
        `;
        return;
    }
    
    switch (currentView) {
        case 'grid':
            renderGridView(showCalendar, showTimeSlots);
            break;
        case 'list':
            renderListView(showCalendar, showTimeSlots);
            break;
        case 'calendar':
            renderCalendarView();
            break;
    }
    
    animateCalendarMarkers();
}

function renderGridView(showCalendar, showTimeSlots) {
    const container = document.getElementById('facilities-container');
    const locationGroups = groupFacilitiesByLocation(filteredFacilities);
    
    let html = '';
    
    Object.entries(locationGroups).forEach(([locationName, locationData]) => {
        const facilitiesCount = locationData.facilities.length;
        const availableFacilities = locationData.facilities.filter(f => f.days_until_available !== null).length;
        
        html += `
            <div class="location-group mb-8">
                <div class="location-header bg-white rounded-xl shadow-lg border border-gray-200 p-6 mb-4 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                                <h2 class="text-xl font-bold text-gray-900">${locationData.info.shortName}</h2>
                            </div>
                            <p class="text-sm text-gray-600 mb-3 leading-relaxed">${locationData.info.address}</p>
                            <div class="flex items-center space-x-6">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                    <span class="text-sm font-medium text-gray-700">${facilitiesCount} facilities</span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span class="text-sm font-medium text-green-600">${availableFacilities} available</span>
                                </div>
                            </div>
                        </div>
                        <div class="text-right ml-4">
                            <button 
                                onclick="toggleLocationGroup('${locationName.replace(/\s+/g, '-')}')"
                                class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium flex items-center transition-colors duration-200"
                                id="toggle-location-${locationName.replace(/\s+/g, '-')}"
                            >
                                <span class="toggle-text-location">Show</span>
                                <svg class="w-4 h-4 ml-2 transform transition-transform toggle-icon-location" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div id="location-${locationName.replace(/\s+/g, '-')}" class="location-facilities hidden">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 pl-4">
                        ${locationData.facilities.map(facility => createFacilityCard(facility, showCalendar, showTimeSlots)).join('')}
                    </div>
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
}

function renderListView(showCalendar, showTimeSlots) {
    const container = document.getElementById('facilities-container');
    container.innerHTML = `
        <div class="space-y-6">
            ${filteredFacilities.map(facility => createFacilityListItem(facility, showCalendar, showTimeSlots)).join('')}
        </div>
    `;
}

function renderCalendarView() {
    const container = document.getElementById('facilities-container');
    
    container.innerHTML = `
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold text-gray-900">Facility Availability Calendar</h2>
                <div class="flex items-center space-x-2">
                    <button onclick="previousMonth()" class="p-2 hover:bg-gray-100 rounded transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </button>
                    <span id="calendar-month-year" class="font-medium text-gray-900 min-w-40 text-center bg-gray-50 px-4 py-2 rounded">
                        ${new Date(currentCalendarYear, currentCalendarMonth).toLocaleDateString('en-US', { month: 'long', year: 'numeric' })}
                    </span>
                    <button onclick="nextMonth()" class="p-2 hover:bg-gray-100 rounded transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </button>
                </div>
            </div>
            
            <div class="availability-legend mb-6">
                <div class="text-sm font-medium text-gray-700 mb-2">Legend:</div>
                <div class="grid grid-cols-2 md:grid-cols-5 gap-2 text-sm">
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 rounded relative bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center">
                            <div class="status-marker available-marker"></div>
                        </div>
                        <span>Highly Available</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 rounded relative bg-gradient-to-br from-orange-400 to-orange-600 flex items-center justify-center">
                            <div class="status-marker limited-marker"></div>
                        </div>
                        <span>Limited Availability</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 rounded relative bg-gradient-to-br from-red-400 to-red-600 flex items-center justify-center">
                            <div class="status-marker booked-marker"></div>
                        </div>
                        <span>Fully Booked</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 rounded relative bg-gradient-to-br from-gray-500 to-gray-600 flex items-center justify-center">
                            <div class="status-marker blocked-marker"></div>
                        </div>
                        <span>Blocked/Unavailable</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 rounded bg-gray-300"></div>
                        <span>Past Date</span>
                    </div>
                </div>
            </div>
            
            ${createCalendar({ month: currentCalendarMonth, year: currentCalendarYear, showHeader: false })}
            
            <div id="selected-date-details" class="mt-6 p-4 bg-gray-50 rounded-lg hidden">
                <h3 class="font-medium text-gray-900 mb-3">Available Facilities for <span id="selected-date-display"></span></h3>
                <div id="selected-date-facilities" class="space-y-2"></div>
            </div>
        </div>
    `;
    
    animateCalendarMarkers();
}

// ============================================================================
// CARD CREATION
// ============================================================================

function createFacilityCard(facility, showCalendar, showTimeSlots) {
    return `
        <div class="facility-card bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-300 cursor-pointer" onclick="openFacilityModal(${facility.id})">
            <div class="relative">
                <img src="${facility.image_url || '/storage/facilities/default.jpg'}" alt="${facility.name}" class="w-full h-48 object-cover">
                <div class="absolute top-3 right-3">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        ${getTypeLabel(facility.type)}
                    </span>
                </div>
                <div class="absolute top-3 left-3">
                    ${getAvailabilityBadge(facility)}
                </div>
                ${facility.booking_urgency === 'high' ? `
                    <div class="absolute bottom-3 right-3">
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 border border-red-200">
                            🔥 Limited Availability
                        </span>
                    </div>
                ` : ''}
            </div>
            
            <div class="p-6">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-lg font-semibold text-gray-900 truncate">${facility.name}</h3>
                    <div class="flex items-center text-sm text-gray-500">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2m5.49-5.714a7.268 7.268 0 01-10.196 0M12 12l3-3M12 12l-3-3M12 12v9"></path>
                        </svg>
                        ${facility.capacity}
                    </div>
                </div>
                
                <p class="text-gray-600 text-sm mb-4 line-clamp-2">${facility.description}</p>
                
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Next Available:</span>
                        <span class="text-sm font-medium ${getAvailabilityTextColor(facility)}">${facility.availability_label}</span>
                    </div>
                    
                    <div class="space-y-1">
                        <div class="flex justify-between text-xs text-gray-500">
                            <span>Availability</span>
                            <span>${facility.total_available_slots} dates</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="availability-bar h-2 rounded-full" 
                                 style="width: ${Math.min((facility.total_available_slots / 30) * 100, 100)}%"></div>
                        </div>
                    </div>
                    
                    ${showCalendar ? createMiniCalendar(facility) : ''}
                    ${showTimeSlots ? createTimeSlotPreview(facility) : ''}
                </div>
                
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <div class="flex flex-wrap gap-1">
                        ${facility.features.slice(0, 3).map(feature => `
                            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-gray-100 text-gray-700">
                                ${feature}
                            </span>
                        `).join('')}
                        ${facility.features.length > 3 ? `
                            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-blue-50 text-blue-700">
                                +${facility.features.length - 3} more
                            </span>
                        ` : ''}
                    </div>
                </div>
            </div>
        </div>
    `;
}

function createFacilityListItem(facility, showCalendar, showTimeSlots) {
    return `
        <div class="facility-card bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-300 cursor-pointer" onclick="openFacilityModal(${facility.id})">
            <div class="md:flex">
                <div class="md:w-1/3">
                    <div class="relative h-48 md:h-full">
                        <img src="${facility.image_url || '/storage/facilities/default.jpg'}" alt="${facility.name}" class="w-full h-full object-cover">
                        <div class="absolute top-3 left-3">${getAvailabilityBadge(facility)}</div>
                    </div>
                </div>
                
                <div class="md:w-2/3 p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <div class="flex items-center space-x-2 mb-1">
                                <h3 class="text-xl font-semibold text-gray-900">${facility.name}</h3>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    ${getTypeLabel(facility.type)}
                                </span>
                            </div>
                            <p class="text-gray-600 mb-2">${facility.description}</p>
                        </div>
                        
                        <div class="text-right">
                            <div class="text-sm text-gray-500 mb-1">Next Available:</div>
                            <div class="text-sm font-medium ${getAvailabilityTextColor(facility)}">${facility.availability_label}</div>
                            <div class="text-xs text-gray-500 mt-1">${facility.total_available_slots} total dates</div>
                        </div>
                    </div>
                    
                    ${showCalendar || showTimeSlots ? `
                        <div class="grid grid-cols-1 ${showCalendar && showTimeSlots ? 'md:grid-cols-2' : ''} gap-4 mb-4">
                            ${showCalendar ? `<div>${createMiniCalendar(facility)}</div>` : ''}
                            ${showTimeSlots ? `<div>${createTimeSlotPreview(facility)}</div>` : ''}
                        </div>
                    ` : ''}
                </div>
            </div>
        </div>
    `;
}

function createMiniCalendar(facility) {
    const next60Days = [];
    const startDate = new Date(minBookingDate);
    
    for (let i = 0; i < 60; i++) {
        const currentDate = new Date(startDate);
        currentDate.setDate(startDate.getDate() + i);
        next60Days.push(currentDate);
    }
    
    const daysByMonth = {};
    next60Days.forEach(date => {
        const monthKey = date.getFullYear() + '-' + (date.getMonth() + 1);
        const monthName = date.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
        
        if (!daysByMonth[monthKey]) {
            daysByMonth[monthKey] = { name: monthName, days: [] };
        }
        daysByMonth[monthKey].days.push(date);
    });
    
    const calendarId = `mini-calendar-${facility.id}`;
    
    let html = `
        <div class="mini-calendar">
            <div class="flex items-center justify-between mb-2">
                <div class="text-xs font-medium text-gray-700">Availability Overview</div>
                <button 
                    onclick="toggleMiniCalendar('${calendarId}', event)" 
                    class="text-xs text-blue-600 hover:text-blue-800 font-medium flex items-center z-10 relative"
                    id="toggle-${calendarId}"
                >
                    <span class="toggle-text">Show Calendar</span>
                    <svg class="w-3 h-3 ml-1 transform transition-transform toggle-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
            </div>
            
            <div id="${calendarId}" class="calendar-content hidden">
                <div class="availability-legend mb-2 text-xs">
                    <div class="flex flex-wrap gap-2">
                        <div class="flex items-center gap-1">
                            <div class="w-3 h-3 bg-green-500 rounded-sm"></div>
                            <span>Available</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <div class="w-3 h-3 bg-orange-500 rounded-sm"></div>
                            <span>Limited</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <div class="w-3 h-3 bg-red-500 rounded-sm"></div>
                            <span>Booked</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <div class="w-3 h-3 bg-gray-600 rounded-sm"></div>
                            <span>Blocked</span>
                        </div>
                    </div>
                </div>
                
                ${Object.entries(daysByMonth).map(([monthKey, monthData], idx) => `
                    <div class="month-section ${idx > 0 ? 'mt-4 border-t border-gray-200 pt-4' : ''}">
                        <div class="text-xs font-semibold text-gray-600 mb-2 bg-gray-50 px-2 py-1 rounded">
                            ${monthData.name}
                        </div>
                        <div class="availability-heatmap">
                            ${monthData.days.map(date => {
                                const dateStr = formatDateString(date.getFullYear(), date.getMonth(), date.getDate());
                                const { classes, statusMarker, tooltipText } = getDayClasses(dateStr, date, facility);
                                
                                return `
                                    <div class="${classes} text-xs" 
                                        onclick="event.stopPropagation(); openFacilityModal(${facility.id}, '${dateStr}')"
                                        data-date="${dateStr}"
                                        data-booking-info='${JSON.stringify(getBookingInfoForDate(facility, dateStr) || {})}'
                                        onmouseenter="showTooltipFromElement(event, this)"
                                        onmouseleave="hideTooltip()"
                                        title="${date.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' })}">
                                        <span class="day-number">${date.getDate()}</span>
                                        ${statusMarker}
                                    </div>
                                `;
                            }).join('')}
                        </div>
                    </div>
                `).join('')}
            </div>
        </div>
    `;
    
    return html;
}

function createTimeSlotPreview(facility) {
    const nextAvailable = facility.availability_data?.available_dates?.[0];
    if (!nextAvailable?.time_slots) {
        return `
            <div>
                <div class="text-xs font-medium text-gray-700 mb-2">No available time slots</div>
                <div class="text-xs text-gray-500">Check calendar for availability</div>
            </div>
        `;
    }
    
    return `
        <div>
            <div class="text-xs font-medium text-gray-700 mb-2">Next Available: ${nextAvailable.formatted}</div>
            <div class="time-slot-preview">
                ${nextAvailable.time_slots.map(slot => `
                    <div class="time-slot ${slot.status}" title="${slot.time} - ${slot.status}">
                        ${slot.label.charAt(0)}
                    </div>
                `).join('')}
            </div>
        </div>
    `;
}

function getAvailabilityBadge(facility) {
    const urgencyColors = {
        high: 'bg-red-100 text-red-800 border-red-200',
        medium: 'bg-orange-100 text-orange-800 border-orange-200',
        low: 'bg-green-100 text-green-800 border-green-200',
        none: 'bg-gray-100 text-gray-800 border-gray-200'
    };
    
    const color = urgencyColors[facility.booking_urgency] || urgencyColors.none;
    
    if (facility.days_until_available === null) {
        return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${color}">Unavailable</span>`;
    }
    
    if (facility.days_until_available <= 7) {
        return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 availability-pulse">Available Soon</span>`;
    }
    
    return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${color}">${facility.total_available_slots} dates</span>`;
}

function getAvailabilityTextColor(facility) {
    if (facility.days_until_available === null) return 'text-gray-500';
    if (facility.days_until_available <= 7) return 'text-green-600';
    if (facility.days_until_available <= 14) return 'text-orange-600';
    return 'text-blue-600';
}

// ============================================================================
// MODAL FUNCTIONS
// ============================================================================

function openFacilityModal(facilityId, selectedDate = null) {
    const facility = facilities.find(f => f.id === facilityId);
    if (!facility) return;
    
    const modal = document.getElementById('facility-modal');
    const content = document.getElementById('facility-details-content');
    
    content.innerHTML = createFacilityModalContent(facility, selectedDate);
    modal.classList.remove('hidden');
    
    if (selectedDate) selectModalDate(facilityId, selectedDate);
}

function createFacilityModalContent(facility, selectedDate) {
    const currentMonth = selectedDate ? new Date(selectedDate).getMonth() : new Date().getMonth();
    const currentYear = selectedDate ? new Date(selectedDate).getFullYear() : new Date().getFullYear();
    
    return `
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1">
                <img src="${facility.image_url}" alt="${facility.name}" class="w-full h-64 object-cover rounded-lg mb-4">
                
                <div class="space-y-4">
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-2">${facility.name}</h4>
                        <p class="text-gray-600 text-sm">${facility.description}</p>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-500">Type:</span>
                            <div class="font-medium">${getTypeLabel(facility.type)}</div>
                        </div>
                        <div>
                            <span class="text-gray-500">Capacity:</span>
                            <div class="font-medium">${facility.capacity} people</div>
                        </div>
                    </div>
                    
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-4">
                        <h5 class="font-semibold text-gray-900 mb-2">Availability Summary</h5>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Total Available:</span>
                                <span class="font-medium">${facility.availability_data?.available_dates?.length || 0} dates</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Next Available:</span>
                                <span class="font-medium text-green-600">${facility.availability_label}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="lg:col-span-2">
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-semibold text-gray-900">Select Available Date</h4>
                        <div class="flex items-center space-x-2">
                            <button onclick="previousModalMonth(${facility.id})" class="p-1 hover:bg-gray-200 rounded">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>
                            <span id="modal-month-year" class="text-sm font-medium min-w-32 text-center">
                                ${new Date(currentYear, currentMonth).toLocaleDateString('en-US', { month: 'long', year: 'numeric' })}
                            </span>
                            <button onclick="nextModalMonth(${facility.id})" class="p-1 hover:bg-gray-200 rounded">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <div id="modal-calendar-grid" data-facility-id="${facility.id}" data-month="${currentMonth}" data-year="${currentYear}">
                        ${createCalendar({ facility, month: currentMonth, year: currentYear, selectedDate, isModal: true, isCompact: true })}
                    </div>
                </div>
                
                <div id="modal-selected-date" class="mt-4 ${selectedDate ? '' : 'hidden'}">
                    <div class="bg-white rounded-lg border border-gray-200 p-4">
                        <h5 class="font-semibold text-gray-900 mb-3">
                            Selected Date: <span id="modal-selected-date-display" class="text-blue-600"></span>
                        </h5>
                        <div id="modal-time-slots" class="space-y-2"></div>
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <button onclick="proceedToBooking(${facility.id})" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                Proceed to Booking
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
}

function selectModalDate(facilityId, dateStr) {
    const facility = facilities.find(f => f.id === facilityId);
    if (!facility) return;
    
    document.querySelectorAll('#modal-calendar-grid .calendar-day').forEach(day => {
        day.classList.remove('selected');
    });
    
    const selectedDayElement = document.querySelector(`#modal-calendar-grid [data-date="${dateStr}"]`);
    if (selectedDayElement) selectedDayElement.classList.add('selected');
    
    const selectedDate = new Date(dateStr + 'T00:00:00');
    document.getElementById('modal-selected-date-display').textContent = selectedDate.toLocaleDateString('en-US', { 
        weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' 
    });
    
    document.getElementById('modal-time-slots').innerHTML = createTimeSlotSelection(facility, dateStr);
    document.getElementById('modal-selected-date').classList.remove('hidden');
    
    window.selectedModalDate = dateStr;
}

function createTimeSlotSelection(facility, dateStr) {
    const dateAvailability = facility.availability_data?.available_dates?.find(d => d.date === dateStr);
    
    if (!dateAvailability?.time_slots) {
        return '<p class="text-gray-500">No time slots available for this date.</p>';
    }
    
    return `
        <div class="space-y-2">
            ${dateAvailability.time_slots.map(slot => `
                <label class="flex items-center justify-between p-3 rounded-lg border ${slot.status === 'available' ? 'border-gray-200 hover:border-blue-300 cursor-pointer' : 'border-gray-100 bg-gray-50 cursor-not-allowed'}">
                    <div class="flex items-center">
                        <input type="radio" name="time-slot" value="${slot.id}" ${slot.status !== 'available' ? 'disabled' : ''} class="mr-3">
                        <div>
                            <div class="font-medium ${slot.status === 'available' ? 'text-gray-900' : 'text-gray-400'}">${slot.label}</div>
                            <div class="text-sm ${slot.status === 'available' ? 'text-gray-500' : 'text-gray-400'}">${slot.time}</div>
                        </div>
                    </div>
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium ${slot.status === 'available' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                        ${slot.status === 'available' ? 'Available' : 'Booked'}
                    </span>
                </label>
            `).join('')}
        </div>
    `;
}

function previousModalMonth(facilityId) {
    const calendarGrid = document.getElementById('modal-calendar-grid');
    let month = parseInt(calendarGrid.dataset.month);
    let year = parseInt(calendarGrid.dataset.year);
    
    month--;
    if (month < 0) {
        month = 11;
        year--;
    }
    
    updateModalCalendar(facilityId, month, year);
}

function nextModalMonth(facilityId) {
    const calendarGrid = document.getElementById('modal-calendar-grid');
    let month = parseInt(calendarGrid.dataset.month);
    let year = parseInt(calendarGrid.dataset.year);
    
    month++;
    if (month > 11) {
        month = 0;
        year++;
    }
    
    updateModalCalendar(facilityId, month, year);
}

function updateModalCalendar(facilityId, month, year) {
    const facility = facilities.find(f => f.id === facilityId);
    if (!facility) return;
    
    const calendarGrid = document.getElementById('modal-calendar-grid');
    const monthYearDisplay = document.getElementById('modal-month-year');
    
    calendarGrid.dataset.month = month;
    calendarGrid.dataset.year = year;
    
    monthYearDisplay.textContent = new Date(year, month).toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
    calendarGrid.innerHTML = createCalendar({ facility, month, year, isModal: true, isCompact: true });
}

function closeFacilityModal() {
    document.getElementById('facility-modal').classList.add('hidden');
}

function proceedToBooking(facilityId) {
    const selectedTimeSlot = document.querySelector('input[name="time-slot"]:checked');
    const selectedDate = window.selectedModalDate;
    
    if (!selectedDate) {
        alert('Please select a date');
        return;
    }
    
    if (!selectedTimeSlot) {
        alert('Please select a time slot');
        return;
    }
    
    console.log('Proceeding to booking:', { facilityId, date: selectedDate, timeSlot: selectedTimeSlot.value });
    
    alert(`Proceeding to book facility for ${new Date(selectedDate).toLocaleDateString()} during ${selectedTimeSlot.value} slot.\n\nThis would typically redirect to the booking form.`);
}
// ============================================================================
// HELPER FUNCTIONS
// ============================================================================

function groupFacilitiesByLocation(facilities) {
    const locationGroups = {};
    
    // Initialize location groups from dynamic locations
    LOCATION_ORDER.forEach(locationKey => {
        if (FACILITY_LOCATIONS[locationKey]) {
            locationGroups[locationKey] = {
                info: FACILITY_LOCATIONS[locationKey],
                facilities: []
            };
        }
    });
    
    // Assign facilities to locations based on their actual location field
    facilities.forEach(facility => {
        let assigned = false;
        
        // Try to match by exact address or name
        for (const [locationKey, locationInfo] of Object.entries(FACILITY_LOCATIONS)) {
            if (facility.location === locationInfo.address || 
                facility.location.includes(locationInfo.shortName) ||
                facility.location.includes(locationKey)) {
                
                if (!locationGroups[locationKey]) {
                    locationGroups[locationKey] = {
                        info: locationInfo,
                        facilities: []
                    };
                }
                locationGroups[locationKey].facilities.push(facility);
                assigned = true;
                break;
            }
        }
        
        // If no match found, put in "Other Locations"
        if (!assigned) {
            if (!locationGroups['Other Locations']) {
                locationGroups['Other Locations'] = {
                    info: {
                        shortName: 'Other',
                        address: 'Various Locations',
                        order: 999
                    },
                    facilities: []
                };
            }
            locationGroups['Other Locations'].facilities.push(facility);
        }
    });
    
    // Return only groups with facilities
    const orderedGroups = {};
    Object.entries(locationGroups)
        .filter(([_, data]) => data.facilities.length > 0)
        .forEach(([name, data]) => {
            orderedGroups[name] = data;
        });
    
    return orderedGroups;
}

function toggleLocationGroup(locationKey) {
    const locationDiv = document.getElementById(`location-${locationKey}`);
    const toggleButton = document.getElementById(`toggle-location-${locationKey}`);
    const toggleText = toggleButton.querySelector('.toggle-text-location');
    const toggleIcon = toggleButton.querySelector('.toggle-icon-location');
    
    if (locationDiv.classList.contains('hidden')) {
        locationDiv.classList.remove('hidden');
        toggleText.textContent = 'Hide';
        toggleIcon.style.transform = 'rotate(180deg)';
    } else {
        locationDiv.classList.add('hidden');
        toggleText.textContent = 'Show';
        toggleIcon.style.transform = 'rotate(0deg)';
    }
}

function toggleMiniCalendar(calendarId, event) {
    if (event) {
        event.stopPropagation();
        event.preventDefault();
    }
    
    const calendar = document.getElementById(calendarId);
    const toggleButton = document.getElementById(`toggle-${calendarId}`);
    
    if (!calendar || !toggleButton) return;
    
    const toggleText = toggleButton.querySelector('.toggle-text');
    const toggleIcon = toggleButton.querySelector('.toggle-icon');
    
    if (calendar.classList.contains('hidden')) {
        calendar.classList.remove('hidden');
        toggleText.textContent = 'Hide Calendar';
        toggleIcon.style.transform = 'rotate(180deg)';
    } else {
        calendar.classList.add('hidden');
        toggleText.textContent = 'Show Calendar';
        toggleIcon.style.transform = 'rotate(0deg)';
    }
}

function animateCalendarMarkers() {
    setTimeout(() => {
        const markers = document.querySelectorAll('.status-marker');
        markers.forEach((marker, index) => {
            setTimeout(() => {
                marker.classList.add('animate');
                setTimeout(() => marker.classList.remove('animate'), 3000);
            }, index * 100);
        });
    }, 500);
}

// ============================================================================
// CALENDAR NAVIGATION
// ============================================================================

function previousMonth() {
    currentCalendarMonth--;
    if (currentCalendarMonth < 0) {
        currentCalendarMonth = 11;
        currentCalendarYear--;
    }
    renderCalendarView();
}

function nextMonth() {
    currentCalendarMonth++;
    if (currentCalendarMonth > 11) {
        currentCalendarMonth = 0;
        currentCalendarYear++;
    }
    renderCalendarView();
}

function selectCalendarDate(dateStr) {
    document.querySelectorAll('.calendar-day.selected').forEach(day => {
        day.classList.remove('selected');
    });
    
    document.querySelector(`[data-date="${dateStr}"]`)?.classList.add('selected');
    showDateDetails(dateStr);
    selectedDate = dateStr;
}

function showDateDetails(dateStr) {
    const detailsContainer = document.getElementById('selected-date-details');
    const dateDisplay = document.getElementById('selected-date-display');
    const facilitiesContainer = document.getElementById('selected-date-facilities');
    
    const date = new Date(dateStr + 'T00:00:00');
    dateDisplay.textContent = date.toLocaleDateString('en-US', { 
        weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' 
    });
    
    const availableFacilities = filteredFacilities.filter(facility => {
        const bookingInfo = getBookingInfoForDate(facility, dateStr);
        return !bookingInfo.isBooked && facility.availability_data?.available_dates?.some(d => d.date === dateStr);
    });
    
    const bookedFacilities = filteredFacilities.filter(facility => {
        return getBookingInfoForDate(facility, dateStr).isBooked;
    }).map(facility => {
        const bookingInfo = getBookingInfoForDate(facility, dateStr);
        return { facility, ...bookingInfo };
    });
    
    let contentHTML = '';
    
    if (bookedFacilities.length > 0) {
        contentHTML += `
            <div class="mb-4">
                <h4 class="font-medium text-red-700 mb-2">Booked Facilities (${bookedFacilities.length})</h4>
                ${bookedFacilities.map(item => `
                    <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg border border-red-200 mb-2">
                        <div class="flex items-center space-x-3">
                            <img src="${item.facility.image_url}" alt="${item.facility.name}" class="w-12 h-12 rounded-lg object-cover">
                            <div>
                                <h5 class="font-medium text-gray-900">${item.facility.name}</h5>
                                <div class="text-sm text-red-600 font-medium">${item.eventName}</div>
                                ${item.requestedBy ? `<div class="text-xs text-gray-500">Requested by: ${item.requestedBy}</div>` : ''}
                            </div>
                        </div>
                        <div class="text-sm font-medium text-red-600">Booked</div>
                    </div>
                `).join('')}
            </div>
        `;
    }
    
    if (availableFacilities.length > 0) {
        contentHTML += `
            <div>
                <h4 class="font-medium text-green-700 mb-2">Available Facilities (${availableFacilities.length})</h4>
                ${availableFacilities.map(facility => {
                    const dateData = facility.availability_data.available_dates.find(d => d.date === dateStr);
                    return `
                        <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-gray-200 hover:border-green-300 cursor-pointer mb-2" 
                             onclick="openFacilityModal(${facility.id}, '${dateStr}')">
                            <div class="flex items-center space-x-3">
                                <img src="${facility.image_url}" alt="${facility.name}" class="w-12 h-12 rounded-lg object-cover">
                                <div>
                                    <h5 class="font-medium text-gray-900">${facility.name}</h5>
                                    <div class="text-sm text-gray-500">${getTypeLabel(facility.type)} • ${facility.capacity} capacity</div>
                                </div>
                            </div>
                            <div class="text-sm font-medium text-green-600">${dateData.time_slots?.length || 0} time slots</div>
                        </div>
                    `;
                }).join('')}
            </div>
        `;
    }
    
    if (!contentHTML) {
        contentHTML = '<div class="text-gray-500 text-center py-4">No facilities have information available for this date</div>';
    }
    
    facilitiesContainer.innerHTML = contentHTML;
    detailsContainer.classList.remove('hidden');
}

// ============================================================================
// FILTER FUNCTIONS
// ============================================================================

function updateActiveFilters() {
    const container = document.getElementById('active-filters');
    const chipsContainer = document.getElementById('filter-chips');
    
    chipsContainer.innerHTML = '';
    let hasActiveFilters = false;
    
    Object.entries(activeFilters).forEach(([key, value]) => {
        if (value && value !== '') {
            hasActiveFilters = true;
            chipsContainer.appendChild(createFilterChip(key, value));
        }
    });
    
    container.classList.toggle('hidden', !hasActiveFilters);
}

function createFilterChip(key, value) {
    const chip = document.createElement('span');
    chip.className = 'filter-chip';
    
    const labels = {
        search: `Search: "${value}"`,
        capacity: `Min ${value} people`,
        type: getTypeLabel(value),
        dateRange: getDateRangeLabel(value),
        minAvailability: `${value}+ available dates`,
        timeOfDay: `${value.charAt(0).toUpperCase() + value.slice(1)} slots`,
        startDate: `From ${new Date(value).toLocaleDateString()}`,
        endDate: `Until ${new Date(value).toLocaleDateString()}`,
        urgency: 'Limited availability only'
    };
    
    chip.innerHTML = `
        ${labels[key] || `${key}: ${value}`}
        <span class="remove-filter" onclick="removeFilter('${key}')">&times;</span>
    `;
    
    return chip;
}

function getDateRangeLabel(range) {
    const labels = {
        'this-week': 'Available this week',
        'next-week': 'Available next week',
        'this-month': 'Available this month',
        'next-month': 'Available next month'
    };
    return labels[range] || range;
}

function removeFilter(key) {
    delete activeFilters[key];
    
    const fieldMappings = {
        search: 'search-input',
        capacity: 'capacity-filter',
        type: 'type-filter',
        minAvailability: 'availability-amount',
        timeOfDay: 'time-filter',
        startDate: 'custom-start-date',
        endDate: 'custom-end-date'
    };
    
    const fieldId = fieldMappings[key];
    if (fieldId) document.getElementById(fieldId).value = '';
    
    if (key === 'dateRange') {
        document.querySelectorAll('.quick-date-button').forEach(btn => {
            btn.classList.remove('active');
        });
    }
    
    updateActiveFilters();
    applyFilters();
}

function clearAllFilters() {
    activeFilters = {};
    
    document.getElementById('search-input').value = '';
    document.getElementById('capacity-filter').value = '';
    document.getElementById('type-filter').value = '';
    document.getElementById('availability-amount').value = '';
    document.getElementById('time-filter').value = '';
    document.getElementById('custom-start-date').value = minBookingDate.toISOString().split('T')[0];
    
    const defaultEndDate = new Date(minBookingDate);
    defaultEndDate.setDate(minBookingDate.getDate() + 30);
    document.getElementById('custom-end-date').value = defaultEndDate.toISOString().split('T')[0];
    
    document.querySelectorAll('.quick-date-button').forEach(btn => {
        btn.classList.remove('active');
    });
    
    currentSort = 'availability';
    document.getElementById('sort-filter').value = 'availability';
    
    updateActiveFilters();
    applyFilters();
}

function setQuickFilter(period) {
    document.querySelectorAll('.quick-date-button').forEach(btn => {
        btn.classList.remove('active');
    });
    
    event.target.classList.add('active');
    activeFilters.dateRange = period;
    updateActiveFilters();
    applyFilters();
}

function setView(viewType) {
    currentView = viewType;
    
    document.querySelectorAll('[id$="-view"]').forEach(btn => {
        btn.className = 'px-3 py-1 border border-gray-300 text-gray-700 rounded text-sm';
    });
    document.getElementById(`${viewType}-view`).className = 'px-3 py-1 bg-blue-600 text-white rounded text-sm';
    
    renderFacilities();
}

// ============================================================================
// SMART SUGGESTIONS
// ============================================================================

function generateSmartSuggestions() {
    const suggestions = [];
    
    const immediatelyAvailable = facilities.filter(f => 
        f.days_until_available !== null && f.days_until_available <= 7
    );
    
    if (immediatelyAvailable.length > 0) {
        suggestions.push({
            type: 'immediate',
            title: 'Quick Booking Available',
            message: `${immediatelyAvailable.length} facilities available within 7 days`,
            facilities: immediatelyAvailable.slice(0, 3)
        });
    }
    
    const popularFacilities = facilities.filter(f => 
        f.booking_urgency === 'high' && f.total_available_slots > 0
    );
    
    if (popularFacilities.length > 0) {
        suggestions.push({
            type: 'urgent',
            title: 'Book Soon - Limited Availability',
            message: 'These popular facilities have limited dates remaining',
            facilities: popularFacilities.slice(0, 3)
        });
    }
    
    displaySmartSuggestions(suggestions);
}

function displaySmartSuggestions(suggestions) {
    const panel = document.getElementById('smart-suggestions-panel');
    const content = document.getElementById('suggestions-content');
    
    if (!suggestions.length || !document.getElementById('smart-suggestions').checked) {
        panel.classList.add('hidden');
        return;
    }
    
    content.innerHTML = suggestions.map(suggestion => `
        <div class="bg-white bg-opacity-70 rounded-lg p-4 border border-purple-200">
            <h4 class="font-medium text-purple-900">${suggestion.title}</h4>
            <p class="text-sm text-purple-700">${suggestion.message}</p>
            <div class="flex flex-wrap gap-2 mt-3">
                ${suggestion.facilities.map(facility => `
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800 cursor-pointer hover:bg-purple-200" onclick="openFacilityModal(${facility.id})">
                        ${facility.name}
                    </span>
                `).join('')}
            </div>
        </div>
    `).join('');
    
    panel.classList.remove('hidden');
}

function hideSuggestions() {
    document.getElementById('smart-suggestions-panel').classList.add('hidden');
}

function updateBookingTimeline() {
    const daysUntilBooking = Math.ceil((minBookingDate - today) / (1000 * 60 * 60 * 24));
    if (daysUntilBooking > 7) {
        document.getElementById('earliest-booking-date').textContent = `In ${daysUntilBooking} days`;
    }
}

function showErrorState() {
    const container = document.getElementById('facilities-container');
    if (!container) return;
    
    container.innerHTML = `
        <div class="text-center py-12">
            <div class="mx-auto w-24 h-24 bg-red-100 rounded-full flex items-center justify-center mb-4">
                <svg class="w-12 h-12 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Error Loading Facilities</h3>
            <p class="text-gray-500 mb-4">Unable to load facilities and availability data. Please try refreshing the page.</p>
            <button onclick="loadFacilitiesData()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Try Again
            </button>
        </div>
    `;
}
</script>
</body>
</html>

@endsection