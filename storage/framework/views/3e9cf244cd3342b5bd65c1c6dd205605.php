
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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="container mx-auto px-4 py-6">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">User Management</h1>
                <p class="text-gray-600 mt-1">Manage users, roles, and permissions</p>
            </div>
            <?php if(auth()->user()->canManage()): ?>
                <button onclick="openCreateUserModal()" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg flex items-center space-x-2 transition-colors duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    <span>Add New User</span>
                </button>
            <?php endif; ?>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Users</p>
                        <p class="text-2xl font-bold text-gray-900" id="totalUsers">0</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Admins</p>
                        <p class="text-2xl font-bold text-gray-900" id="adminCount">0</p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Regular Users</p>
                        <p class="text-2xl font-bold text-gray-900" id="userCount">0</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Restricted</p>
                        <p class="text-2xl font-bold text-gray-900" id="restrictedCount">0</p>
                    </div>
                    <div class="bg-red-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters & Search -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Search -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Search Users</label>
                        <input type="text" id="searchInput" placeholder="Search by name or email..." 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <!-- Role Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                        <select id="roleFilter" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="all">All Roles</option>
                            <?php if(auth()->user()->isSuperAdmin()): ?>
                                <option value="super_admin">Super Admin</option>
                            <?php endif; ?>
                            <?php if(auth()->user()->hasRole(['admin', 'super_admin'])): ?>
                                <option value="admin">Admin</option>
                                <option value="facility_manager">Facility Manager</option>
                                <option value="viewer">Viewer</option>
                            <?php endif; ?>
                            <option value="user">User</option>
                        </select>
                    </div>

                    <!-- Department Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                        <select id="departmentFilter" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="all">All Departments</option>
                            <!-- Populated dynamically -->
                        </select>
                    </div>
                </div>

                <!-- Additional Filters -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Restriction Status</label>
                        <select id="restrictionFilter" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="all">All Users</option>
                            <option value="restricted">Restricted Only</option>
                            <option value="active">Active Only</option>
                        </select>
                    </div>

                    <div class="flex items-end space-x-2">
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
        </div>

        <!-- Users Table -->
        <div class="bg-white rounded-lg shadow">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                User
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Role
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Department
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Activity
                            </th>
                            <?php if(auth()->user()->canManage()): ?>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody id="usersTableBody" class="bg-white divide-y divide-gray-200">
                        <!-- Populated dynamically -->
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="bg-gray-50 px-6 py-4 flex items-center justify-between border-t border-gray-200">
                <div class="flex-1 flex justify-between sm:hidden">
                    <button id="prevPageMobile" 
                        class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Previous
                    </button>
                    <button id="nextPageMobile" 
                        class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Next
                    </button>
                </div>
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

    <!-- Create/Edit User Modal -->
    <?php if(auth()->user()->canManage()): ?>
    <div id="userModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-semibold text-gray-900" id="modalTitle">Add New User</h3>
                    <button onclick="closeUserModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <form id="userForm" class="p-6 space-y-6">
                <input type="hidden" id="userId">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                        <input type="text" id="userName" required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                        <input type="email" id="userEmail" required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <!-- Role -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Role *</label>
                        <select id="userRole" required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Select Role</option>
                            <option value="user">User</option>
                            <?php if(auth()->user()->hasRole(['admin', 'super_admin'])): ?>
                                <option value="admin">Admin</option>
                                <option value="facility_manager">Facility Manager</option>
                                <option value="viewer">Viewer</option>
                            <?php endif; ?>
                            <?php if(auth()->user()->isSuperAdmin()): ?>
                                <option value="super_admin">Super Admin</option>
                            <?php endif; ?>
                        </select>
                    </div>

                    <!-- Department -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                        <select id="userDepartment" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">No Department</option>
                            <!-- Populated dynamically -->
                        </select>
                    </div>

                    <!-- Password (for create only) -->
                    <div id="passwordField">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password *</label>
                        <input type="password" id="userPassword" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <!-- Confirm Password -->
                    <div id="confirmPasswordField">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Confirm Password *</label>
                        <input type="password" id="userPasswordConfirm" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>

                <!-- Role Description -->
                <div id="roleDescription" class="bg-blue-50 border border-blue-200 rounded-lg p-4 hidden">
                    <p class="text-sm text-blue-800"></p>
                </div>

                <!-- Actions -->
                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                    <button type="button" onclick="closeUserModal()" 
                        class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                        Cancel
                    </button>
                    <button type="submit" 
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200">
                        Save User
                    </button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

   <?php $__env->startPush('scripts'); ?>
