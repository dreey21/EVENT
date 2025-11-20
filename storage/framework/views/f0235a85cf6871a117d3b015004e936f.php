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
    <title>Manage Bookings - Admin Dashboard</title>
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
        .priority-high {
            border-left: 3px solid #ef4444;
        }
        .priority-medium {
            border-left: 3px solid #f59e0b;
        }
        .priority-low {
            border-left: 3px solid #10b981;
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
        .bulk-actions {
            transform: translateY(-100%);
            opacity: 0;
            transition: all 0.3s ease;
        }
        .bulk-actions.show {
            transform: translateY(0);
            opacity: 1;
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
        .row-checkbox {
            width: 16px;
            height: 16px;
            cursor: pointer;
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
   <div class="bg-white shadow-sm border-b">
    <div class="max-w-full mx-auto px-6">
        <div class="flex items-center justify-between py-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Booking Management</h1>
                <p class="text-sm text-gray-600 mt-1"><?php echo e($bookings->total()); ?> total requests</p>
            </div>
            <div class="flex items-center space-x-3">
                <?php if(!Auth::user()->isViewer()): ?>
                <!-- NEW: Create Booking Button -->
                <a href="<?php echo e(route('admin.bookings.create')); ?>" 
                   class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700 font-medium">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Create Booking
                </a>
                <?php endif; ?>
                
                <button onclick="toggleFilters()" class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                    </svg>
                    Filters
                </button>
                <?php if(!Auth::user()->isViewer()): ?>
                <button onclick="exportBookings()" class="inline-flex items-center px-3 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">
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
                    <div class="w-2 h-2 bg-yellow-500 rounded-full"></div>
                    <span class="text-sm text-gray-600">Pending</span>
                    <span class="font-semibold text-yellow-600"><?php echo e($stats['pending'] ?? 0); ?></span>
                </div>
                <div class="flex items-center space-x-2 flex-shrink-0">
                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                    <span class="text-sm text-gray-600">Approved</span>
                    <span class="font-semibold text-green-600"><?php echo e($stats['approved'] ?? 0); ?></span>
                </div>
                <div class="flex items-center space-x-2 flex-shrink-0">
                    <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                    <span class="text-sm text-gray-600">Denied</span>
                    <span class="font-semibold text-red-600"><?php echo e($stats['denied'] ?? 0); ?></span>
                </div>
                <div class="flex items-center space-x-2 flex-shrink-0">
                    <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                    <span class="text-sm text-gray-600">Conflicts</span>
                    <span class="font-semibold text-orange-600"><?php echo e($stats['conflicts'] ?? 0); ?></span>
                </div>
                <div class="flex items-center space-x-2 flex-shrink-0">
                    <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                    <span class="text-sm text-gray-600">Today</span>
                    <span class="font-semibold text-blue-600"><?php echo e($stats['today'] ?? 0); ?></span>
                </div>
                <div class="flex items-center space-x-2 flex-shrink-0">
                    <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                    <span class="text-sm text-gray-600">Completed</span>
                    <span class="font-semibold text-purple-600"><?php echo e($stats['completed'] ?? 0); ?></span>
                </div>
                <?php if(($stats['overdue'] ?? 0) > 0): ?>
                <div class="flex items-center space-x-2 flex-shrink-0">
                    <div class="w-2 h-2 bg-red-600 rounded-full animate-ping"></div>
                    <span class="text-sm text-red-600 font-semibold">OVERDUE</span>
                    <span class="font-bold text-red-700"><?php echo e($stats['overdue']); ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>


    <?php if(!Auth::user()->isViewer()): ?>
    <!-- Bulk Actions Bar -->
    <div id="bulk-actions" class="bulk-actions bg-blue-600 text-white">
        <div class="max-w-full mx-auto px-6">
            <div class="flex items-center justify-between py-3">
                <div class="flex items-center space-x-4">
                    <span class="font-medium"><span id="selected-count">0</span> selected</span>
                    <button onclick="clearSelection()" class="text-blue-200 hover:text-white text-sm">Clear</button>
                </div>
                <div class="flex items-center space-x-2">
                    <button onclick="showBulkApproveModal()" class="px-3 py-1.5 bg-green-600 hover:bg-green-700 rounded text-sm">
                        Approve All
                    </button>
                    <button onclick="showBulkDenyModal()" class="px-3 py-1.5 bg-red-600 hover:bg-red-700 rounded text-sm">
                        Deny All
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <div class="max-w-full mx-auto px-6 py-6">
        <!-- Filters Panel -->
        <div id="filter-panel" class="filter-panel bg-white rounded-lg shadow-sm border mb-6">
            <div class="p-6">
                <form id="filter-form" method="GET" action="<?php echo e(route('admin.bookings.index')); ?>">
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                                <option value="">All Status</option>
                                <option value="pending" <?php echo e(request('status') === 'pending' ? 'selected' : ''); ?>>Pending</option>
                                <option value="approved" <?php echo e(request('status') === 'approved' ? 'selected' : ''); ?>>Approved</option>
                                <option value="denied" <?php echo e(request('status') === 'denied' ? 'selected' : ''); ?>>Denied</option>
                                <option value="cancelled" <?php echo e(request('status') === 'cancelled' ? 'selected' : ''); ?>>Cancelled</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date Range</label>
                            <select name="date_range" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                                <option value="">All Dates</option>
                                <option value="today" <?php echo e(request('date_range') === 'today' ? 'selected' : ''); ?>>Today</option>
                                <option value="tomorrow" <?php echo e(request('date_range') === 'tomorrow' ? 'selected' : ''); ?>>Tomorrow</option>
                                <option value="this_week" <?php echo e(request('date_range') === 'this_week' ? 'selected' : ''); ?>>This Week</option>
                                <option value="next_week" <?php echo e(request('date_range') === 'next_week' ? 'selected' : ''); ?>>Next Week</option>
                                <option value="this_month" <?php echo e(request('date_range') === 'this_month' ? 'selected' : ''); ?>>This Month</option>
                                <option value="past" <?php echo e(request('date_range') === 'past' ? 'selected' : ''); ?>>Past Events</option>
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
                            <label class="block text-sm font-medium text-gray-700 mb-1">Post-Event</label>
                            <select name="post_event_status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                                <option value="">All</option>
                                <option value="overdue" <?php echo e(request('post_event_status') === 'overdue' ? 'selected' : ''); ?>>Overdue</option>
                                <option value="submitted" <?php echo e(request('post_event_status') === 'submitted' ? 'selected' : ''); ?>>Submitted</option>
                                <option value="pending" <?php echo e(request('post_event_status') === 'pending' ? 'selected' : ''); ?>>Pending</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Sort By</label>
                            <select name="sort" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                                <option value="created_at" <?php echo e(request('sort', 'created_at') === 'created_at' ? 'selected' : ''); ?>>Date Submitted</option>
                                <option value="event_date" <?php echo e(request('sort') === 'event_date' ? 'selected' : ''); ?>>Event Date</option>
                                <option value="updated_at" <?php echo e(request('sort') === 'updated_at' ? 'selected' : ''); ?>>Last Updated</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                            <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search by event, requester, department..." 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                        <div class="flex items-end space-x-4">
                            <label class="flex items-center">
                                <input type="checkbox" name="conflicts_only" <?php echo e(request('conflicts_only') ? 'checked' : ''); ?> class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-sm text-gray-700">Conflicts only</span>
                            </label>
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
                        <th style="width: 40px;">
                            <?php if(!Auth::user()->isViewer()): ?>
                            <input type="checkbox" id="select-all" class="row-checkbox">
                            <?php endif; ?>
                        </th>
                        <th style="width: 100px;">ID</th>
                        <th style="min-width: 250px;">Event Name</th>
                        <th style="min-width: 150px;">Requester</th>
                        <th style="min-width: 130px;">Department</th>
                        <th style="min-width: 150px;">Facility</th>
                        <th style="min-width: 110px;">Event Date</th>
                        <th style="min-width: 120px;">Time</th>
                        <th style="width: 80px;">Attendees</th>
                        <th style="min-width: 100px;">Status</th>
                        <th style="min-width: 100px;">Submitted</th>
                        <th style="min-width: 180px;">Actions</th>
                    </tr>
                </thead>
                <tbody id="bookings-tbody">
                    <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $eventDate = \Carbon\Carbon::parse($booking->event_date);
                            $today = \Carbon\Carbon::today();
                            $daysSinceEvent = $booking->status === 'approved' && $eventDate->isPast() 
                                ? $eventDate->diffInDays($today) 
                                : null;
                            
                            $requirementsDue = $daysSinceEvent !== null && $daysSinceEvent <= 5;
                            $requirementsOverdue = $daysSinceEvent !== null && $daysSinceEvent > 5;
                            $hasPostEventFiles = $booking->post_evaluation_path && $booking->accomplishment_report_path;
                            $isCompleted = $booking->status === 'approved' && $eventDate->isPast() && $hasPostEventFiles;
                            
                            $priorityClass = 'priority-low';
                            if ($booking->has_conflicts || $requirementsOverdue) {
                                $priorityClass = 'priority-high';
                            } elseif ($booking->status === 'pending' || $requirementsDue) {
                                $priorityClass = 'priority-medium';
                            }

                            $statusConfig = [
                                'pending' => ['bg-yellow-100 text-yellow-800', 'Pending'],
                                'approved' => ['bg-green-100 text-green-800', 'Approved'],
                                'denied' => ['bg-red-100 text-red-800', 'Denied'],
                                'cancelled' => ['bg-gray-100 text-gray-800', 'Cancelled'],
                            ];
                            $statusStyle = $statusConfig[$booking->status][0] ?? 'bg-gray-100 text-gray-800';
                            $statusText = $statusConfig[$booking->status][1] ?? ucfirst($booking->status);
                        ?>

                        <tr class="<?php echo e($priorityClass); ?>">
                            <td>
                                 <?php if(!Auth::user()->isViewer()): ?>
                                <input type="checkbox" class="booking-checkbox row-checkbox" value="<?php echo e($booking->id); ?>">
                                <?php endif; ?>
                            </td>
                            <td><span class="font-mono text-xs text-gray-500">BK-<?php echo e(str_pad($booking->id, 4, '0', STR_PAD_LEFT)); ?></span></td>
                            <td>
                                <div class="font-medium text-gray-900"><?php echo e($booking->event_name); ?></div>
                                <div class="flex flex-wrap gap-1 mt-1">
                                    <?php if($booking->has_conflicts): ?>
                                        <span class="tag bg-orange-100 text-orange-800">
                                            <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                            </svg>
                                            Conflict
                                        </span>
                                    <?php endif; ?>
                                    <?php if($requirementsOverdue && !$hasPostEventFiles): ?>
                                        <span class="tag bg-red-100 text-red-800 animate-pulse">
                                            <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            Overdue <?php echo e($daysSinceEvent - 5); ?>d
                                        </span>
                                    <?php endif; ?>
                                    <?php if($isCompleted): ?>
                                        <span class="tag bg-blue-100 text-blue-800">
                                            <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            Completed
                                        </span>
                                    <?php endif; ?>
                                    <?php if($booking->classroom_number): ?>
                                        <span class="tag bg-indigo-100 text-indigo-800">Room <?php echo e($booking->classroom_number); ?></span>
                                    <?php endif; ?>
                                    <?php if($booking->modality): ?>
                                        <span class="tag bg-purple-100 text-purple-800"><?php echo e($booking->modality); ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td><?php echo e($booking->requested_by); ?></td>
                            <td><span class="tag bg-blue-100 text-blue-800"><?php echo e($booking->department); ?></span></td>
                            <td><?php echo e($booking->facility->name ?? 'N/A'); ?></td>
                            <td><?php echo e($eventDate->format('M j, Y')); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($booking->start_time)->format('g:i A')); ?> - <?php echo e(\Carbon\Carbon::parse($booking->end_time)->format('g:i A')); ?></td>
                            <td><?php echo e($booking->expected_attendees); ?></td>
                            <td><span class="status-badge <?php echo e($statusStyle); ?>"><?php echo e($statusText); ?></span></td>
                            <td class="text-xs text-gray-500"><?php echo e($booking->created_at->format('M j, H:i')); ?></td>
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
                                        <?php if($booking->status === 'pending'): ?>
                                            <button onclick="showApproveModal(<?php echo e($booking->id); ?>)" 
                                                    class="action-button bg-green-600 text-white hover:bg-green-700"
                                                    title="Approve">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            </button>
                                            <button onclick="showDenyModal(<?php echo e($booking->id); ?>)" 
                                                    class="action-button bg-red-600 text-white hover:bg-red-700"
                                                    title="Deny">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                            </button>
                                        <?php else: ?>
                                            <?php if($booking->letter_of_request_path): ?>
                                                <a href="<?php echo e(route('admin.bookings.download-all-files', $booking)); ?>" 
                                                class="action-button bg-gray-600 text-white hover:bg-gray-700"
                                                title="Download Files"
                                                target="_blank">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                    </svg>
                                                </a>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        
                                        <button onclick="showBookingExportModal(<?php echo e($booking->id); ?>)" 
                                                class="action-button bg-purple-600 text-white hover:bg-purple-700"
                                                title="Export">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                            </svg>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="12" class="text-center py-12">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No bookings found</h3>
                                <p class="mt-1 text-sm text-gray-500">No booking requests match your current filters.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if($bookings->hasPages()): ?>
            <div class="mt-6 flex items-center justify-between">
                <div class="text-sm text-gray-600">
                    Showing <?php echo e($bookings->firstItem()); ?>-<?php echo e($bookings->lastItem()); ?> of <?php echo e($bookings->total()); ?> bookings
                </div>
                <div class="flex items-center space-x-2">
                    <?php echo e($bookings->appends(request()->query())->links()); ?>

                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Details Modal -->
    <div id="details-modal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4" onclick="closeDetailsModal()">
            <div class="bg-white rounded-xl shadow-2xl max-w-4xl w-full fade-in max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
                <div class="sticky top-0 bg-white border-b z-10">
                    <div class="flex items-center justify-between px-6 py-4 border-b">
                        <h3 class="text-xl font-semibold text-gray-900">Booking Details</h3>
                        <button onclick="closeDetailsModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <div class="flex space-x-1 px-6">
                        <button onclick="switchTab('overview')" class="tab-button active" data-tab="overview">Overview</button>
                        <button onclick="switchTab('request')" class="tab-button" data-tab="request">Request Details</button>
                        <button onclick="switchTab('event')" class="tab-button" data-tab="event">Event Info</button>
                        <button onclick="switchTab('facility')" class="tab-button" data-tab="facility">Facility</button>
                        <button onclick="switchTab('status')" class="tab-button" data-tab="status">Status</button>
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

    <!-- Approve Modal -->
    <div id="approve-modal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4" onclick="closeApproveModal()">
            <div class="bg-white rounded-xl shadow-2xl max-w-md w-full fade-in" onclick="event.stopPropagation()">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Approve Booking</h3>
                        <button onclick="closeApproveModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <form id="approve-form" onsubmit="handleApprove(event)">
                        <input type="hidden" id="approve-booking-id">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Admin Notes (Optional)</label>
                            <textarea id="approve-notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Add any notes..."></textarea>
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="closeApproveModal()" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancel</button>
                            <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">Approve</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Deny Modal -->
    <div id="deny-modal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4" onclick="closeDenyModal()">
            <div class="bg-white rounded-xl shadow-2xl max-w-md w-full fade-in" onclick="event.stopPropagation()">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Deny Booking</h3>
                        <button onclick="closeDenyModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <form id="deny-form" onsubmit="handleDeny(event)">
                        <input type="hidden" id="deny-booking-id">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Denial Reason *</label>
                            <textarea id="deny-reason" rows="3" required class="w-full px-3 py-2 border border-gray-300 rounded-lg" placeholder="Reason for denial..."></textarea>
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="closeDenyModal()" class="px-4 py-2 text-gray-600">Cancel</button>
                            <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Deny</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Approve Modal -->
    <div id="bulk-approve-modal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4" onclick="closeBulkApproveModal()">
            <div class="bg-white rounded-xl shadow-2xl max-w-md w-full fade-in" onclick="event.stopPropagation()">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Bulk Approve</h3>
                        <button onclick="closeBulkApproveModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <p class="text-gray-600 mb-4">Approve <span id="bulk-approve-count">0</span> selected booking(s)?</p>
                    <form id="bulk-approve-form" onsubmit="handleBulkApprove(event)">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Admin Notes (Optional)</label>
                            <textarea id="bulk-approve-notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="closeBulkApproveModal()" class="px-4 py-2 text-gray-600">Cancel</button>
                            <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">Approve All</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Deny Modal -->
    <div id="bulk-deny-modal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4" onclick="closeBulkDenyModal()">
            <div class="bg-white rounded-xl shadow-2xl max-w-md w-full fade-in" onclick="event.stopPropagation()">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Bulk Deny</h3>
                        <button onclick="closeBulkDenyModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <p class="text-gray-600 mb-4">Deny <span id="bulk-deny-count">0</span> selected booking(s)?</p>
                    <form id="bulk-deny-form" onsubmit="handleBulkDeny(event)">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Denial Reason *</label>
                            <textarea id="bulk-deny-reason" rows="3" required class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="closeBulkDenyModal()" class="px-4 py-2 text-gray-600">Cancel</button>
                            <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Deny All</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<script>
    let selectedBookings = new Set();
    let filtersExpanded = true;
    let filterTimeout;

    document.addEventListener('DOMContentLoaded', function() {
    setupEventListeners();
    // Filter panel is open by default, no class needed
    
    const urlParams = new URLSearchParams(window.location.search);
    const viewBookingId = urlParams.get('view');
    if (viewBookingId) {
        showBookingDetails(parseInt(viewBookingId));
    }
});


    function setupEventListeners() {
        // Select all checkbox
        document.getElementById('select-all').addEventListener('change', function() {
            document.querySelectorAll('.booking-checkbox').forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateSelection();
        });

        // Real-time filter changes
        const filterSelects = document.querySelectorAll('#filter-form select');
        filterSelects.forEach(select => {
            select.addEventListener('change', applyFilters);
        });

        // Search with debounce
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(filterTimeout);
                filterTimeout = setTimeout(applyFilters, 500);
            });
        }

        // Conflicts checkbox
        const conflictsCheckbox = document.querySelector('input[name="conflicts_only"]');
        if (conflictsCheckbox) {
            conflictsCheckbox.addEventListener('change', applyFilters);
        }
    }
     function applyFilters() {
        const formData = new FormData(document.getElementById('filter-form'));
        const params = new URLSearchParams(formData);
        
        // Show loading state
        const tbody = document.getElementById('bookings-tbody');
        tbody.innerHTML = '<tr><td colspan="12" class="text-center py-12"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div></td></tr>';
        
        fetch(`<?php echo e(route('admin.bookings.index')); ?>?${params.toString()}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            updateBookingsTable(data.bookings);
            updateStats(data.stats);
            updatePagination(data.pagination);
            
            // Re-attach event listeners to new checkboxes
            document.querySelectorAll('.booking-checkbox').forEach(checkbox => {
                checkbox.addEventListener('change', updateSelection);
            });
            
            // Clear selection
            clearSelection();
            
            // Update URL without reload
            const url = new URL(window.location);
            url.search = params.toString();
            window.history.pushState({}, '', url);
        })
        .catch(error => {
            console.error('Error:', error);
            tbody.innerHTML = '<tr><td colspan="12" class="text-center py-12 text-red-600">Error loading bookings</td></tr>';
        });
    }
    function updateBookingsTable(bookings) {
        const tbody = document.getElementById('bookings-tbody');
        
        if (bookings.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="12" class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No bookings found</h3>
                        <p class="mt-1 text-sm text-gray-500">No booking requests match your current filters.</p>
                    </td>
                </tr>
            `;
            return;
        }
        
        tbody.innerHTML = bookings.map(booking => createBookingRow(booking)).join('');
    }
      function createBookingRow(booking) {
        const statusColors = {
            pending: 'bg-yellow-100 text-yellow-800',
            approved: 'bg-green-100 text-green-800',
            denied: 'bg-red-100 text-red-800',
            cancelled: 'bg-gray-100 text-gray-800'
        };
        
        const priorityClass = booking.has_conflicts || booking.requirements_overdue ? 'priority-high' :
                            booking.status === 'pending' || booking.requirements_due ? 'priority-medium' : 'priority-low';
        
        const statusStyle = statusColors[booking.status] || 'bg-gray-100 text-gray-800';
        const statusText = booking.status.charAt(0).toUpperCase() + booking.status.slice(1);
        
        return `
            <tr class="${priorityClass}">
                <td><input type="checkbox" class="booking-checkbox row-checkbox" value="${booking.id}"></td>
                <td><span class="font-mono text-xs text-gray-500">BK-${String(booking.id).padStart(4, '0')}</span></td>
                <td>
                    <div class="font-medium text-gray-900">${booking.event_name}</div>
                    <div class="flex flex-wrap gap-1 mt-1">
                        ${booking.has_conflicts ? `
                            <span class="tag bg-orange-100 text-orange-800">
                                <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                                Conflict
                            </span>
                        ` : ''}
                        ${booking.requirements_overdue ? `
                            <span class="tag bg-red-100 text-red-800 animate-pulse">
                                <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Overdue ${booking.days_overdue}d
                            </span>
                        ` : ''}
                        ${booking.is_completed ? `
                            <span class="tag bg-blue-100 text-blue-800">
                                <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Completed
                            </span>
                        ` : ''}
                        ${booking.classroom_number ? `<span class="tag bg-indigo-100 text-indigo-800">Room ${booking.classroom_number}</span>` : ''}
                        ${booking.modality ? `<span class="tag bg-purple-100 text-purple-800">${booking.modality}</span>` : ''}
                    </div>
                </td>
                <td>${booking.requested_by}</td>
                <td><span class="tag bg-blue-100 text-blue-800">${booking.department}</span></td>
                <td>${booking.facility_name || 'N/A'}</td>
                <td>${booking.event_date_formatted}</td>
                <td>${booking.time_range}</td>
                <td>${booking.expected_attendees}</td>
                <td><span class="status-badge ${statusStyle}">${statusText}</span></td>
                <td class="text-xs text-gray-500">${booking.created_at_formatted}</td>
                <td>
                    <div class="flex items-center space-x-2">
                        <button onclick="showBookingDetails(${booking.id})" 
                                class="action-button bg-blue-600 text-white hover:bg-blue-700"
                                title="View Details">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                        
                        ${booking.status === 'pending' ? `
                            <button onclick="showApproveModal(${booking.id})" 
                                    class="action-button bg-green-600 text-white hover:bg-green-700"
                                    title="Approve">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </button>
                            <button onclick="showDenyModal(${booking.id})" 
                                    class="action-button bg-red-600 text-white hover:bg-red-700"
                                    title="Deny">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        ` : booking.letter_of_request_path ? `
                            <a href="/admin/bookings/${booking.id}/download-all-files" 
                            class="action-button bg-gray-600 text-white hover:bg-gray-700"
                            title="Download Files"
                            target="_blank">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </a>
                        ` : ''}
                        
                        <button onclick="showBookingExportModal(${booking.id})" 
                                class="action-button bg-purple-600 text-white hover:bg-purple-700"
                                title="Export">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }
    function updateStats(stats) {
        document.querySelectorAll('.flex.overflow-x-auto.py-3.space-x-6 > div').forEach((stat, index) => {
            const statKey = ['pending', 'approved', 'denied', 'conflicts', 'today', 'completed'][index];
            const span = stat.querySelector('span.font-semibold');
            if (span && stats[statKey] !== undefined) {
                span.textContent = stats[statKey];
            }
        });
        
        document.querySelector('p.text-sm.text-gray-600.mt-1').textContent = `${stats.total || 0} total requests`;
    }

    function updatePagination(pagination) {
        // Update pagination info if it exists
        const paginationInfo = document.querySelector('.text-sm.text-gray-600');
        if (paginationInfo && pagination) {
            paginationInfo.textContent = `Showing ${pagination.from}-${pagination.to} of ${pagination.total} bookings`;
        }
    }

         function switchTab(tabName) {
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.remove('active');
        });
        
        document.querySelectorAll('.tab-button').forEach(button => {
            button.classList.remove('active');
        });
        
        document.getElementById('tab-' + tabName).classList.add('active');
        document.querySelector(`[data-tab="${tabName}"]`).classList.add('active');
    }

    function toggleFilters() {
    const panel = document.getElementById('filter-panel');
    filtersExpanded = !filtersExpanded;
    panel.classList.toggle('collapsed', !filtersExpanded);
    }

    function updateSelection() {
        const checkboxes = document.querySelectorAll('.booking-checkbox:checked');
        selectedBookings.clear();
        checkboxes.forEach(cb => selectedBookings.add(parseInt(cb.value)));

        const count = selectedBookings.size;
        document.getElementById('selected-count').textContent = count;
        document.getElementById('bulk-actions').classList.toggle('show', count > 0);
        document.getElementById('bulk-approve-count').textContent = count;
        document.getElementById('bulk-deny-count').textContent = count;

        const allCheckboxes = document.querySelectorAll('.booking-checkbox');
        const selectAllCheckbox = document.getElementById('select-all');
        if (allCheckboxes.length > 0) {
            selectAllCheckbox.checked = checkboxes.length === allCheckboxes.length;
            selectAllCheckbox.indeterminate = checkboxes.length > 0 && checkboxes.length < allCheckboxes.length;
        }
    }

    function clearSelection() {
        document.querySelectorAll('.booking-checkbox').forEach(cb => cb.checked = false);
        document.getElementById('select-all').checked = false;
        updateSelection();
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
        const isViewer = <?php echo e(Auth::user()->isViewer() ? 'true' : 'false'); ?>;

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
                                    ${!isViewer ? `
                                    <button onclick="downloadFile(${booking.id}, '${key}', ${isPostEvent})" 
                                            class="inline-flex items-center px-3 py-1.5 border border-gray-300 rounded-md text-xs font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        Download
                                    </button>
                                    ` : '<span class="text-xs text-gray-500 italic">View only</span>'}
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
                <div>
                   <div id="tab-overview" class="tab-content active p-6">
                        <!-- Header Section -->
                        <div class="flex items-start justify-between pb-6 border-b border-gray-200">
                            <div class="flex-1">
                                <h2 class="text-2xl font-bold text-gray-900 mb-2">${booking.event_name || 'Untitled Event'}</h2>
                                <div class="flex flex-wrap gap-3 mb-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium ${statusColors[booking.status] || 'bg-gray-100 text-gray-800'}">
                                        ${booking.status ? booking.status.charAt(0).toUpperCase() + booking.status.slice(1) : 'Unknown'}
                                    </span>
                                    ${conflicts && conflicts.length > 0 ? `
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-orange-100 text-orange-800">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                            </svg>
                                            ${conflicts.length} Conflict${conflicts.length > 1 ? 's' : ''}
                                        </span>
                                    ` : ''}
                                </div>
                            </div>
                            <div class="text-right text-sm text-gray-500">
                                <div>Request ID: #${booking.id || 'Unknown'}</div>
                                <div>Submitted: ${formatDate(booking.created_at)}</div>
                            </div>
                        </div>

                        <!-- Conflicts Section (if any) -->
                        ${conflicts && conflicts.length > 0 ? `
                            <div class="bg-orange-50 border border-orange-200 rounded-xl p-6">
                                <h3 class="text-lg font-semibold text-orange-900 mb-4 flex items-center">
                                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                    </svg>
                                    Scheduling Conflicts Detected
                                </h3>
                                <div class="space-y-3">
                                    ${conflicts.map(conflict => `
                                        <div class="bg-white rounded-lg p-4 border border-orange-300">
                                            <div class="font-medium text-gray-900">${conflict.event_name}</div>
                                            <div class="text-sm text-gray-600 mt-1">
                                                <span class="font-medium">${formatDate(conflict.event_date)}</span> • 
                                                ${formatTime(conflict.start_time)} - ${formatTime(conflict.end_time)}
                                            </div>
                                            <div class="text-sm text-gray-500 mt-1">
                                                Requested by: ${conflict.requested_by} (${conflict.department})
                                            </div>
                                        </div>
                                    `).join('')}
                                </div>
                            </div>
                        ` : ''}
                    </div>

                    <div id="tab-request" class="tab-content p-6">
                        <!-- Step 1: Request Details -->
                        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                            <div class="bg-gradient-to-r from-blue-800 to-blue-600 text-white font-bold py-3 px-6 text-lg">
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
                    </div>

                    <div id="tab-event" class="tab-content p-6">
                        <!-- Step 2: Event Information -->
                        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                            <div class="bg-gradient-to-r from-green-800 to-green-600 text-white font-bold py-3 px-6 text-lg">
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
                    </div>

                    <div id="tab-facility" class="tab-content p-6">
                        <!-- Step 3: Facility & Requirements -->
                        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                            <div class="bg-gradient-to-r from-purple-800 to-purple-600 text-white font-bold py-3 px-6 text-lg">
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
                                            <div class="text-base text-gray-900">${get(booking, 'facility.location', 'N/A')}</div>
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
                    </div>
                <div>
            </div>

                    <div id="tab-status" class="tab-content p-6">
                            <!-- Step 4: Status & Updates -->
                            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                                <div class="bg-gradient-to-r from-red-800 to-red-600 text-white font-bold py-3 px-6 text-lg">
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
                                        </div>
                                    ` : ''}
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        ${booking.status === 'pending' && !isViewer ? `
                            <div class="flex justify-end space-x-3 pt-4 border-t mt-6">
                                <button onclick="closeDetailsModal(); showApproveModal(${booking.id})" class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium">
                                    Approve Booking
                                </button>
                                <button onclick="closeDetailsModal(); showDenyModal(${booking.id})" class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium">
                                    Deny Booking
                                </button>
                            </div>
                        ` : ''}
                    </div>    
                `;

                document.getElementById('booking-details-content').innerHTML = detailsHTML;
            }

        function closeDetailsModal() {
            document.getElementById('details-modal').classList.add('hidden');
            // Reset to Overview tab when closing
            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('active');
            });
            document.querySelector('[data-tab="overview"]').classList.add('active');
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            const overviewTab = document.getElementById('tab-overview');
            if (overviewTab) {
                overviewTab.classList.add('active');
            }
        }

        function showApproveModal(id) {
            document.getElementById('approve-booking-id').value = id;
            document.getElementById('approve-modal').classList.remove('hidden');
        }

        function closeApproveModal() {
            document.getElementById('approve-modal').classList.add('hidden');
            document.getElementById('approve-form').reset();
        }

        function showDenyModal(id) {
            document.getElementById('deny-booking-id').value = id;
            document.getElementById('deny-modal').classList.remove('hidden');
        }

        function closeDenyModal() {
            document.getElementById('deny-modal').classList.add('hidden');
            document.getElementById('deny-form').reset();
        }
        function downloadFile(bookingId, fileType, isPostEvent = false) {
            const baseUrl = '/admin/bookings/' + bookingId + '/';
            const downloadUrl = isPostEvent 
                ? baseUrl + 'post-event-download/' + fileType
                : baseUrl + 'download/' + fileType;
            
            const link = document.createElement('a');
            link.href = downloadUrl;
            link.style.display = 'none';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        // Format date helper
        function formatDate(dateString) {
            if (!dateString) return 'N/A';
            const options = { year: 'numeric', month: 'short', day: 'numeric' };
            return new Date(dateString).toLocaleDateString('en-US', options);
        }
        

        // Format time helper
        function formatTime(timeString) {
            if (!timeString) return 'N/A';
            return new Date(`2000-01-01 ${timeString}`).toLocaleTimeString('en-US', {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
        }
        function showBulkApproveModal() {
            if (selectedBookings.size === 0) {
                showNotification('Please select bookings first', 'error');
                return;
            }
            document.getElementById('bulk-approve-modal').classList.remove('hidden');
        }

        function closeBulkApproveModal() {
            document.getElementById('bulk-approve-modal').classList.add('hidden');
        }

        function showBulkDenyModal() {
            if (selectedBookings.size === 0) {
                showNotification('Please select bookings first', 'error');
                return;
            }
            document.getElementById('bulk-deny-modal').classList.remove('hidden');
        }

        function closeBulkDenyModal() {
            document.getElementById('bulk-deny-modal').classList.add('hidden');
        }

        function handleApprove(e) {
            e.preventDefault();
            const id = document.getElementById('approve-booking-id').value;
            const notes = document.getElementById('approve-notes').value;

            fetch(`/admin/bookings/${id}/approve`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ admin_notes: notes })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Booking approved successfully', 'success');
                    closeApproveModal();
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    showNotification(data.message || 'Error approving booking', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error approving booking', 'error');
            });
        }

        function handleDeny(e) {
            e.preventDefault();
            const id = document.getElementById('deny-booking-id').value;
            const reason = document.getElementById('deny-reason').value;

            fetch(`/admin/bookings/${id}/deny`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ denial_reason: reason })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Booking denied successfully', 'success');
                    closeDenyModal();
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    showNotification(data.message || 'Error denying booking', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error denying booking', 'error');
            });
        }

        function handleBulkApprove(e) {
            e.preventDefault();
            const notes = document.getElementById('bulk-approve-notes').value;
            
            fetch('/admin/bookings/bulk-approve', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ 
                    booking_ids: Array.from(selectedBookings),
                    admin_notes: notes 
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(`${data.approved_count} booking(s) approved`, 'success');
                    closeBulkApproveModal();
                    clearSelection();
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    showNotification(data.message || 'Error approving bookings', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error approving bookings', 'error');
            });
        }

        function handleBulkDeny(e) {
            e.preventDefault();
            const reason = document.getElementById('bulk-deny-reason').value;
            
            fetch('/admin/bookings/bulk-deny', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ 
                    booking_ids: Array.from(selectedBookings),
                    denial_reason: reason 
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(`${data.denied_count} booking(s) denied`, 'success');
                    closeBulkDenyModal();
                    clearSelection();
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    showNotification(data.message || 'Error denying bookings', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error denying bookings', 'error');
            });
        }

        function resetFilters() {
            document.querySelectorAll('#filter-form input, #filter-form select').forEach(input => {
                if (input.type === 'checkbox') input.checked = false;
                else if (input.tagName === 'SELECT') input.selectedIndex = 0;
                else input.value = '';
            });
            document.getElementById('filter-form').submit();
        }

        function exportBookings() {
            showExportModal();
        }

        function showExportModal() {
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50';
            modal.innerHTML = `
                <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Export Bookings</h3>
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

        // Add this function for individual booking exports
        function showBookingExportModal(bookingId) {
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50';
            modal.innerHTML = `
                <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Export Booking #${bookingId}</h3>
                    <p class="text-sm text-gray-600 mb-4">Choose export format:</p>
                    <div class="space-y-3">
                        <a href="/admin/bookings/${bookingId}/export/excel" 
                        class="block w-full px-4 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 text-center">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Export to Excel (.xlsx)
                        </a>
                        <a href="/admin/bookings/${bookingId}/export/pdf" 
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
<?php endif; ?><?php /**PATH C:\Users\Innotech\Desktop\Event\resources\views/admin/bookings.blade.php ENDPATH**/ ?>