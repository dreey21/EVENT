<?php if (isset($component)) { $__componentOriginal91fdd17964e43374ae18c674f95cdaa3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal91fdd17964e43374ae18c674f95cdaa3 = $attributes; } ?>
<?php $component = App\View\Components\AdminLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>School Event Management Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        .calendar-day:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .event-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin: 1px;
        }
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 1px;
        }
        .stat-card {
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .severity-critical { border-left: 4px solid #dc2626; }
        .severity-severe { border-left: 4px solid #ea580c; }
        .severity-high { border-left: 4px solid #f59e0b; }
        .severity-moderate { border-left: 4px solid #eab308; }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Page Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between py-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Event Calendar Dashboard</h1>
                    <p class="text-gray-600 mt-2">Manage your school facilities and events</p>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="text-sm text-gray-500" id="last-updated">Loading...</span>
                    <button onclick="refreshData()" class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Refresh
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Quick Stats Row -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
            <!-- Total Bookings -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 stat-card">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-xs text-gray-600">Total Bookings</p>
                        <p class="text-lg font-bold text-gray-900" id="stat-total">0</p>
                    </div>
                </div>
            </div>

            <!-- Pending Requests -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 stat-card cursor-pointer" onclick="filterBookings('pending')">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-xs text-gray-600">Pending</p>
                        <p class="text-lg font-bold text-gray-900" id="stat-pending">0</p>
                    </div>
                </div>
            </div>

            <!-- Approved -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 stat-card cursor-pointer" onclick="filterBookings('approved')">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-xs text-gray-600">Approved</p>
                        <p class="text-lg font-bold text-gray-900" id="stat-approved">0</p>
                    </div>
                </div>
            </div>

            <!-- Conflicts -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 stat-card cursor-pointer" onclick="filterBookings('conflicts')">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-xs text-gray-600">Conflicts</p>
                        <p class="text-lg font-bold text-gray-900" id="stat-conflicts">0</p>
                    </div>
                </div>
            </div>

            <!-- Today's Events -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 stat-card">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-xs text-gray-600">Today</p>
                        <p class="text-lg font-bold text-gray-900" id="stat-today">0</p>
                    </div>
                </div>
            </div>

            <!-- Overdue Requirements -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 stat-card cursor-pointer" onclick="filterBookings('overdue')">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-xs text-gray-600">Overdue</p>
                        <p class="text-lg font-bold text-gray-900" id="stat-overdue">0</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Trend Analysis Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Bookings Over Time -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h2 class="text-lg font-semibold text-gray-900">Booking Trends</h2>
                    <p class="text-sm text-gray-500 mt-1">Monthly booking statistics</p>
                </div>
                <div class="p-6">
                    <canvas id="bookingTrendsChart" height="300"></canvas>
                </div>
            </div>

            <!-- Popular Facilities -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h2 class="text-lg font-semibold text-gray-900">Popular Facilities</h2>
                    <p class="text-sm text-gray-500 mt-1">Most booked facilities this month</p>
                </div>
                <div class="p-6">
                    <canvas id="facilityUsageChart" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- Calendar and Alerts Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <!-- Calendar Heatmap -->
            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">Facility Utilization Heatmap</h2>
                            <p class="text-sm text-gray-500 mt-1" id="calendar-subtitle">Booking density</p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <button onclick="navigateCalendar(-1)" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>
                            <span class="text-sm font-medium text-gray-900 min-w-32 text-center" id="calendar-month-year">Loading...</span>
                            <button onclick="navigateCalendar(1)" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                            <button onclick="resetCalendarToToday()" class="ml-2 px-3 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                Today
                            </button>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div id="calendar-container">
                        <div class="calendar-grid mb-2">
                            <div class="text-center py-2 text-sm font-medium text-gray-500">Sun</div>
                            <div class="text-center py-2 text-sm font-medium text-gray-500">Mon</div>
                            <div class="text-center py-2 text-sm font-medium text-gray-500">Tue</div>
                            <div class="text-center py-2 text-sm font-medium text-gray-500">Wed</div>
                            <div class="text-center py-2 text-sm font-medium text-gray-500">Thu</div>
                            <div class="text-center py-2 text-sm font-medium text-gray-500">Fri</div>
                            <div class="text-center py-2 text-sm font-medium text-gray-500">Sat</div>
                        </div>
                        <div id="calendar-grid" class="calendar-grid"></div>
                    </div>
                    <div class="flex items-center justify-center mt-4 space-x-4 text-sm">
                        <span class="text-gray-600">Less</span>
                        <div class="flex space-x-1">
                            <div class="w-6 h-6 bg-green-100 rounded"></div>
                            <div class="w-6 h-6 bg-green-300 rounded"></div>
                            <div class="w-6 h-6 bg-green-500 rounded"></div>
                            <div class="w-6 h-6 bg-green-700 rounded"></div>
                        </div>
                        <span class="text-gray-600">More</span>
                    </div>
                </div>
            </div>

            <!-- Today's Events & Alerts -->
            <div class="space-y-6">
                <!-- Conflict Alerts -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                    <div class="px-4 py-3 border-b border-gray-100 bg-red-50">
                        <h3 class="text-sm font-semibold text-red-900 flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                            Conflict Alerts
                        </h3>
                    </div>
                    <div class="p-4">
                        <div id="conflict-alerts" class="space-y-2">
                            <p class="text-sm text-gray-500 text-center py-4">Loading...</p>
                        </div>
                    </div>
                </div>

                <!-- Overdue Requirements Tracker -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                    <div class="px-4 py-3 border-b border-gray-100 bg-orange-50">
                        <h3 class="text-sm font-semibold text-orange-900 flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Overdue Post-Event Requirements
                        </h3>
                    </div>
                    <div class="p-4">
                        <div id="overdue-requirements" class="space-y-2">
                            <p class="text-sm text-gray-500 text-center py-4">Loading...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- AI Dashboard Summary -->
        <?php echo $__env->make('components.ai-dashboard-summary', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <div class="mb-8"></div>

        <!-- Recent Booking Requests -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Recent Booking Requests</h3>
                    <a href="/admin/bookings" class="text-sm text-red-600 hover:text-red-700 font-medium">View All →</a>
                </div>
            </div>
            <div class="p-6">
                <div id="recent-bookings" class="space-y-4">
                    <p class="text-sm text-gray-500 text-center py-4">Loading...</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom Alert Modal -->
    <div id="customAlertModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full transform transition-all">
            <div class="p-6">
                <div class="flex items-center justify-center w-12 h-12 mx-auto bg-blue-100 rounded-full mb-4">
                    <svg id="alertIcon" class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 id="alertTitle" class="text-lg font-semibold text-gray-900 text-center mb-2">
                    Alert Title
                </h3>
                <p id="alertMessage" class="text-sm text-gray-600 text-center mb-6">
                    Alert message goes here
                </p>
                <div class="flex justify-center">
                    <button onclick="closeCustomAlert()" class="px-6 py-2.5 bg-gradient-to-r from-red-600 to-red-700 text-white text-sm font-medium rounded-lg hover:from-red-700 hover:to-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all">
                        OK
                    </button>
                </div>
            </div>
        </div>
    </div>
    <script>
        let bookingTrendsChart = null;
        let facilityUsageChart = null;
        let currentCalendarMonth = new Date().getMonth();
        let currentCalendarYear = new Date().getFullYear();

        document.addEventListener('DOMContentLoaded', function() {
            loadDashboardData();
            updateLastUpdated();
            setInterval(updateLastUpdated, 60000);
        });

        function updateLastUpdated() {
            const now = new Date();
            const timeString = now.toLocaleString('en-US', { 
                month: 'short', 
                day: 'numeric', 
                year: 'numeric',
                hour: '2-digit', 
                minute: '2-digit'
            });
            document.getElementById('last-updated').textContent = `Last updated: ${timeString}`;
        }

        async function loadDashboardData() {
            try {
                const statsResponse = await fetch('/admin/bookings/api/dashboard-stats', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                const statsData = await statsResponse.json();
                
                if (statsData.success) {
                    updateStats(statsData.stats);
                }

                await loadTrendCharts();
                await loadCalendarHeatmap();
                await loadConflictAlerts();
                await loadOverdueRequirements();
                await loadRecentBookings();

            } catch (error) {
                console.error('Error loading dashboard data:', error);
            }
        }
        
        function updateStats(stats) {
            document.getElementById('stat-total').textContent = stats.total || 0;
            document.getElementById('stat-pending').textContent = stats.pending || 0;
            document.getElementById('stat-approved').textContent = stats.approved || 0;
            document.getElementById('stat-conflicts').textContent = stats.conflicts || 0;
            document.getElementById('stat-today').textContent = stats.today || 0;
            document.getElementById('stat-overdue').textContent = stats.overdue || 0;
        }
        function showCustomAlert(title, message, type = 'info') {
            const modal = document.getElementById('customAlertModal');
            const titleEl = document.getElementById('alertTitle');
            const messageEl = document.getElementById('alertMessage');
            const icon = document.getElementById('alertIcon');
            const iconContainer = icon.parentElement;
            
            // Set content
            titleEl.textContent = title;
            messageEl.textContent = message;
            
            // Set icon and colors based on type
            const types = {
                info: {
                    icon: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
                    bgColor: 'bg-blue-100',
                    iconColor: 'text-blue-600'
                },
                success: {
                    icon: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
                    bgColor: 'bg-green-100',
                    iconColor: 'text-green-600'
                },
                warning: {
                    icon: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>',
                    bgColor: 'bg-yellow-100',
                    iconColor: 'text-yellow-600'
                },
                error: {
                    icon: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
                    bgColor: 'bg-red-100',
                    iconColor: 'text-red-600'
                }
            };
            
            const selectedType = types[type] || types.info;
            
            // Update icon
            icon.innerHTML = selectedType.icon;
            
            // Update colors
            iconContainer.className = `flex items-center justify-center w-12 h-12 mx-auto rounded-full mb-4 ${selectedType.bgColor}`;
            icon.className = `w-6 h-6 ${selectedType.iconColor}`;
            
            // Show modal with animation
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.querySelector('.bg-white').classList.add('scale-100');
            }, 10);
        }

        function closeCustomAlert() {
            const modal = document.getElementById('customAlertModal');
            modal.querySelector('.bg-white').classList.remove('scale-100');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 200);
        }

        // Close on outside click
        document.getElementById('customAlertModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeCustomAlert();
            }
        });

        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeCustomAlert();
            }
        });
        async function loadCalendarHeatmap() {
            try {
                const response = await fetch('/admin/bookings?format=json', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                const data = await response.json();
                
                if (data.success) {
                    generateCalendarHeatmap(data.bookings.data);
                }
            } catch (error) {
                console.error('Error loading calendar heatmap:', error);
            }
        }

        function generateCalendarHeatmap(bookings) {
            const calendarGrid = document.getElementById('calendar-grid');
            const today = new Date();
            const daysInMonth = new Date(currentCalendarYear, currentCalendarMonth + 1, 0).getDate();
            const firstDayOfMonth = new Date(currentCalendarYear, currentCalendarMonth, 1).getDay();
            
            const monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
                              'July', 'August', 'September', 'October', 'November', 'December'];
            document.getElementById('calendar-month-year').textContent = 
                `${monthNames[currentCalendarMonth]} ${currentCalendarYear}`;
            document.getElementById('calendar-subtitle').textContent = 
                `Booking density for ${monthNames[currentCalendarMonth]} ${currentCalendarYear}`;

            const bookingCounts = {};
            bookings.forEach(booking => {
                const date = new Date(booking.event_date);
                if (date.getMonth() === currentCalendarMonth && date.getFullYear() === currentCalendarYear) {
                    const day = date.getDate();
                    bookingCounts[day] = (bookingCounts[day] || 0) + 1;
                }
            });

            const maxCount = Math.max(...Object.values(bookingCounts), 1);
            calendarGrid.innerHTML = '';

            for (let i = 0; i < firstDayOfMonth; i++) {
                const emptyDay = document.createElement('div');
                emptyDay.className = 'h-16 bg-gray-50';
                calendarGrid.appendChild(emptyDay);
            }

            for (let day = 1; day <= daysInMonth; day++) {
                const count = bookingCounts[day] || 0;
                const intensity = count === 0 ? 0 : Math.ceil((count / maxCount) * 4);
                const colors = ['bg-white', 'bg-green-100', 'bg-green-300', 'bg-green-500', 'bg-green-700'];
                
                const isToday = day === today.getDate() && 
                               currentCalendarMonth === today.getMonth() && 
                               currentCalendarYear === today.getFullYear();
                
                const dayElement = document.createElement('div');
                dayElement.className = `h-16 ${colors[intensity]} border ${isToday ? 'border-red-500 border-2' : 'border-gray-200'} calendar-day cursor-pointer transition-all duration-200 flex flex-col items-center justify-center`;
                dayElement.onclick = () => viewDayBookings(day, currentCalendarMonth, currentCalendarYear);
                
                const dayNumber = document.createElement('div');
                dayNumber.className = `text-sm font-medium ${isToday ? 'text-red-600' : 'text-gray-900'}`;
                dayNumber.textContent = day;
                
                const bookingCount = document.createElement('div');
                bookingCount.className = 'text-xs text-gray-600 mt-1';
                bookingCount.textContent = count > 0 ? `${count} booking${count > 1 ? 's' : ''}` : '';
                
                dayElement.appendChild(dayNumber);
                dayElement.appendChild(bookingCount);
                calendarGrid.appendChild(dayElement);
            }
        }

        function navigateCalendar(direction) {
            currentCalendarMonth += direction;
            
            if (currentCalendarMonth > 11) {
                currentCalendarMonth = 0;
                currentCalendarYear++;
            } else if (currentCalendarMonth < 0) {
                currentCalendarMonth = 11;
                currentCalendarYear--;
            }
            
            loadCalendarHeatmap();
        }

        function resetCalendarToToday() {
            const today = new Date();
            currentCalendarMonth = today.getMonth();
            currentCalendarYear = today.getFullYear();
            loadCalendarHeatmap();
        }

        