<script>
    let currentPage = 1;
    let currentFilters = {};
    let departments = [];
    const canManage = <?php echo e(auth()->user()->canManage() ? 'true' : 'false'); ?>;
    const isAdmin = <?php echo e(auth()->user()->isAdmin() ? 'true' : 'false'); ?>;
    const isSuperAdmin = <?php echo e(auth()->user()->isSuperAdmin() ? 'true' : 'false'); ?>;

    // Make functions globally accessible for onclick handlers
    <?php if(auth()->user()->canManage()): ?>
    window.openCreateUserModal = function() {
        $('#modalTitle').text('Add New User');
        $('#userId').val('');
        $('#userForm')[0].reset();
        $('#passwordField').show().find('input').prop('required', true);
        $('#confirmPasswordField').show();
        $('#userModal').removeClass('hidden');
    }

    window.closeUserModal = function() {
        $('#userModal').addClass('hidden');
    }

    window.editUser = function(id) {
        $.get(`<?php echo e(route('admin.user-management.index')); ?>/${id}/edit`, function(user) {
            $('#modalTitle').text('Edit User');
            $('#userId').val(user.id);
            $('#userName').val(user.name);
            $('#userEmail').val(user.email);
            $('#userRole').val(user.role);
            $('#userDepartment').val(user.department_id || '');
            $('#passwordField').hide().find('input').prop('required', false);
            $('#confirmPasswordField').hide();
            $('#userModal').removeClass('hidden');
        });
    }

    window.restrictUser = function(id) {
        Swal.fire({
            title: 'Restrict User',
            html: `
                <div class="text-left space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Reason *</label>
                        <textarea id="restrictReason" class="w-full px-3 py-2 border border-gray-300 rounded-lg" rows="3" required></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Restriction Type *</label>
                        <select id="restrictionType" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="temporary">Temporary</option>
                            <option value="permanent">Permanent</option>
                        </select>
                    </div>
                    <div id="restrictUntilField">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Restrict Until *</label>
                        <input type="datetime-local" id="restrictUntil" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: 'Restrict User',
            confirmButtonColor: '#ef4444',
            didOpen: () => {
                $('#restrictionType').on('change', function() {
                    if ($(this).val() === 'permanent') {
                        $('#restrictUntilField').hide();
                    } else {
                        $('#restrictUntilField').show();
                    }
                });
            },
            preConfirm: () => {
                const reason = $('#restrictReason').val();
                const type = $('#restrictionType').val();
                const until = $('#restrictUntil').val();

                if (!reason) {
                    Swal.showValidationMessage('Please provide a reason');
                    return false;
                }

                if (type === 'temporary' && !until) {
                    Swal.showValidationMessage('Please select end date for temporary restriction');
                    return false;
                }

                return { reason, type, until };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `<?php echo e(route('admin.user-management.index')); ?>/${id}/restrict`,
                    method: 'POST',
                    data: {
                        reason: result.value.reason,
                        restriction_type: result.value.type,
                        restricted_until: result.value.until,
                        _token: '<?php echo e(csrf_token()); ?>'
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'User Restricted',
                            text: response.message,
                            timer: 2000
                        });
                        loadUsers();
                        loadStats();
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: xhr.responseJSON.message || 'Failed to restrict user'
                        });
                    }
                });
            }
        });
    }

    window.liftRestriction = function(id) {
        Swal.fire({
            title: 'Lift Restriction',
            html: `
                <div class="text-left">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Reason (optional)</label>
                    <textarea id="liftReason" class="w-full px-3 py-2 border border-gray-300 rounded-lg" rows="3"></textarea>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: 'Lift Restriction',
            confirmButtonColor: '#10b981',
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `<?php echo e(route('admin.user-management.index')); ?>/${id}/lift-restriction`,
                    method: 'POST',
                    data: {
                        reason: $('#liftReason').val(),
                        _token: '<?php echo e(csrf_token()); ?>'
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Restriction Lifted',
                            text: response.message,
                            timer: 2000
                        });
                        loadUsers();
                        loadStats();
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: xhr.responseJSON.message || 'Failed to lift restriction'
                        });
                    }
                });
            }
        });
    }

    window.deleteUser = function(id) {
        Swal.fire({
            title: 'Delete User?',
            text: 'This action cannot be undone. All user data will be permanently deleted.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            confirmButtonText: 'Yes, delete user',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `<?php echo e(route('admin.user-management.index')); ?>/${id}`,
                    method: 'DELETE',
                    data: {
                        _token: '<?php echo e(csrf_token()); ?>'
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message,
                            timer: 2000
                        });
                        loadUsers();
                        loadStats();
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: xhr.responseJSON.message || 'Failed to delete user'
                        });
                    }
                });
            }
        });
    }
    <?php endif; ?>

    window.changePage = function(page) {
        currentPage = page;
        loadUsers();
    }

    window.applyFilters = function() {
        currentPage = 1;
        loadUsers();
    }

    window.resetFilters = function() {
        $('#searchInput').val('');
        $('#roleFilter').val('all');
        $('#departmentFilter').val('all');
        $('#restrictionFilter').val('all');
        applyFilters();
    }

    $(document).ready(function() {
        loadDepartments();
        loadUsers();
        loadStats();
        setupEventListeners();
    });

    function setupEventListeners() {
        let searchTimeout;
        $('#searchInput').on('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => applyFilters(), 500);
        });

        <?php if(auth()->user()->canManage()): ?>
        $('#userRole').on('change', function() {
            showRoleDescription($(this).val());
        });

        $('#userForm').on('submit', function(e) {
            e.preventDefault();
            saveUser();
        });
        <?php endif; ?>
    }

    function loadDepartments() {
        $.get('<?php echo e(route("admin.departments.data")); ?>', function(response) {
            departments = response.data;
            populateDepartmentSelects();
        });
    }

    function populateDepartmentSelects() {
        const options = departments.map(dept => 
            `<option value="${dept.id}">${dept.name}</option>`
        ).join('');
        
        $('#departmentFilter').append(options);
        <?php if(auth()->user()->canManage()): ?>
        $('#userDepartment').append(options);
        <?php endif; ?>
    }

    function loadUsers() {
        const params = {
            page: currentPage,
            search: $('#searchInput').val(),
            role: $('#roleFilter').val(),
            department_id: $('#departmentFilter').val(),
            restriction: $('#restrictionFilter').val(),
            per_page: 15
        };

        $.get('<?php echo e(route("admin.user-management.data")); ?>', params, function(response) {
            renderUsersTable(response.data);
            renderPagination(response);
        }).fail(function(xhr, status, error) {
            console.error('AJAX Error:', error);
            console.error('Status:', status);
            console.error('Response:', xhr.responseText);
        });
    }

    function renderUsersTable(users) {
        const tbody = $('#usersTableBody');
        tbody.empty();

        if (users.length === 0) {
            const colspan = canManage ? 6 : 5;
            tbody.append(`
                <tr>
                    <td colspan="${colspan}" class="px-6 py-12 text-center text-gray-500">
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <p class="text-lg font-medium">No users found</p>
                        <p class="text-sm mt-1">Try adjusting your filters</p>
                    </td>
                </tr>
            `);
            return;
        }

        users.forEach(user => {
            tbody.append(renderUserRow(user));
        });
    }

    function renderUserRow(user) {
        const roleColors = {
            'super_admin': 'bg-purple-100 text-purple-800',
            'admin': 'bg-blue-100 text-blue-800',
            'facility_manager': 'bg-green-100 text-green-800',
            'viewer': 'bg-gray-100 text-gray-800',
            'user': 'bg-yellow-100 text-yellow-800'
        };

        const statusBadge = user.is_restricted 
            ? '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Restricted</span>'
            : '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>';

        let actionsHtml = '';
        if (canManage) {
            actionsHtml = `
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                    <a href="<?php echo e(route('admin.user-management.index')); ?>/${user.id}" 
                        class="text-blue-600 hover:text-blue-900">View</a>
                    <button onclick="editUser(${user.id})" 
                        class="text-green-600 hover:text-green-900">Edit</button>
                        ${!user.is_restricted 
                        ? `<button onclick="restrictUser(${user.id})" class="text-orange-600 hover:text-orange-900">Restrict</button>`
                        : `<button onclick="liftRestriction(${user.id})" class="text-green-600 hover:text-green-900">Lift</button>`
                    }
                    -${isAdmin ? `<button onclick="deleteUser(${user.id})" class="text-red-600 hover:text-red-900">Delete</button>` : ''}
                </td>
            `;
        }

        return `
            <tr class="hover:bg-gray-50 transition-colors duration-150">
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10">
                            <div class="h-10 w-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-semibold">
                                ${user.name.charAt(0).toUpperCase()}
                            </div>
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-medium text-gray-900">${user.name}</div>
                            <div class="text-sm text-gray-500">${user.email}</div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 text-xs font-semibold rounded-full ${roleColors[user.role] || roleColors['user']}">
                        ${user.role.replace('_', ' ').toUpperCase()}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    ${user.department ? user.department.name : '<span class="text-gray-400">No Department</span>'}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    ${statusBadge}
                    ${user.restriction_until && user.is_restricted ? 
                        `<div class="text-xs text-red-600 mt-1">Until: ${new Date(user.restriction_until).toLocaleDateString()}</div>` 
                        : ''}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    ${user.activity_logs_count || 0} actions
                </td>
                ${actionsHtml}
            </tr>
        `;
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
            } else if (i === response.current_page - 3 || i === response.current_page + 3) {
                nav.append('<span class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700">...</span>');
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

    function loadStats() {
        $.get('<?php echo e(route("admin.user-management.data")); ?>?per_page=1000', function(response) {
            const users = response.data;
            $('#totalUsers').text(users.length);
            $('#adminCount').text(users.filter(u => u.role === 'admin' || u.role === 'super_admin').length);
            $('#userCount').text(users.filter(u => u.role === 'user').length);
            $('#restrictedCount').text(users.filter(u => u.is_restricted).length);
        });
    }

    <?php if(auth()->user()->canManage()): ?>
    function saveUser() {
        const userId = $('#userId').val();
        const url = userId 
            ? `<?php echo e(route('admin.user-management.index')); ?>/${userId}`
            : '<?php echo e(route("admin.user-management.store")); ?>';
        
        const method = userId ? 'PUT' : 'POST';
        
        const data = {
            name: $('#userName').val(),
            email: $('#userEmail').val(),
            role: $('#userRole').val(),
            department_id: $('#userDepartment').val() || null,
            _token: '<?php echo e(csrf_token()); ?>'
        };

        if (!userId) {
            data.password = $('#userPassword').val();
            data.password_confirmation = $('#userPasswordConfirm').val();
        }

        $.ajax({
            url: url,
            method: method,
            data: data,
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message,
                    timer: 2000
                });
                closeUserModal();
                loadUsers();
                loadStats();
            },
            error: function(xhr) {
                const errors = xhr.responseJSON.errors;
                let errorMessage = '';
                for (let key in errors) {
                    errorMessage += errors[key][0] + '\n';
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: errorMessage
                });
            }
        });
    }

    function showRoleDescription(role) {
        const descriptions = {
            'super_admin': 'Full system access. Can manage everything including other admins.',
            'admin': 'Can manage bookings, facilities, and regular users.',
            'facility_manager': 'Can manage specific facilities and approve bookings for assigned facilities.',
            'viewer': 'Read-only access to bookings and reports. Cannot make changes.',
            'user': 'Can create and manage their own bookings.'
        };

        if (descriptions[role]) {
            $('#roleDescription p').text(descriptions[role]);
            $('#roleDescription').removeClass('hidden');
        } else {
            $('#roleDescription').addClass('hidden');
        }
    }
    <?php endif; ?>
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
<?php endif; ?><?php /**PATH C:\Users\Innotech\Desktop\Event\resources\views/admin/users/index.blade.php ENDPATH**/ ?>