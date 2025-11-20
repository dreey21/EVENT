<x-admin-layout>
    <div class="container mx-auto px-4 py-6">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('admin.departments.index') }}" 
                class="inline-flex items-center text-blue-600 hover:text-blue-800">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Back to Departments
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Department Info Card -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-center mb-6">
                        <div class="w-24 h-24 bg-blue-600 rounded-full flex items-center justify-center text-white text-3xl font-bold mx-auto mb-4">
                            {{ substr($department->code, 0, 2) }}
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $department->name }}</h2>
                        <p class="text-gray-600">{{ $department->code }}</p>
                        
                        @if($department->is_active)
                            <span class="inline-block mt-3 px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold">
                                Active
                            </span>
                        @else
                            <span class="inline-block mt-3 px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-semibold">
                                Inactive
                            </span>
                        @endif
                    </div>

                    <div class="space-y-4 border-t border-gray-200 pt-6">
                        @if($department->description)
                        <div>
                            <label class="text-sm font-medium text-gray-500">Description</label>
                            <p class="text-gray-900 mt-1">{{ $department->description }}</p>
                        </div>
                        @endif

                        <div>
                            <label class="text-sm font-medium text-gray-500">Department Manager</label>
                            <p class="text-gray-900 font-medium">
                                @if($department->manager)
                                    {{ $department->manager->name }}
                                    <span class="block text-sm text-gray-500 font-normal">{{ $department->manager->email }}</span>
                                @else
                                    <span class="text-gray-400">No Manager Assigned</span>
                                @endif
                            </p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-500">Total Members</label>
                            <p class="text-gray-900 font-medium">{{ $department->users->count() }} users</p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-500">Created</label>
                            <p class="text-gray-900">{{ $department->created_at->format('M d, Y') }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-500">Last Updated</label>
                            <p class="text-gray-900">{{ $department->updated_at->diffForHumans() }}</p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-6 space-y-2">
                        <button onclick="editDepartment()" 
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                            Edit Department
                        </button>

                        @if($department->is_active)
                            <button onclick="deactivateDepartment()" 
                                class="w-full bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                                Deactivate Department
                            </button>
                        @else
                            <button onclick="activateDepartment()" 
                                class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                                Activate Department
                            </button>
                        @endif

                        <button onclick="deleteDepartment()" 
                            class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                            Delete Department
                        </button>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Department Users -->
                <div class="bg-white rounded-lg shadow">
                    <div class="p-6 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900">Department Members</h3>
                            <button onclick="assignUser()" 
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition-colors duration-200">
                                Assign User
                            </button>
                        </div>
                    </div>

                    <div class="p-6">
                        @if($department->users->count() > 0)
                            <div class="space-y-4">
                                @foreach($department->users as $user)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors duration-150">
                                    <div class="flex items-center space-x-4">
                                        <div class="flex-shrink-0 h-12 w-12 rounded-full bg-blue-600 flex items-center justify-center text-white font-semibold">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="flex items-center space-x-2">
                                                <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                                                @if($user->id === $department->manager_id)
                                                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                                                        Manager
                                                    </span>
                                                @endif
                                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 capitalize">
                                                    {{ str_replace('_', ' ', $user->role) }}
                                                </span>
                                            </div>
                                            <p class="text-sm text-gray-500">{{ $user->email }}</p>
                                            <p class="text-xs text-gray-400 mt-1">
                                                {{ $user->activity_logs_count ?? 0 }} activities
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ route('admin.user-management.show', $user) }}" 
                                            class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                            View Profile
                                        </a>
                                        <button onclick="removeUser({{ $user->id }})" 
                                            class="text-red-600 hover:text-red-800 text-sm font-medium">
                                            Remove
                                        </button>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-12 text-gray-500">
                                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                                <p class="text-lg font-medium">No members yet</p>
                                <p class="text-sm mt-1">Assign users to this department</p>
                                <button onclick="assignUser()" 
                                    class="mt-4 text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    Assign First User
                                </button>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Department Statistics -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Total Members</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $department->users->count() }}</p>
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
                                <p class="text-gray-500 text-sm">Active Users</p>
                                <p class="text-2xl font-bold text-gray-900">
                                    {{ $department->users->where('is_restricted', false)->count() }}
                                </p>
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
                                <p class="text-gray-500 text-sm">Restricted</p>
                                <p class="text-2xl font-bold text-gray-900">
                                    {{ $department->users->where('is_restricted', true)->count() }}
                                </p>
                            </div>
                            <div class="bg-red-100 p-3 rounded-lg">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function editDepartment() {
            window.location.href = '{{ route("admin.departments.index") }}';
        }

        function assignUser() {
            $.get('{{ route("admin.user-management.data") }}?per_page=1000', function(response) {
                const users = response.data.filter(u => u.department_id !== {{ $department->id }});
                
                if (users.length === 0) {
                    Swal.fire({
                        icon: 'info',
                        title: 'No Available Users',
                        text: 'All users are already assigned to departments'
                    });
                    return;
                }

                const options = users.map(u => 
                    `<option value="${u.id}">${u.name} (${u.email}) - ${u.role}</option>`
                ).join('');
                
                Swal.fire({
                    title: 'Assign User to Department',
                    html: `
                        <div class="text-left">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Select User</label>
                            <select id="userId" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                                <option value="">Choose a user...</option>
                                ${options}
                            </select>
                        </div>
                    `,
                    showCancelButton: true,
                    confirmButtonText: 'Assign',
                    preConfirm: () => {
                        const userId = $('#userId').val();
                        if (!userId) {
                            Swal.showValidationMessage('Please select a user');
                            return false;
                        }
                        return userId;
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `{{ route('admin.user-management.index') }}/${result.value}`,
                            method: 'PUT',
                            data: {
                                department_id: {{ $department->id }},
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'User Assigned',
                                    timer: 2000,
                                    showConfirmButton: false
                                }).then(() => location.reload());
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: xhr.responseJSON?.message || 'Failed to assign user'
                                });
                            }
                        });
                    }
                });
            });
        }

        function removeUser(userId) {
            Swal.fire({
                title: 'Remove User from Department?',
                text: 'This will unassign the user from this department.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'Yes, remove',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `{{ route('admin.user-management.index') }}/${userId}`,
                        method: 'PUT',
                        data: {
                            department_id: null,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'User Removed',
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => location.reload());
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: xhr.responseJSON?.message || 'Failed to remove user'
                            });
                        }
                    });
                }
            });
        }

        function deactivateDepartment() {
            Swal.fire({
                title: 'Deactivate Department?',
                text: 'Users will still be assigned but the department will be marked as inactive.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f59e0b',
                confirmButtonText: 'Yes, deactivate',
            }).then((result) => {
                if (result.isConfirmed) {
                    updateDepartmentStatus(false);
                }
            });
        }

        function activateDepartment() {
            updateDepartmentStatus(true);
        }

        function updateDepartmentStatus(isActive) {
            $.ajax({
                url: '{{ route("admin.departments.index") }}/{{ $department->id }}',
                method: 'PUT',
                data: {
                    is_active: isActive,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: isActive ? 'Department Activated' : 'Department Deactivated',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => location.reload());
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: xhr.responseJSON?.message || 'Failed to update status'
                    });
                }
            });
        }

        function deleteDepartment() {
            Swal.fire({
                title: 'Delete Department?',
                text: 'This will unassign all users. This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'Yes, delete it',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("admin.departments.index") }}/{{ $department->id }}',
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
                            }).then(() => {
                                window.location.href = '{{ route("admin.departments.index") }}';
                            });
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
    </script>
    @endpush
</x-admin-layout>