async function loadConflictAlerts() {
    try {
        const response = await fetch('/admin/bookings?status=pending&conflicts_only=1', {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        const data = await response.json();
        
        const container = document.getElementById('conflict-alerts');
        
        if (data.success && data.bookings && data.bookings.length > 0) {
            container.innerHTML = data.bookings.slice(0, 5).map(booking => `
                <div class="p-3 bg-red-50 rounded-lg border border-red-200">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <p class="text-sm font-medium text-red-900">${escapeHtml(booking.event_name)}</p>
                            <p class="text-xs text-red-700 mt-1">${escapeHtml(booking.facility_name)} - ${booking.event_date_formatted}</p>
                        </div>
                        <a href="/admin/bookings/${booking.id}" class="text-xs text-red-600 hover:text-red-800 font-medium">View</a>
                    </div>
                </div>
            `).join('');
        } else {
            container.innerHTML = '<p class="text-sm text-gray-500 text-center py-4">No conflicts detected</p>';
        }
    } catch (error) {
        console.error('Error loading conflict alerts:', error);
        document.getElementById('conflict-alerts').innerHTML = '<p class="text-sm text-red-500 text-center py-4">Error loading conflicts</p>';
    }
}

       async function loadOverdueRequirements() {
    try {
        const response = await fetch('/admin/bookings?post_event_status=overdue', {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        const data = await response.json();
        
        const container = document.getElementById('overdue-requirements');
        
        if (data.success && data.bookings && data.bookings.length > 0) {
            container.innerHTML = data.bookings.slice(0, 5).map(booking => {
                const daysOverdue = booking.days_overdue || 0;
                const severity = daysOverdue >= 30 ? 'critical' : daysOverdue >= 14 ? 'severe' : daysOverdue >= 7 ? 'high' : 'moderate';
                
                return `
                    <div class="p-3 bg-orange-50 rounded-lg border border-orange-200 severity-${severity}">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-orange-900">${escapeHtml(booking.event_name)}</p>
                                <p class="text-xs text-orange-700 mt-1">${daysOverdue} days overdue</p>
                                <p class="text-xs text-orange-600 mt-1">${escapeHtml(booking.requested_by)}</p>
                            </div>
                            <a href="/admin/bookings?view=${booking.id}" class="text-xs text-orange-600 hover:text-orange-800 font-medium">Review</a>
                        </div>
                    </div>
                `;
            }).join('');
        } else {
            container.innerHTML = '<p class="text-sm text-gray-500 text-center py-4">All requirements up to date</p>';
        }
    } catch (error) {
        console.error('Error loading overdue requirements:', error);
        document.getElementById('overdue-requirements').innerHTML = '<p class="text-sm text-red-500 text-center py-4">Error loading requirements</p>';
    }
}

        async function loadTrendCharts() {
            try {
                const response = await fetch('/admin/bookings?format=json&include_trends=1', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                const data = await response.json();
                
                if (data.success) {
                    generateBookingTrendsChart(data.bookings.data);
                    generateFacilityUsageChart(data.bookings.data);
                }
            } catch (error) {
                console.error('Error loading trend charts:', error);
            }
        }

        function generateBookingTrendsChart(bookings) {
            const ctx = document.getElementById('bookingTrendsChart').getContext('2d');
            
            const monthlyData = {};
            const last6Months = [];
            for (let i = 5; i >= 0; i--) {
                const d = new Date();
                d.setMonth(d.getMonth() - i);
                const key = `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}`;
                monthlyData[key] = { pending: 0, approved: 0, denied: 0, cancelled: 0 };
                last6Months.push(d.toLocaleString('default', { month: 'short' }));
            }

            bookings.forEach(booking => {
                const date = new Date(booking.created_at);
                const key = `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}`;
                if (monthlyData[key]) {
                    monthlyData[key][booking.status] = (monthlyData[key][booking.status] || 0) + 1;
                }
            });

            const datasets = [
                {
                    label: 'Approved',
                    data: Object.values(monthlyData).map(d => d.approved),
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Pending',
                    data: Object.values(monthlyData).map(d => d.pending),
                    borderColor: '#f59e0b',
                    backgroundColor: 'rgba(245, 158, 11, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Denied',
                    data: Object.values(monthlyData).map(d => d.denied),
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    tension: 0.4
                }
            ];

            if (bookingTrendsChart) {
                bookingTrendsChart.destroy();
            }

            bookingTrendsChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: last6Months,
                    datasets: datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        }

        function generateFacilityUsageChart(bookings) {
            const ctx = document.getElementById('facilityUsageChart').getContext('2d');
            
            const facilityCounts = {};
            bookings.forEach(booking => {
                if (booking.facility) {
                    const name = booking.facility.name;
                    facilityCounts[name] = (facilityCounts[name] || 0) + 1;
                }
            });

            const sorted = Object.entries(facilityCounts)
                .sort((a, b) => b[1] - a[1])
                .slice(0, 10);

            if (facilityUsageChart) {
                facilityUsageChart.destroy();
            }

            facilityUsageChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: sorted.map(([name]) => name),
                    datasets: [{
                        label: 'Bookings',
                        data: sorted.map(([, count]) => count),
                        backgroundColor: [
                            '#ef4444', '#f59e0b', '#10b981', '#3b82f6', '#8b5cf6',
                            '#ec4899', '#14b8a6', '#f97316', '#06b6d4', '#84cc16'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        }

        async function loadRecentBookings() {
            try {
                const response = await fetch('/admin/bookings/api/recent-requests', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                const data = await response.json();
                
                const container = document.getElementById('recent-bookings');
                
                if (data.success && data.requests.length > 0) {
                    container.innerHTML = data.requests.map(booking => {
                        const statusColors = {
                            pending: 'bg-yellow-100 text-yellow-800',
                            approved: 'bg-green-100 text-green-800',
                            denied: 'bg-red-100 text-red-800',
                            cancelled: 'bg-gray-100 text-gray-800'
                        };

                        return `
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="text-sm font-semibold text-gray-900">${escapeHtml(booking.event_name)}</h4>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium ${statusColors[booking.status]}">
                                            ${booking.status}
                                        </span>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2 text-xs text-gray-600">
                                        <div><span class="font-medium">Facility:</span> ${escapeHtml(booking.facility.name)}</div>
                                        <div><span class="font-medium">Date:</span> ${formatDate(booking.event_date)}</div>
                                        <div><span class="font-medium">By:</span> ${escapeHtml(booking.requested_by)}</div>
                                        <div><span class="font-medium">Attendees:</span> ${booking.expected_attendees}</div>
                                    </div>
                                    ${booking.has_conflicts ? '<span class="inline-flex items-center text-xs text-red-600 mt-2"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg> Has conflicts</span>' : ''}
                                </div>
                                <a href="/admin/bookings?view=${booking.id}" class="ml-4 px-3 py-2 text-sm font-medium text-red-600 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors">
                                    View Details
                                </a>
                            </div>
                        `;
                    }).join('');
                } else {
                    container.innerHTML = '<p class="text-sm text-gray-500 text-center py-4">No recent booking requests</p>';
                }
            } catch (error) {
                console.error('Error loading recent bookings:', error);
                document.getElementById('recent-bookings').innerHTML = '<p class="text-sm text-red-500 text-center py-4">Error loading bookings</p>';
            }
        }

        function viewDayBookings(day, month, year) {
            const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
            window.location.href = `/admin/bookings?event_date=${dateStr}`;
        }

        function filterBookings(type) {
            const filters = {
                pending: '/admin/bookings?status=pending',
                approved: '/admin/bookings?status=approved',
                conflicts: '/admin/bookings?conflicts_only=1',
                overdue: '/admin/bookings?date_range=overdue_requirements'
            };
            
            if (filters[type]) {
                window.location.href = filters[type];
            }
        }

        async function refreshData() {
            const button = event.target.closest('button');
            const svg = button.querySelector('svg');
            svg.classList.add('animate-spin');
            
            await loadDashboardData();
            
            svg.classList.remove('animate-spin');
            updateLastUpdated();
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', { 
                month: 'short', 
                day: 'numeric', 
                year: 'numeric' 
            });
        }
    </script>
</body>
</html>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal91fdd17964e43374ae18c674f95cdaa3)): ?>
<?php $attributes = $__attributesOriginal91fdd17964e43374ae18c674f95cdaa3; ?>
<?php unset($__attributesOriginal91fdd17964e43374ae18c674f95cdaa3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal91fdd17964e43374ae18c674f95cdaa3)): ?>
<?php $component = $__componentOriginal91fdd17964e43374ae18c674f95cdaa3; ?>
<?php unset($__componentOriginal91fdd17964e43374ae18c674f95cdaa3); ?>
<?php endif; ?><?php /**PATH C:\Users\Innotech\Desktop\Event\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>