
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
    <title>Reports & Assistance - Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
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
        #reply-comments-list > div {
            transition: all 0.2s ease;
            cursor: pointer;
        }

        #reply-comments-list > div:hover {
            border-color: #3b82f6;
            background-color: #eff6ff;
        }

        #reply-comments-list > div.ring-2 {
            border-color: #3b82f6;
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
        .action-button {
            padding: 6px 12px;
            font-size: 13px;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.15s ease;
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
                    <h1 class="text-2xl font-bold text-gray-900">Reports & Assistance</h1>
                    <p class="text-sm text-gray-600 mt-1"><?php echo e($approvedBookings->total()); ?> approved bookings</p>
                </div>
                <div class="flex items-center space-x-3">
                    <button onclick="toggleFilters()" class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                        </svg>
                        Filters
                    </button>
                    <?php if(!Auth::user()->isViewer()): ?>
                    <button onclick="exportReports()" class="inline-flex items-center px-3 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Export
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Bar -->
    <div class="bg-white border-b">
        <div class="max-w-full mx-auto px-6">
            <div class="flex overflow-x-auto py-3 space-x-6">
                <div class="flex items-center space-x-2 flex-shrink-0">
                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                    <span class="text-sm text-gray-600">Approved</span>
                    <span class="font-semibold text-green-600"><?php echo e($stats['approved'] ?? 0); ?></span>
                </div>
                <div class="flex items-center space-x-2 flex-shrink-0">
                    <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                    <span class="text-sm text-gray-600">Pending OSAS</span>
                    <span class="font-semibold text-blue-600"><?php echo e($stats['pending_osas'] ?? 0); ?></span>
                </div>
                <div class="flex items-center space-x-2 flex-shrink-0">
                    <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                    <span class="text-sm text-gray-600">Sent to Faculty</span>
                    <span class="font-semibold text-purple-600"><?php echo e($stats['sent_to_faculty'] ?? 0); ?></span>
                </div>
                <div class="flex items-center space-x-2 flex-shrink-0">
                    <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                    <span class="text-sm text-gray-600">Upcoming Events</span>
                    <span class="font-semibold text-orange-600"><?php echo e($stats['upcoming'] ?? 0); ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-full mx-auto px-6 py-6">
        <!-- Filters Panel -->
        <div id="filter-panel" class="filter-panel bg-white rounded-lg shadow-sm border mb-6">
            <div class="p-6">
                <form id="filter-form" method="GET" action="<?php echo e(route('admin.reports')); ?>">
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Assistance Status</label>
                            <select name="assistance_status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                                <option value="">All Status</option>
                                <option value="none" <?php echo e(request('assistance_status') === 'none' ? 'selected' : ''); ?>>No Assistance</option>
                                <option value="osas_requested" <?php echo e(request('assistance_status') === 'osas_requested' ? 'selected' : ''); ?>>OSAS Requested</option>
                                <option value="faculty_sent" <?php echo e(request('assistance_status') === 'faculty_sent' ? 'selected' : ''); ?>>Sent to Faculty</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date Range</label>
                            <select name="date_range" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                                <option value="">All Dates</option>
                                <option value="today" <?php echo e(request('date_range') === 'today' ? 'selected' : ''); ?>>Today</option>
                                <option value="this_week" <?php echo e(request('date_range') === 'this_week' ? 'selected' : ''); ?>>This Week</option>
                                <option value="this_month" <?php echo e(request('date_range') === 'this_month' ? 'selected' : ''); ?>>This Month</option>
                                <option value="upcoming" <?php echo e(request('date_range') === 'upcoming' ? 'selected' : ''); ?>>Upcoming</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Facility</label>
                            <select name="facility_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                                <option value="">All Facilities</option>
                                <?php $__currentLoopData = $facilities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $facility): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($facility->id); ?>" <?php echo e(request('facility_id') == $facility->id ? 'selected' : ''); ?>>
                                        <?php echo e($facility->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                            <select name="department" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                                <option value="">All Departments</option>
                                <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($department); ?>" <?php echo e(request('department') == $department ? 'selected' : ''); ?>>
                                        <?php echo e($department); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Sort By</label>
                            <select name="sort" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                                <option value="event_date" <?php echo e(request('sort', 'event_date') === 'event_date' ? 'selected' : ''); ?>>Event Date</option>
                                <option value="approved_at" <?php echo e(request('sort') === 'approved_at' ? 'selected' : ''); ?>>Approval Date</option>
                                <option value="created_at" <?php echo e(request('sort') === 'created_at' ? 'selected' : ''); ?>>Date Submitted</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                            <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search by event, requester..." 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                        <div class="flex items-end space-x-4">
                            <button type="button" onclick="resetFilters()" class="text-sm text-blue-600 hover:text-blue-800">
                                Reset
                            </button>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">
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
                        <th style="min-width: 250px;">Event Name</th>
                        <th style="min-width: 150px;">Requester</th>
                        <th style="min-width: 130px;">Department</th>
                        <th style="min-width: 150px;">Facility</th>
                        <th style="min-width: 110px;">Event Date</th>
                        <th style="min-width: 120px;">Time</th>
                        <th style="min-width: 100px;">Status</th>
                        <th style="min-width: 100px;">Approved</th>
                        <th style="min-width: 250px;">Actions</th>
                    </tr>
                </thead>
                <tbody id="reports-tbody">
                    <?php $__empty_1 = true; $__currentLoopData = $approvedBookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $eventDate = \Carbon\Carbon::parse($booking->event_date);
                            $statusConfig = [
                                'approved' => ['bg-green-100 text-green-800', 'Approved'],
                            ];
                            $statusStyle = $statusConfig[$booking->status][0] ?? 'bg-gray-100 text-gray-800';
                            $statusText = $statusConfig[$booking->status][1] ?? ucfirst($booking->status);
                        ?>

                        <tr>
                            <td><span class="font-mono text-xs text-gray-500">BK-<?php echo e(str_pad($booking->id, 4, '0', STR_PAD_LEFT)); ?></span></td>
                            <td>
                                <div class="font-medium text-gray-900"><?php echo e($booking->event_name); ?></div>
                                <div class="flex flex-wrap gap-1 mt-1">
                                    <?php if($booking->osas_assistance_requested): ?>
                                        <span class="tag bg-blue-100 text-blue-800">
                                            <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            OSAS Requested
                                        </span>
                                    <?php endif; ?>
                                    <?php if($booking->sent_to_faculty): ?>
                                        <span class="tag bg-purple-100 text-purple-800">
                                            <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                            </svg>
                                            Sent to Faculty
                                        </span>
                                    <?php endif; ?>
                                    <?php if($booking->classroom_number): ?>
                                        <span class="tag bg-indigo-100 text-indigo-800">Room <?php echo e($booking->classroom_number); ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td><?php echo e($booking->requested_by); ?></td>
                            <td><span class="tag bg-blue-100 text-blue-800"><?php echo e($booking->department); ?></span></td>
                            <td><?php echo e($booking->facility->name ?? 'N/A'); ?></td>
                            <td><?php echo e($eventDate->format('M j, Y')); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($booking->start_time)->format('g:i A')); ?> - <?php echo e(\Carbon\Carbon::parse($booking->end_time)->format('g:i A')); ?></td>
                            <td><span class="status-badge <?php echo e($statusStyle); ?>"><?php echo e($statusText); ?></span></td>
                            <td class="text-xs text-gray-500"><?php echo e($booking->approved_at ? $booking->approved_at->format('M j, H:i') : 'N/A'); ?></td>
                            <td>
                                <div class="flex items-center space-x-2">
                                    <button onclick="showBookingDetails(<?php echo e($booking->id); ?>)" 
                                            class="action-button bg-blue-600 text-white hover:bg-blue-700"
                                            title="View Details">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </button>
                                    
                                    <?php if(!Auth::user()->isViewer()): ?>
                                        <?php if(!$booking->osas_assistance_requested): ?>
                                            <button onclick="showOsasModal(<?php echo e($booking->id); ?>)" 
                                                    class="action-button bg-blue-600 text-white hover:bg-blue-700"
                                                    title="Request OSAS Assistance">
                                                <svg class="w-4 h-4 mr-1 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                                </svg>
                                                OSAS
                                            </button>
                                        <?php else: ?>
                                            <span class="action-button bg-gray-100 text-gray-500 cursor-not-allowed" title="OSAS Assistance Already Requested">
                                                <svg class="w-4 h-4 mr-1 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                                OSAS Sent
                                            </span>
                                        <?php endif; ?>
                                        
                                        <?php if(!$booking->sent_to_faculty): ?>
                                            <button onclick="showFacultyModal(<?php echo e($booking->id); ?>)" 
                                                    class="action-button bg-purple-600 text-white hover:bg-purple-700"
                                                    title="Send to Faculty">
                                                <svg class="w-4 h-4 mr-1 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                                </svg>
                                                Faculty
                                            </button>
                                        <?php else: ?>
                                            <span class="action-button bg-gray-100 text-gray-500 cursor-not-allowed" title="Already Sent to Faculty">
                                                <svg class="w-4 h-4 mr-1 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                                Faculty Sent
                                            </span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="10" class="text-center py-12">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No approved bookings found</h3>
                                <p class="mt-1 text-sm text-gray-500">No approved booking requests match your current filters.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if($approvedBookings->hasPages()): ?>
            <div class="mt-6 flex items-center justify-between">
                <div class="text-sm text-gray-600">
                    Showing <?php echo e($approvedBookings->firstItem()); ?>-<?php echo e($approvedBookings->lastItem()); ?> of <?php echo e($approvedBookings->total()); ?> bookings
                </div>
                <div class="flex items-center space-x-2">
                    <?php echo e($approvedBookings->appends(request()->query())->links()); ?>

                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- OSAS Assistance Modal -->
    <div id="osas-modal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4" onclick="closeOsasModal()">
            <div class="bg-white rounded-xl shadow-2xl max-w-md w-full fade-in" onclick="event.stopPropagation()">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Request OSAS Assistance</h3>
                        <button onclick="closeOsasModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <p class="text-gray-600 mb-4">Send this booking to OSAS for additional assistance?</p>
                    <form id="osas-form" onsubmit="handleOsasRequest(event)">
                        <input type="hidden" id="osas-booking-id">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Notes (Optional)</label>
                            <textarea id="osas-notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Add any notes for OSAS..."></textarea>
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="closeOsasModal()" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancel</button>
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Send to OSAS</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Faculty Modal -->
    <div id="faculty-modal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4" onclick="closeFacultyModal()">
            <div class="bg-white rounded-xl shadow-2xl max-w-md w-full fade-in" onclick="event.stopPropagation()">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Send to Faculty</h3>
                        <button onclick="closeFacultyModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <p class="text-gray-600 mb-4">Send this booking information to faculty members?</p>
                    <form id="faculty-form" onsubmit="handleFacultyRequest(event)">
                        <input type="hidden" id="faculty-booking-id">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Notes (Optional)</label>
                            <textarea id="faculty-notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500" placeholder="Add any notes for faculty..."></textarea>
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="closeFacultyModal()" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancel</button>
                            <button type="submit" class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">Send to Faculty</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Reply to OSAS Modal -->
    <div id="osas-reply-modal" class="fixed inset-0 z-[60] hidden">
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4" onclick="closeOsasReplyModal()">
            <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full fade-in max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
                <div class="sticky top-0 bg-white border-b z-10">
                    <div class="flex items-center justify-between px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">Reply to OSAS</h3>
                        <button onclick="closeOsasReplyModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="p-6">
                    <!-- Event Info -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                        <h4 class="font-semibold text-blue-900 mb-2" id="osas-reply-event-name"></h4>
                        <div class="text-sm text-blue-800" id="osas-reply-event-details"></div>
                    </div>

                    <!-- Original Request to OSAS -->
                    <div class="mb-4" id="osas-reply-notes-section">
                        <!-- Notes will be loaded here -->
                    </div>

                    <!-- Admin Reply Form -->
                    <form id="osas-reply-form" onsubmit="handleOsasReply(event)">
                        <input type="hidden" id="osas-reply-booking-id">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Your Response (from Event Management):</label>
                            <textarea id="osas-reply-message" 
                                    rows="4" 
                                    required
                                    maxlength="1000"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" 
                                    placeholder="Type your response from Event Management to OSAS..."></textarea>
                            <p class="mt-1 text-xs text-gray-500">Max 1000 characters • This message will be sent to OSAS</p>
                        </div>

                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="closeOsasReplyModal()" class="px-4 py-2 text-gray-600 hover:text-gray-800">
                                Cancel
                            </button>
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                Send to OSAS
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Details Modal (reuse from bookings) -->
    <div id="details-modal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4" onclick="closeDetailsModal()">
            <div class="bg-white rounded-xl shadow-2xl max-w-4xl w-full fade-in max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
                <div class="sticky top-0 bg-white border-b z-10">
                    <div class="flex items-center justify-between px-6 py-4">
                        <h3 class="text-xl font-semibold text-gray-900">Booking Details</h3>
                        <button onclick="closeDetailsModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                        </div>
                </div>
                <div id="booking-details-content" class="p-6">
                    <div class="flex justify-center py-12">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Reply to Faculty Comment Modal -->
    <div id="reply-modal" class="fixed inset-0 z-[60] hidden">
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4" onclick="closeReplyModal()">
            <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full fade-in max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
                <div class="sticky top-0 bg-white border-b z-10">
                    <div class="flex items-center justify-between px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">Reply to Faculty Comments</h3>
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

                    <!-- Existing Faculty Comments -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Faculty Comments:</label>
                        <div id="reply-comments-list" class="space-y-2 max-h-60 overflow-y-auto">
                            <!-- Comments will be loaded here -->
                        </div>
                    </div>

                    <!-- Admin Reply Form -->
                    <form id="reply-form" onsubmit="handleAdminReply(event)">
                        <input type="hidden" id="reply-booking-id">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Your Response:</label>
                            <textarea id="reply-message" 
                                    rows="4" 
                                    required
                                    maxlength="1000"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" 
                                    placeholder="Type your response to the faculty comments..."></textarea>
                            <p class="mt-1 text-xs text-gray-500">Max 1000 characters</p>
                        </div>

                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="closeReplyModal()" class="px-4 py-2 text-gray-600 hover:text-gray-800">
                                Cancel
                            </button>
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                Send Reply
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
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

    function showBookingDetails(bookingId) {
        document.getElementById('details-modal').classList.remove('hidden');
        document.getElementById('booking-details-content').innerHTML = '<div class="flex justify-center py-12"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div></div>';

        fetch(`/admin/bookings/${bookingId}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderBookingDetails(data.booking, data.conflicts, data.files, data.post_event_status);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('booking-details-content').innerHTML = '<div class="text-center py-12 text-red-600">Error loading details</div>';
        });
    }

    function renderBookingDetails(booking, conflicts, files, postEventStatus) {
    // Define isViewer at the start of the function
    const isViewer = <?php echo e(Auth::user()->isViewer() ? 'true' : 'false'); ?>;
    
    const statusColors = {
        approved: 'bg-green-100 text-green-800',
    };

    const statusStyle = statusColors[booking.status] || 'bg-gray-100 text-gray-800';
    const statusText = booking.status ? booking.status.charAt(0).toUpperCase() + booking.status.slice(1) : 'Unknown';

    let facultyComments = [];
    if (booking.faculty_comments) {
        try {
            if (Array.isArray(booking.faculty_comments)) {
                facultyComments = booking.faculty_comments;
            } else if (typeof booking.faculty_comments === 'string') {
                facultyComments = JSON.parse(booking.faculty_comments);
            }
        } catch (e) {
            console.error('Error parsing faculty comments:', e);
            facultyComments = [];
        }
    }
    
    // Parse OSAS admin replies 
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

    console.log('Event Management Replies:', eventManagementReplies);
    console.log('OSAS Replies:', osasReplies);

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

    const detailsHTML = `
        <div class="space-y-6">
            <!-- Header Section with Facility Image -->
            <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg p-6 text-white">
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
                        <div class="text-sm opacity-90 mb-1">Booking ID: BK-${String(booking.id).padStart(4, '0')}</div>
                        <h3 class="text-2xl font-bold mb-2">${escapeHtml(booking.event_name || 'Untitled Event')}</h3>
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
                            <span class="status-badge ${statusStyle}">${statusText}</span>
                            ${booking.osas_assistance_requested ? `
                                <span class="px-3 py-1 bg-white/20 rounded-full text-sm backdrop-blur-sm">
                                    OSAS Requested
                                </span>
                            ` : ''}
                            ${booking.sent_to_faculty ? `
                                <span class="px-3 py-1 bg-white/20 rounded-full text-sm backdrop-blur-sm">
                                    Sent to Faculty
                                </span>
                            ` : ''}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Event Information -->
            <div class="bg-white border rounded-lg p-5">
                <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                        <svg class="w-5 h-5 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        Equipment & Requirements
                    </h4>
                    ${equipment.length > 0 ? `
                        <div class="mb-4">
                            <label class="block text-xs font-medium text-gray-500 mb-2">Requested Equipment</label>
                            <div class="flex flex-wrap gap-2">
                                ${equipment.map(item => `
                                    <span class="px-3 py-1 bg-amber-100 text-amber-800 rounded-full text-sm">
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

            <!-- Communication with OSAS -->
            ${booking.osas_notes || eventManagementReplies.length > 0 || osasReplies.length > 0 ? `
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-2 border-blue-300 rounded-lg p-5">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-lg font-semibold text-blue-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                        </svg>
                        Communication with OSAS
                    </h4>
                    ${!isViewer && booking.osas_assistance_requested ? `
                        <button onclick="showOsasReplyModal(${booking.id}, '${escapeHtml(booking.event_name)}', '${formatDate(booking.event_date)}', '${formatTime(booking.start_time)}')" 
                                class="px-3 py-1 bg-blue-600 text-white rounded-lg text-xs hover:bg-blue-700 shadow-md">
                            <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                            </svg>
                            Reply to OSAS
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
                        
                        ${(() => {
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

            ${booking.faculty_notes ? `
                <div class="bg-white border rounded-lg p-5">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                        </svg>
                        Notes to Faculty
                    </h4>
                    <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                        <p class="text-sm text-gray-700 whitespace-pre-wrap">${escapeHtml(booking.faculty_notes)}</p>
                    </div>
                </div>
            ` : ''}

            ${booking.admin_notes ? `
                <div class="bg-white border rounded-lg p-5">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                        </svg>
                        Admin Notes
                    </h4>
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <p class="text-sm text-gray-700 whitespace-pre-wrap">${escapeHtml(booking.admin_notes)}</p>
                    </div>
                </div>
            ` : ''}

            <!-- Faculty Comments -->
            ${facultyComments.length > 0 ? `
                <div class="bg-gradient-to-r from-purple-50 to-pink-50 border-2 border-purple-300 rounded-lg p-5">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-lg font-semibold text-purple-900 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Faculty Comments
                        </h4>
                        ${!isViewer ? `
                            <button onclick="showReplyModal(${booking.id}, '${escapeHtml(booking.event_name)}', '${formatDate(booking.event_date)}', '${formatTime(booking.start_time)}', ${JSON.stringify(facultyComments).replace(/"/g, '&quot;')})" 
                                    class="px-3 py-1 bg-purple-600 text-white rounded-lg text-xs hover:bg-purple-700 shadow-md">
                                <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                                </svg>
                                Reply to Faculty
                            </button>
                        ` : ''}
                    </div>
                    
                    <div class="space-y-3">
                        ${facultyComments.map((comment, commentIndex) => `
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
                                        <p class="text-xs text-gray-600 mt-0.5">Comment ${facultyComments.length > 1 ? '#' + (commentIndex + 1) : ''}</p>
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
                    <!-- Request Submitted -->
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
                    
                    <!-- Approved -->
                    ${booking.approved_at ? `
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-3 flex-1">
                                <div class="text-sm font-medium text-gray-900">Booking Approved</div>
                                <div class="text-xs text-gray-500">${formatDateTime(booking.approved_at)}</div>
                            </div>
                        </div>
                    ` : ''}
                    
                    <!-- OSAS Requested -->
                    ${booking.osas_assistance_requested_at ? `
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-3 flex-1">
                                <div class="text-sm font-medium text-gray-900">OSAS Assistance Requested</div>
                                <div class="text-xs text-gray-500">${formatDateTime(booking.osas_assistance_requested_at)}</div>
                            </div>
                        </div>
                    ` : ''}
                    
                    <!-- Sent to Faculty -->
                    ${booking.sent_to_faculty_at ? `
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-3 flex-1">
                                <div class="text-sm font-medium text-gray-900">Sent to Faculty</div>
                                <div class="text-xs text-gray-500">${formatDateTime(booking.sent_to_faculty_at)}</div>
                            </div>
                        </div>
                    ` : ''}
                </div>
            </div>
        </div>
    `;

    document.getElementById('booking-details-content').innerHTML = detailsHTML;
}

// Add the openImageModal function if it doesn't exist
function openImageModal(imageUrl) {
    const modal = document.createElement('div');
    modal.id = 'image-modal-temp';
    modal.className = 'fixed inset-0 z-50 bg-black bg-opacity-90 flex items-center justify-center p-4';
    modal.onclick = () => modal.remove();
    
    modal.innerHTML = `
        <div class="relative max-w-7xl w-full h-full flex items-center justify-center" onclick="event.stopPropagation()">
            <button onclick="this.closest('.fixed').remove()" class="absolute top-4 right-4 text-white hover:text-gray-300 z-10">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
            <img src="${imageUrl}" alt="Facility" class="max-w-full max-h-full object-contain rounded-lg shadow-2xl">
        </div>
    `;
    
    document.body.appendChild(modal);
    document.body.style.overflow = 'hidden';
    
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.remove();
            document.body.style.overflow = '';
        }
    });
}

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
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

    function closeDetailsModal() {
        document.getElementById('details-modal').classList.add('hidden');
    }

    function showOsasModal(bookingId) {
        document.getElementById('osas-booking-id').value = bookingId;
        document.getElementById('osas-modal').classList.remove('hidden');
    }

    function closeOsasModal() {
        document.getElementById('osas-modal').classList.add('hidden');
        document.getElementById('osas-form').reset();
    }

    function showFacultyModal(bookingId) {
        document.getElementById('faculty-booking-id').value = bookingId;
        document.getElementById('faculty-modal').classList.remove('hidden');
    }

    function closeFacultyModal() {
        document.getElementById('faculty-modal').classList.add('hidden');
        document.getElementById('faculty-form').reset();
    }

    function handleOsasRequest(e) {
        e.preventDefault();
        const bookingId = document.getElementById('osas-booking-id').value;
        const notes = document.getElementById('osas-notes').value;

        fetch(`/admin/reports/${bookingId}/request-osas`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ notes: notes })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('OSAS assistance request sent successfully', 'success');
                closeOsasModal();
                setTimeout(() => window.location.reload(), 1000);
            } else {
                showNotification(data.message || 'Error sending OSAS request', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error sending OSAS request', 'error');
        });
    }

    function handleFacultyRequest(e) {
        e.preventDefault();
        const bookingId = document.getElementById('faculty-booking-id').value;
        const notes = document.getElementById('faculty-notes').value;

        fetch(`/admin/reports/${bookingId}/send-to-faculty`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ notes: notes })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Booking sent to faculty successfully', 'success');
                closeFacultyModal();
                setTimeout(() => window.location.reload(), 1000);
            } else {
                showNotification(data.message || 'Error sending to faculty', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error sending to faculty', 'error');
        });
    }

    function exportReports() {
        const modal = document.createElement('div');
        modal.className = 'fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50';
        modal.innerHTML = `
            <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Export Reports</h3>
                <p class="text-sm text-gray-600 mb-4">Choose export format:</p>
                <div class="space-y-3">
                    <a href="${window.location.pathname}/export/excel?${new URLSearchParams(window.location.search)}" 
                    class="block w-full px-4 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 text-center">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Export to Excel (.xlsx)
                    </a>
                    <a href="${window.location.pathname}/export/pdf?${new URLSearchParams(window.location.search)}" 
                    class="block w-full px-4 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 text-center">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                        Export to PDF
                    </a>
                </div>
                <button onclick="this.closest('.fixed').remove()" 
                        class="mt-4 w-full px-4 py-2 text-gray-600 hover:text-gray-800">
                    Cancel
                </button>
            </div>
        `;
        document.body.appendChild(modal);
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

    function showNotification(message, type = 'success') {
        const colors = {
            success: 'bg-green-100 text-green-800 border-green-300',
            error: 'bg-red-100 text-red-800 border-red-300'
        };
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 z-50 px-4 py-3 rounded-lg border ${colors[type]} fade-in shadow-lg`;
        notification.textContent = message;
        document.body.appendChild(notification);
        setTimeout(() => notification.remove(), 3000);
    }

    // Faculty Reply Modal Functions
    function showReplyModal(bookingId, eventName, eventDate, eventTime, comments) {
        document.getElementById('reply-booking-id').value = bookingId;
        document.getElementById('reply-event-name').textContent = eventName;
        document.getElementById('reply-event-details').innerHTML = `
            <div class="flex items-center space-x-4 text-sm">
                <span><strong>Date:</strong> ${eventDate}</span>
                <span><strong>Time:</strong> ${eventTime}</span>
            </div>
        `;
        
        // Display faculty comments with individual reply buttons
        const commentsList = document.getElementById('reply-comments-list');
        commentsList.innerHTML = comments.map((comment, index) => `
            <div class="bg-gray-50 rounded p-3 border border-gray-200" id="comment-${index}">
                <div class="flex items-center justify-between mb-1">
                    <span class="text-sm font-semibold text-gray-900">Faculty Comment #${index + 1}</span>
                    <span class="text-xs text-gray-500">${formatDateTime(comment.created_at)}</span>
                </div>
                <p class="text-sm text-gray-700 mb-2">${escapeHtml(comment.comment)}</p>
                
                ${comment.admin_replies && comment.admin_replies.length > 0 ? `
                    <div class="mt-2 space-y-2 pl-4 border-l-2 border-blue-300">
                        <p class="text-xs font-semibold text-blue-600">Previous Replies:</p>
                        ${comment.admin_replies.map((reply, replyIndex) => `
                            <div class="bg-blue-50 p-2 rounded">
                                <p class="text-xs text-gray-600">${escapeHtml(reply.reply)}</p>
                                <div class="flex items-center justify-between mt-1">
                                    <p class="text-xs text-gray-500">by ${escapeHtml(reply.replied_by)}</p>
                                    <p class="text-xs text-gray-500">${formatDateTime(reply.replied_at)}</p>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                ` : ''}
                
                <button type="button" 
                        onclick="selectCommentToReply(${index}, '${escapeHtml(comment.comment).replace(/'/g, "\\'")}')"
                        class="mt-2 px-3 py-1 bg-blue-600 text-white rounded text-xs hover:bg-blue-700">
                    Reply to this comment
                </button>
            </div>
        `).join('');
        
        document.getElementById('reply-modal').classList.remove('hidden');
    }

    let selectedCommentIndex = null;

        function selectCommentToReply(commentIndex, commentText) {
            selectedCommentIndex = commentIndex;
            
            // Highlight selected comment
            document.querySelectorAll('#reply-comments-list > div').forEach((div, index) => {
                if (index === commentIndex) {
                    div.classList.add('ring-2', 'ring-blue-500', 'bg-blue-50');
                } else {
                    div.classList.remove('ring-2', 'ring-blue-500', 'bg-blue-50');
                }
            });
            
            // Update the reply textarea placeholder
            const textarea = document.getElementById('reply-message');
            textarea.placeholder = `Replying to: "${commentText.substring(0, 50)}${commentText.length > 50 ? '...' : ''}"`;
            textarea.focus();
        }

    function closeReplyModal() {
        document.getElementById('reply-modal').classList.add('hidden');
        document.getElementById('reply-form').reset();
        selectedCommentIndex = null;
    }

    function handleAdminReply(e) {
        e.preventDefault();
        
        if (selectedCommentIndex === null) {
            showNotification('Please select a comment to reply to', 'error');
            return;
        }
        
        const bookingId = document.getElementById('reply-booking-id').value;
        const message = document.getElementById('reply-message').value;

        const submitBtn = e.target.querySelector('button[type="submit"]');
        const originalHTML = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white inline-block mr-2"></div>Sending...';

        fetch(`/admin/reports/${bookingId}/reply-to-faculty`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ 
                reply: message,
                comment_index: selectedCommentIndex
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification(data.message || 'Reply sent successfully', 'success');
                closeReplyModal();
                // Don't close details modal here - it's already hidden
                setTimeout(() => window.location.reload(), 1000);
            } else {
                showNotification(data.message || 'Error sending reply', 'error');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalHTML;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error sending reply', 'error');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalHTML;
        });
    }

    // OSAS Reply Modal Functions
    function showOsasReplyModal(bookingId, eventName, eventDate, eventTime, osasNotes) {
        document.getElementById('osas-reply-booking-id').value = bookingId;
        document.getElementById('osas-reply-event-name').textContent = eventName;
        document.getElementById('osas-reply-event-details').innerHTML = `
            <div class="flex items-center space-x-4 text-sm">
                <span><strong>Date:</strong> ${eventDate}</span>
                <span><strong>Time:</strong> ${eventTime}</span>
            </div>
        `;
        
        // Fetch full booking details to get conversation thread
        fetch(`/admin/bookings/${bookingId}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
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
                const notesSection = document.getElementById('osas-reply-notes-section');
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
            const notesSection = document.getElementById('osas-reply-notes-section');
            notesSection.innerHTML = `
                <div class="bg-red-50 border border-red-200 rounded p-3 text-sm text-red-800">
                    Error loading conversation history
                </div>
            `;
        });
        
        document.getElementById('osas-reply-modal').classList.remove('hidden');
        document.getElementById('osas-reply-message').focus();
    }

    function closeOsasReplyModal() {
        document.getElementById('osas-reply-modal').classList.add('hidden');
        document.getElementById('osas-reply-form').reset();
    }

    function handleOsasReply(e) {
        e.preventDefault();
        const bookingId = document.getElementById('osas-reply-booking-id').value;
        const message = document.getElementById('osas-reply-message').value;

        const submitBtn = e.target.querySelector('button[type="submit"]');
        const originalHTML = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white inline-block mr-2"></div>Sending...';

        fetch(`/admin/reports/${bookingId}/reply-to-osas`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ 
                reply: message
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification(data.message || 'Reply sent to OSAS successfully', 'success');
                closeOsasReplyModal();
                setTimeout(() => window.location.reload(), 1000);
            } else {
                showNotification(data.message || 'Error sending reply', 'error');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalHTML;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error sending reply to OSAS', 'error');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalHTML;
        });
    }


    // Keyboard shortcuts
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeDetailsModal();
            closeReplyModal();
            closeOsasReplyModal();
            closeOsasModal();
            closeFacultyModal();
        }
    });

    // Close modals when clicking outside
    document.getElementById('details-modal')?.addEventListener('click', (e) => {
        if (e.target.id === 'details-modal') closeDetailsModal();
    });

    document.getElementById('reply-modal')?.addEventListener('click', (e) => {
        if (e.target.id === 'reply-modal') closeReplyModal();
    });

    document.getElementById('osas-reply-modal')?.addEventListener('click', (e) => {
        if (e.target.id === 'osas-reply-modal') closeOsasReplyModal();
    });

    document.getElementById('osas-modal')?.addEventListener('click', (e) => {
        if (e.target.id === 'osas-modal') closeOsasModal();
    });

    document.getElementById('faculty-modal')?.addEventListener('click', (e) => {
        if (e.target.id === 'faculty-modal') closeFacultyModal();
    });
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
<?php endif; ?><?php /**PATH C:\Users\Innotech\Desktop\Event\resources\views/admin/reports.blade.php ENDPATH**/ ?>