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
    <div class="container mx-auto px-4 py-6">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Activity Logs</h1>
                <p class="text-gray-600 mt-1">Track all user activities and system changes</p>
            </div>
            <!-- Back button (shown when viewing specific user) -->
            <button id="backButton" onclick="showAllLogs()" style="display: none;"
                class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to All Logs
            </button>
        </div>

        <!-- User Info Banner (shown when viewing specific user) -->
        <div id="userInfoBanner" style="display: none;" class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 h-12 w-12 rounded-full bg-blue-600 flex items-center justify-center text-white font-semibold text-lg" id="userAvatar">
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900" id="userName"></h3>
                    <p class="text-sm text-gray-600" id="userEmail"></p>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Activities</p>
                        <p class="text-2xl font-bold text-gray-900" id="totalActivities">0</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Today</p>
                        <p class="text-2xl font-bold text-gray-900" id="todayActivities">0</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">This Week</p>
                        <p class="text-2xl font-bold text-gray-900" id="weekActivities">0</p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Active Users</p>
                        <p class="text-2xl font-bold text-gray-900" id="activeUsers">0</p>
                    </div>
                    <div class="bg-orange-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Action Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Action</label>
                        <select id="actionFilter" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="all">All Actions</option>
                            <option value="created">Created</option>
                            <option value="updated">Updated</option>
                            <option value="deleted">Deleted</option>
                            <option value="restricted">Restricted</option>
                            <option value="unrestricted">Unrestricted</option>
                        </select>
                    </div>

                    <!-- Date From -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">From Date</label>
                        <input type="date" id="dateFrom" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <!-- Date To -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">To Date</label>
                        <input type="date" id="dateTo" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>

                <div class="flex items-end space-x-2 mt-4">
                    <button onclick="applyFilters()" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors duration-200">
                        Apply Filters
                    </button>
                    <button onclick="resetFilters()" 
                        class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-lg transition-colors duration-200">
                        Reset
                    </button>
                </div>
            </div>
        </div>

        <!-- Activity Logs Table -->
        <div class="bg-white rounded-lg shadow">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                User
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Action
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Description
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                IP Address
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Date & Time
                            </th>
                        </tr>
                    </thead>
                    <tbody id="logsTableBody" class="bg-white divide-y divide-gray-200">
                        <!-- Populated dynamically -->
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="bg-gray-50 px-6 py-4 flex items-center justify-between border-t border-gray-200">
                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-700">
                            Showing <span class="font-medium" id="showingFrom">0</span> to 
                            <span class="font-medium" id="showingTo">0</span> of 
                            <span class="font-medium" id="totalCount">0</span> results
                        </p>
                    </div>
                    <div>
                        <nav id="paginationNav" class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                            <!-- Populated dynamically -->
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
    <script>
        let currentPage = 1;
        let selectedUserId = null;
        let allLogs = [];

        $(document).ready(function() {
            loadActivityLogs();
            loadStats();
            setupEventListeners();
        });

        function setupEventListeners() {
            $('#actionFilter').on('change', applyFilters);
            $('#dateFrom, #dateTo').on('change', applyFilters);
        }

        function loadActivityLogs() {
            const params = {
                page: currentPage,
                per_page: 20
            };

            // Add user filter if specific user is selected
            if (selectedUserId) {
                params.user_id = selectedUserId;
            }

            // Only add filters if they have values other than 'all' or empty
            const actionFilter = $('#actionFilter').val();
            const dateFrom = $('#dateFrom').val();
            const dateTo = $('#dateTo').val();
            
            if (actionFilter && actionFilter !== 'all') {
                params.action = actionFilter;
            }
            
            if (dateFrom) {
                params.date_from = dateFrom;
            }
            
            if (dateTo) {
                params.date_to = dateTo;
            }

            $.get('<?php echo e(route("admin.activity-logs.data")); ?>', params, function(response) {
                console.log('Activity logs response:', response);
                renderLogsTable(response.data);
                renderPagination(response);
            }).fail(function(error) {
                console.error('Error loading activity logs:', error);
                $('#logsTableBody').html(`
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-red-500">
                            Error loading activity logs. Please try again.
                        </td>
                    </tr>
                `);
            });
        }

        function renderLogsTable(logs) {
            const tbody = $('#logsTableBody');
            tbody.empty();

            if (logs.length === 0) {
                tbody.append(`
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <p class="text-lg font-medium">No activity logs found</p>
                        </td>
                    </tr>
                `);
                return;
            }

            logs.forEach(log => {
                tbody.append(renderLogRow(log));
            });
        }

        function renderLogRow(log) {
            const actionColors = {
                'created': 'bg-green-100 text-green-800',
                'updated': 'bg-blue-100 text-blue-800',
                'deleted': 'bg-red-100 text-red-800',
                'restricted': 'bg-orange-100 text-orange-800',
                'unrestricted': 'bg-green-100 text-green-800'
            };

            const date = new Date(log.created_at);
            const formattedDate = date.toLocaleString();

            // Make user name clickable only if we're not already viewing that user's logs
            const userNameHtml = selectedUserId === (log.user ? log.user.id : null) 
                ? `<div class="text-sm font-medium text-gray-900">${log.user ? log.user.name : 'Unknown'}</div>`
                : `<div class="text-sm font-medium text-blue-600 hover:text-blue-800 cursor-pointer" onclick="viewUserLogs(${log.user ? log.user.id : 'null'}, '${log.user ? log.user.name : 'Unknown'}', '${log.user ? log.user.email : 'N/A'}')">${log.user ? log.user.name : 'Unknown'}</div>`;

            return `
                <tr class="hover:bg-gray-50 transition-colors duration-150">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-semibold">
                                ${log.user ? log.user.name.charAt(0).toUpperCase() : '?'}
                            </div>
                            <div class="ml-4">
                                ${userNameHtml}
                                <div class="text-sm text-gray-500">${log.user ? log.user.email : 'N/A'}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full ${actionColors[log.action] || 'bg-gray-100 text-gray-800'}">
                            ${log.action.toUpperCase()}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-900">${log.description}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        ${log.ip_address || 'N/A'}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        ${formattedDate}
                    </td>
                </tr>
            `;
        }

        function viewUserLogs(userId, userName, userEmail) {
            if (!userId) return;
            
            selectedUserId = userId;
            currentPage = 1;
            
            // Show user info banner
            $('#userInfoBanner').show();
            $('#backButton').show();
            $('#userAvatar').text(userName.charAt(0).toUpperCase());
            $('#userName').text(userName);
            $('#userEmail').text(userEmail);
            
            // Reload logs
            loadActivityLogs();
            loadStats();
        }

        function showAllLogs() {
            selectedUserId = null;
            currentPage = 1;
            
            // Hide user info banner
            $('#userInfoBanner').hide();
            $('#backButton').hide();
            
            // Reload logs
            loadActivityLogs();
            loadStats();
        }

        function renderPagination(response) {
            $('#showingFrom').text(response.from || 0);
            $('#showingTo').text(response.to || 0);
            $('#totalCount').text(response.total || 0);

            const nav = $('#paginationNav');
            nav.empty();

            if (response.last_page <= 1) return;

            nav.append(`
                <button onclick="changePage(${response.current_page - 1})" 
                    ${response.current_page === 1 ? 'disabled' : ''}
                    class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 ${response.current_page === 1 ? 'cursor-not-allowed opacity-50' : ''}">
                    Previous
                </button>
            `);

            for (let i = 1; i <= response.last_page; i++) {
                if (i === 1 || i === response.last_page || (i >= response.current_page - 2 && i <= response.current_page + 2)) {
                    nav.append(`
                        <button onclick="changePage(${i})" 
                            class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium ${i === response.current_page ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50'}">
                            ${i}
                        </button>
                    `);
                }
            }

            nav.append(`
                <button onclick="changePage(${response.current_page + 1})" 
                    ${response.current_page === response.last_page ? 'disabled' : ''}
                    class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 ${response.current_page === response.last_page ? 'cursor-not-allowed opacity-50' : ''}">
                    Next
                </button>
            `);
        }

        function changePage(page) {
            currentPage = page;
            loadActivityLogs();
        }

        function applyFilters() {
            currentPage = 1;
            loadActivityLogs();
        }

        function resetFilters() {
            $('#actionFilter').val('all');
            $('#dateFrom').val('');
            $('#dateTo').val('');
            applyFilters();
        }

        function loadStats() {
            const params = { per_page: 1000 };
            
            // If viewing specific user, add user filter to stats
            if (selectedUserId) {
                params.user_id = selectedUserId;
            }
            
            $.get('<?php echo e(route("admin.activity-logs.data")); ?>', params, function(response) {
                const logs = response.data;
                const today = new Date().toDateString();
                const weekAgo = new Date(Date.now() - 7 * 24 * 60 * 60 * 1000);
                
                $('#totalActivities').text(logs.length);
                $('#todayActivities').text(logs.filter(l => new Date(l.created_at).toDateString() === today).length);
                $('#weekActivities').text(logs.filter(l => new Date(l.created_at) >= weekAgo).length);
                $('#activeUsers').text(new Set(logs.map(l => l.user_id)).size);
            });
        }
    </script>
    <?php $__env->stopPush(); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal91fdd17964e43374ae18c674f95cdaa3)): ?>
<?php $attributes = $__attributesOriginal91fdd17964e43374ae18c674f95cdaa3; ?>
<?php unset($__attributesOriginal91fdd17964e43374ae18c674f95cdaa3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal91fdd17964e43374ae18c674f95cdaa3)): ?>
<?php $component = $__componentOriginal91fdd17964e43374ae18c674f95cdaa3; ?>
<?php unset($__componentOriginal91fdd17964e43374ae18c674f95cdaa3); ?>
<?php endif; ?><?php /**PATH C:\Users\Innotech\Desktop\Event\resources\views/admin/activity-logs/index.blade.php ENDPATH**/ ?>