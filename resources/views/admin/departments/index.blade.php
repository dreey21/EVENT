<x-admin-layout>
    <div class="container mx-auto px-4 py-6">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Department Management</h1>
                <p class="text-gray-600 mt-1">Manage departments and assign managers</p>
            </div>
            <button onclick="openCreateDepartmentModal()" 
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg flex items-center space-x-2 transition-colors duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                <span>Add Department</span>
            </button>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Departments</p>
                        <p class="text-2xl font-bold text-gray-900" id="totalDepartments">0</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Active</p>
                        <p class="text-2xl font-bold text-gray-900" id="activeDepartments">0</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">With Managers</p>
                        <p class="text-2xl font-bold text-gray-900" id="withManagers">0</p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Users</p>
                        <p class="text-2xl font-bold text-gray-900" id="totalDepartmentUsers">0</p>
                    </div>
                    <div class="bg-orange-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters & Search -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Search -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Search Departments</label>
                        <input type="text" id="searchInput" placeholder="Search by name or code..." 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <!-- Status Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select id="statusFilter" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="all">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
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

        <!-- Departments Table -->
        <div class="bg-white rounded-lg shadow">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Department
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Code
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Manager
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Users
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody id="departmentsTableBody" class="bg-white divide-y divide-gray-200">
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

    <!-- Create/Edit Department Modal -->
    <div id="departmentModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-semibold text-gray-900" id="modalTitle">Add New Department</h3>
                    <button onclick="closeDepartmentModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <form id="departmentForm" class="p-6 space-y-6">
                <input type="hidden" id="departmentId">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Department Name *</label>
                        <input type="text" id="departmentName" required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <!-- Code -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Department Code *</label>
                        <input type="text" id="departmentCode" required 
                            placeholder="e.g., BSIT, BSBA, BSCRIM"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <!-- Manager -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Department Manager</label>
                        <select id="departmentManager" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">No Manager</option>
                            <!-- Populated dynamically -->
                        </select>
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select id="departmentStatus" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="departmentDescription" rows="4" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                </div>

                <!-- Actions -->
                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                    <button type="button" onclick="closeDepartmentModal()" 
                        class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                        Cancel
                    </button>
                    <button type="submit" 
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200">
                        Save Department
                    </button>
                </div>
            </form>
        </div>
    </div>

   @push('scripts')
<script>
    let currentPage = 1;
    let users = [];

    // Make functions globally accessible for onclick handlers
    window.openCreateDepartmentModal = function() {
        $('#modalTitle').text('Add New Department');
        $('#departmentId').val('');
        $('#departmentForm')[0].reset();
        $('#departmentStatus').val('1');
        $('#departmentModal').removeClass('hidden');
    }

    window.closeDepartmentModal = function() {
        $('#departmentModal').addClass('hidden');
    }

    window.changePage = function(page) {
        currentPage = page;
        loadDepartments();
    }

    window.applyFilters = function() {
        currentPage = 1;
        loadDepartments();
    }

    window.resetFilters = function() {
        $('#searchInput').val('');
        $('#statusFilter').val('all');
        applyFilters();
    }

    window.editDepartment = function(id) {
        $.get(`{{ route('admin.departments.data') }}`, function(response) {
            const dept = response.data.find(d => d.id === id);
            if (dept) {
                $('#modalTitle').text('Edit Department');
                $('#departmentId').val(dept.id);
                $('#departmentName').val(dept.name);
                $('#departmentCode').val(dept.code);
                $('#departmentDescription').val(dept.description || '');
                $('#departmentManager').val(dept.manager_id || '');
                $('#departmentStatus').val(dept.is_active ? '1' : '0');
                $('#departmentModal').removeClass('hidden');
            }
        });
    }

    window.deleteDepartment = function(id) {
        Swal.fire({
            title: 'Delete Department?',
            text: 'This will unassign all users from this department. This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            confirmButtonText: 'Yes, delete it',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `{{ route('admin.departments.index') }}/${id}`,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                        loadDepartments();
                        loadStats();
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: xhr.responseJSON?.message || 'Failed to delete department'
                        });
                    }
                });
            }
        });
    }

    $(document).ready(function() {
        loadDepartments();
        loadStats();
        loadUsers();
        setupEventListeners();
    });

    function setupEventListeners() {
        let searchTimeout;
        $('#searchInput').on('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => applyFilters(), 500);
        });

        $('#departmentForm').on('submit', function(e) {
            e.preventDefault();
            saveDepartment();
        });
    }

    function loadUsers() {
        $.get('{{ route("admin.user-management.data") }}?per_page=1000', function(response) {
            users = response.data;
            populateManagerSelect();
        });
    }

    function populateManagerSelect() {
        const select = $('#departmentManager');
        const options = users
            .filter(u => ['admin', 'super_admin'].includes(u.role))
            .map(u => `<option value="${u.id}">${u.name} (${u.email})</option>`)
            .join('');
        select.append(options);
    }

    function loadDepartments() {
        const params = {
            page: currentPage,
            search: $('#searchInput').val(),
            status: $('#statusFilter').val(),
            per_page: 15
        };

        $.get('{{ route("admin.departments.data") }}', params, function(response) {
            renderDepartmentsTable(response.data);
            renderPagination(response);
        });
    }

    function renderDepartmentsTable(departments) {
        const tbody = $('#departmentsTableBody');
        tbody.empty();

        if (departments.length === 0) {
            tbody.append(`
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <p class="text-lg font-medium">No departments found</p>
                        <p class="text-sm mt-1">Try adjusting your filters or create a new department</p>
                    </td>
                </tr>
            `);
            return;
        }

        departments.forEach(dept => {
            tbody.append(renderDepartmentRow(dept));
        });
    }

    function renderDepartmentRow(dept) {
        const statusBadge = dept.is_active 
            ? '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>'
            : '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">Inactive</span>';

        const manager = dept.manager 
            ? `<div class="text-sm text-gray-900">${dept.manager.name}</div><div class="text-xs text-gray-500">${dept.manager.email}</div>`
            : '<span class="text-gray-400 text-sm">No Manager</span>';

        return `
            <tr class="hover:bg-gray-50 transition-colors duration-150">
                <td class="px-6 py-4">
                    <div class="text-sm font-medium text-gray-900">${dept.name}</div>
                    ${dept.description ? `<div class="text-xs text-gray-500 mt-1">${dept.description.substring(0, 50)}${dept.description.length > 50 ? '...' : ''}</div>` : ''}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 text-xs font-mono bg-gray-100 text-gray-800 rounded">${dept.code}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    ${manager}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        ${dept.users_count || 0} users
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    ${statusBadge}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                    <button onclick="editDepartment(${dept.id})" 
                        class="text-blue-600 hover:text-blue-900">Edit</button>
                    <button onclick="deleteDepartment(${dept.id})" 
                        class="text-red-600 hover:text-red-900">Delete</button>
                </td>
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
        $.get('{{ route("admin.departments.data") }}?per_page=1000', function(response) {
            const departments = response.data;
            $('#totalDepartments').text(departments.length);
            $('#activeDepartments').text(departments.filter(d => d.is_active).length);
            $('#withManagers').text(departments.filter(d => d.manager_id).length);
            $('#totalDepartmentUsers').text(departments.reduce((sum, d) => sum + (d.users_count || 0), 0));
        });
    }

    function saveDepartment() {
        const deptId = $('#departmentId').val();
        const url = deptId 
            ? `{{ route('admin.departments.index') }}/${deptId}`
            : '{{ route("admin.departments.store") }}';
        
        const method = deptId ? 'PUT' : 'POST';
        
        const data = {
            name: $('#departmentName').val(),
            code: $('#departmentCode').val().toUpperCase(),
            description: $('#departmentDescription').val(),
            manager_id: $('#departmentManager').val() || null,
            is_active: parseInt($('#departmentStatus').val()),
            _token: '{{ csrf_token() }}'
        };

        $.ajax({
            url: url,
            method: method,
            data: data,
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                });
                closeDepartmentModal();
                loadDepartments();
                loadStats();
            },
            error: function(xhr) {
                const errors = xhr.responseJSON?.errors || {};
                let errorMessage = '';
                for (let key in errors) {
                    errorMessage += errors[key][0] + '\n';
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: errorMessage || xhr.responseJSON?.message || 'Failed to save department'
                });
            }
        });
    }
</script>
@endpush
</x-admin-layout>