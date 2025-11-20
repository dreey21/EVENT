<x-admin-layout>
    <div class="container mx-auto px-4 py-6">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('admin.user-management.index') }}" 
                class="inline-flex items-center text-blue-600 hover:text-blue-800">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Back to Users
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- User Profile Card -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-center mb-6">
                        <div class="w-24 h-24 bg-blue-600 rounded-full flex items-center justify-center text-white text-3xl font-bold mx-auto mb-4">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h2>
                        <p class="text-gray-600">{{ $user->email }}</p>
                        
                        @if($user->isRestricted())
                            <span class="inline-block mt-3 px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-semibold">
                                Restricted
                            </span>
                        @else
                            <span class="inline-block mt-3 px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold">
                                Active
                            </span>
                        @endif
                    </div>

                    <div class="space-y-4 border-t border-gray-200 pt-6">
                        <div>
                            <label class="text-sm font-medium text-gray-500">Role</label>
                            <p class="text-gray-900 font-medium capitalize">{{ str_replace('_', ' ', $user->role) }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-500">Department</label>
                            <p class="text-gray-900 font-medium">
                                {{ $user->department ? $user->department->name : 'No Department' }}
                            </p>
                        </div>

                        @if($user->managedDepartment)
                        <div>
                            <label class="text-sm font-medium text-gray-500">Department Manager Of</label>
                            <p class="text-gray-900 font-medium">{{ $user->managedDepartment->name }}</p>
                        </div>
                        @endif

                        <div>
                            <label class="text-sm font-medium text-gray-500">Member Since</label>
                            <p class="text-gray-900">{{ $user->created_at->format('M d, Y') }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-500">Total Activity</label>
                            <p class="text-gray-900 font-medium">{{ $user->activityLogs->count() }} actions</p>
                        </div>
                    </div>

                    <!-- Action Buttons - Only for Admin and Super Admin -->
                    @if(auth()->user()->hasRole(['admin', 'super_admin']))
                    <div class="mt-6 space-y-2">
                        <button onclick="editUser({{ $user->id }})" 
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                            Edit User
                        </button>

                        @if(!$user->isRestricted())
                            <button onclick="restrictUser({{ $user->id }})" 
                                class="w-full bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                                Restrict User
                            </button>
                        @else
                            <button onclick="liftRestriction({{ $user->id }})" 
                                class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                                Lift Restriction
                            </button>
                        @endif

                        @if($user->isFacilityManager() && auth()->user()->isSuperAdmin())
                            <button onclick="manageFacilityPermissions()" 
                                class="w-full bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                                Manage Facility Permissions
                            </button>
                        @endif
                    </div>
                    @endif
                </div>

                <!-- Restriction Info -->
                @if($user->activeRestriction)
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mt-6">
                    <h3 class="text-lg font-semibold text-red-800 mb-2">Active Restriction</h3>
                    <div class="space-y-2 text-sm">
                        <div>
                            <span class="text-red-700 font-medium">Reason:</span>
                            <p class="text-red-900">{{ $user->activeRestriction->reason }}</p>
                        </div>
                        <div>
                            <span class="text-red-700 font-medium">Restricted By:</span>
                            <p class="text-red-900">{{ $user->activeRestriction->restrictedBy->name }}</p>
                        </div>
                        <div>
                            <span class="text-red-700 font-medium">Date:</span>
                            <p class="text-red-900">{{ $user->activeRestriction->restricted_from->format('M d, Y') }}</p>
                        </div>
                        @if(!$user->activeRestriction->is_permanent)
                        <div>
                            <span class="text-red-700 font-medium">Until:</span>
                            <p class="text-red-900">{{ $user->activeRestriction->restricted_until->format('M d, Y') }}</p>
                        </div>
                        @else
                        <div>
                            <span class="inline-block px-2 py-1 bg-red-200 text-red-800 rounded text-xs font-semibold">
                                PERMANENT
                            </span>
                        </div>
                        @endif
                    </div>
                </div>
                @endif
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Tabs -->
                <div class="bg-white rounded-lg shadow">
                    <div class="border-b border-gray-200">
                        <nav class="flex -mb-px">
                            <button onclick="switchTab('activity', event)" 
                                class="tab-button active px-6 py-3 border-b-2 border-blue-600 font-medium text-sm text-blue-600 transition-colors duration-200">
                                Activity Log
                            </button>
                            <button onclick="switchTab('restrictions', event)" 
                                class="tab-button px-6 py-3 border-b-2 border-transparent font-medium text-sm text-gray-500 transition-colors duration-200">
                                Restriction History
                            </button>
                            @if($user->isFacilityManager() && auth()->user()->hasRole(['admin', 'super_admin']))
                            <button onclick="switchTab('permissions', event)" 
                                class="tab-button px-6 py-3 border-b-2 border-transparent font-medium text-sm text-gray-500 transition-colors duration-200">
                                Facility Permissions
                            </button>
                            @endif
                        </nav>
                    </div>

                    <!-- Activity Log Tab -->
                    <div id="activity-tab" class="tab-content p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Activity</h3>
                        <div class="space-y-4">
                            @forelse($activityLogs as $log)
                            <div class="flex items-start space-x-3 p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                                <div class="flex-shrink-0">
                                    @php
                                        $action = strtolower($log->action);
                                    @endphp
                                    
                                    @if(str_contains($action, 'creat'))
                                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                            </svg>
                                        </div>
                                    @elseif(str_contains($action, 'updat') || str_contains($action, 'edit'))
                                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </div>
                                    @elseif(str_contains($action, 'delet'))
                                        <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                                            <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </div>
                                    @elseif(str_contains($action, 'restrict'))
                                        <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center">
                                            <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                            </svg>
                                        </div>
                                    @elseif(str_contains($action, 'unrestrict') || str_contains($action, 'lift'))
                                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </div>
                                    @else
                                        <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-gray-900 font-medium">{{ $log->description }}</p>
                                    <div class="flex items-center space-x-4 text-xs text-gray-500 mt-1">
                                        <span class="flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            {{ $log->created_at->diffForHumans() }}
                                        </span>
                                        @if($log->ip_address)
                                        <span class="flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                            </svg>
                                            {{ $log->ip_address }}
                                        </span>
                                        @endif
                                        <span class="px-2 py-0.5 bg-gray-200 text-gray-700 rounded text-xs font-medium">
                                            {{ ucwords(str_replace('_', ' ', $log->action)) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-12 text-gray-500">
                                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <p class="text-lg font-medium">No activity recorded yet</p>
                                <p class="text-sm mt-1">Activity will appear here once the user performs actions</p>
                            </div>
                            @endforelse
                        </div>

                        @if($activityLogs->hasPages())
                        <div class="mt-6 border-t border-gray-200 pt-4">
                            {{ $activityLogs->links() }}
                        </div>
                        @endif
                    </div>

                    <!-- Restrictions Tab -->
                    <div id="restrictions-tab" class="tab-content p-6 hidden">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Restriction History</h3>
                        <div class="space-y-4">
                            @forelse($restrictions as $restriction)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-start justify-between mb-3">
                                    <div>
                                        <span class="inline-block px-2 py-1 text-xs font-semibold rounded {{ $restriction->is_active ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ $restriction->is_active ? 'ACTIVE' : 'LIFTED' }}
                                        </span>
                                        @if($restriction->is_permanent)
                                        <span class="inline-block ml-2 px-2 py-1 text-xs font-semibold rounded bg-red-200 text-red-900">
                                            PERMANENT
                                        </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-gray-500">
                                        {{ $restriction->created_at->format('M d, Y H:i') }}
                                    </p>
                                </div>
                                
                                <div class="space-y-2 text-sm">
                                    <div>
                                        <span class="font-medium text-gray-700">Reason:</span>
                                        <p class="text-gray-900 mt-1">{{ $restriction->reason }}</p>
                                    </div>
                                    
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <span class="font-medium text-gray-700">Restricted By:</span>
                                            <p class="text-gray-900">{{ $restriction->restrictedBy->name ?? 'System' }}</p>
                                        </div>
                                        
                                        @if(!$restriction->is_permanent && $restriction->restricted_until)
                                        <div>
                                            <span class="font-medium text-gray-700">Until:</span>
                                            <p class="text-gray-900">{{ \Carbon\Carbon::parse($restriction->restricted_until)->format('M d, Y H:i') }}</p>
                                        </div>
                                        @endif
                                    </div>

                                    @if(!$restriction->is_active && $restriction->lifted_at)
                                    <div class="mt-3 pt-3 border-t border-gray-200">
                                        <span class="font-medium text-gray-700">Lifted:</span>
                                        <p class="text-gray-900">
                                            {{ \Carbon\Carbon::parse($restriction->lifted_at)->format('M d, Y H:i') }} 
                                            @if($restriction->liftedBy)
                                                by {{ $restriction->liftedBy->name }}
                                            @endif
                                        </p>
                                        @if($restriction->lifted_reason)
                                        <p class="text-gray-600 text-xs mt-1">{{ $restriction->lifted_reason }}</p>
                                        @endif
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-12 text-gray-500">
                                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p>No restrictions on record</p>
                            </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Facility Permissions Tab -->
                    @if($user->isFacilityManager() && auth()->user()->hasRole(['admin', 'super_admin']))
                    <div id="permissions-tab" class="tab-content p-6 hidden">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">Facility Permissions</h3>
                            @if(auth()->user()->isSuperAdmin())
                            <button onclick="addFacilityPermission()" 
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition-colors duration-200">
                                Add Permission
                            </button>
                            @endif
                        </div>
                        
                        <div id="facilityPermissionsList" class="space-y-3">
                            @forelse($facilityPermissions as $permission)
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $permission->facility->name }}</p>
                                    <div class="flex space-x-4 mt-2">
                                        <label class="flex items-center text-sm text-gray-600">
                                            <input type="checkbox" {{ $permission->can_view ? 'checked' : '' }} disabled class="mr-2">
                                            Can View
                                        </label>
                                        <label class="flex items-center text-sm text-gray-600">
                                            <input type="checkbox" {{ $permission->can_approve ? 'checked' : '' }} disabled class="mr-2">
                                            Can Approve
                                        </label>
                                    </div>
                                </div>
                                @if(auth()->user()->isSuperAdmin())
                                <button onclick="removeFacilityPermission({{ $permission->id }}, {{ $permission->facility->id }})" 
                                    class="text-red-600 hover:text-red-800">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                                @endif
                            </div>
                            @empty
                            <div class="text-center py-12 text-gray-500">
                                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                <p>No facility permissions assigned</p>
                                @if(auth()->user()->isSuperAdmin())
                                <button onclick="addFacilityPermission()" 
                                    class="mt-4 text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    Add Permission
                                </button>
                                @endif
                            </div>
                            @endforelse
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Global variables
        const userId = {{ $user->id }};
        const csrfToken = '{{ csrf_token() }}';
        const canManage = {{ auth()->user()->hasRole(['admin', 'super_admin']) ? 'true' : 'false' }};
        const isAdmin = {{ auth()->user()->isAdmin() ? 'true' : 'false' }};
        const isSuperAdmin = {{ auth()->user()->isSuperAdmin() ? 'true' : 'false' }};
        const urls = {
            facilities: '{{ route("admin.facilities.data") }}',
            facilityPermissions: '{{ route("admin.user-management.index") }}/{{ $user->id }}/facility-permissions',
            restrictUser: '{{ route("admin.user-management.index") }}/{{ $user->id }}/restrict',
            liftRestriction: '{{ route("admin.user-management.index") }}/{{ $user->id }}/lift-restriction',
            userManagement: '{{ route("admin.user-management.index") }}'
        };

        // Tab switching
        window.switchTab = function(tabName, event) {
            $('.tab-content').addClass('hidden');
            $('.tab-button').removeClass('active border-blue-600 text-blue-600')
                           .addClass('border-transparent text-gray-500');
            
            $(`#${tabName}-tab`).removeClass('hidden');
            
            if (event && event.currentTarget) {
                $(event.currentTarget).addClass('active border-blue-600 text-blue-600')
                                     .removeClass('border-transparent text-gray-500');
            }
        };

        // Edit User
        window.editUser = function(id) {
            if (!canManage) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Access Denied',
                    text: 'You do not have permission to edit users.'
                });
                return;
            }
            
            // Fetch user data and show edit modal
            $.get(`${urls.userManagement}/${id}/edit`, function(user) {
                Swal.fire({
                    title: 'Edit User',
                    html: `
                        <div class="text-left space-y-4" style="text-align: left;">
                            <div style="margin-bottom: 16px;">
                                <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Full Name *</label>
                                <input type="text" id="swal-name" value="${user.name}" style="width: 100%; padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;" required>
                            </div>
                            <div style="margin-bottom: 16px;">
                                <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Email *</label>
                                <input type="email" id="swal-email" value="${user.email}" style="width: 100%; padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;" required>
                            </div>
                            <div style="margin-bottom: 16px;">
                                <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Role *</label>
                                <select id="swal-role" style="width: 100%; padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;" required>
                                    <option value="">Select Role</option>
                                    <option value="user" ${user.role === 'user' ? 'selected' : ''}>User</option>
                                    ${isAdmin || isSuperAdmin ? `
                                        <option value="admin" ${user.role === 'admin' ? 'selected' : ''}>Admin</option>
                                        <option value="facility_manager" ${user.role === 'facility_manager' ? 'selected' : ''}>Facility Manager</option>
                                        <option value="viewer" ${user.role === 'viewer' ? 'selected' : ''}>Viewer</option>
                                    ` : ''}
                                    ${isSuperAdmin ? `
                                        <option value="super_admin" ${user.role === 'super_admin' ? 'selected' : ''}>Super Admin</option>
                                    ` : ''}
                                </select>
                            </div>
                            <div style="margin-bottom: 16px;">
                                <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Department</label>
                                <select id="swal-department" style="width: 100%; padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;">
                                    <option value="">No Department</option>
                                </select>
                            </div>
                        </div>
                    `,
                    width: '600px',
                    showCancelButton: true,
                    confirmButtonText: 'Save Changes',
                    confirmButtonColor: '#3b82f6',
                    cancelButtonText: 'Cancel',
                    didOpen: () => {
                        // Load departments
                        $.get('{{ route("admin.departments.data") }}', function(response) {
                            const departments = response.data || response;
                            departments.forEach(dept => {
                                $('#swal-department').append(
                                    `<option value="${dept.id}" ${user.department_id == dept.id ? 'selected' : ''}>${dept.name}</option>`
                                );
                            });
                        });
                    },
                    preConfirm: () => {
                        const name = $('#swal-name').val().trim();
                        const email = $('#swal-email').val().trim();
                        const role = $('#swal-role').val();
                        const departmentId = $('#swal-department').val();

                        if (!name) {
                            Swal.showValidationMessage('Please enter a name');
                            return false;
                        }

                        if (!email) {
                            Swal.showValidationMessage('Please enter an email');
                            return false;
                        }

                        if (!role) {
                            Swal.showValidationMessage('Please select a role');
                            return false;
                        }

                        return {
                            name,
                            email,
                            role,
                            department_id: departmentId || null
                        };
                    }
                }).then((result) => {
                    if (result.isConfirmed && result.value) {
                        $.ajax({
                            url: `${urls.userManagement}/${id}`,
                            method: 'PUT',
                            data: {
                                ...result.value,
                                _token: csrfToken
                            },
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success!',
                                    text: response.message || 'User updated successfully',
                                    timer: 2000,
                                    showConfirmButton: false
                                }).then(() => {
                                    location.reload();
                                });
                            },
                            error: function(xhr) {
                                const errors = xhr.responseJSON?.errors;
                                let errorMessage = xhr.responseJSON?.message || 'Failed to update user';
                                
                                if (errors) {
                                    errorMessage = Object.values(errors).flat().join('\n');
                                }
                                
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: errorMessage
                                });
                            }
                        });
                    }
                });
            }).fail(function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to load user data'
                });
            });
        };

        // Manage Facility Permissions
        window.manageFacilityPermissions = function() {
            $('[onclick*="permissions"]').click();
        };

        // Restrict User
        window.restrictUser = function(id) {
            if (!canManage) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Access Denied',
                    text: 'You do not have permission to restrict users.'
                });
                return;
            }

            Swal.fire({
                title: 'Restrict User',
                html: `
                    <div class="text-left space-y-4" style="text-align: left;">
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Reason *</label>
                            <textarea id="swal-reason" style="width: 100%; padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;" rows="3" placeholder="Enter reason for restriction..."></textarea>
                        </div>
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Restriction Type *</label>
                            <select id="swal-type" style="width: 100%; padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;">
                                <option value="temporary">Temporary</option>
                                <option value="permanent">Permanent</option>
                            </select>
                        </div>
                        <div id="swal-date-field" style="margin-bottom: 16px;">
                            <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Restrict Until *</label>
                            <input type="datetime-local" id="swal-until" style="width: 100%; padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;" min="${new Date().toISOString().slice(0, 16)}">
                        </div>
                        <div style="background-color: #fef3c7; border: 1px solid #fcd34d; border-radius: 8px; padding: 12px;">
                            <p style="font-size: 14px; color: #92400e; margin: 0;">
                                <strong>Note:</strong> Restricted users cannot create new bookings or access the system.
                            </p>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: 'Restrict User',
                confirmButtonColor: '#ef4444',
                cancelButtonText: 'Cancel',
                width: '600px',
                didOpen: () => {
                    $('#swal-type').on('change', function() {
                        if ($(this).val() === 'permanent') {
                            $('#swal-date-field').hide();
                        } else {
                            $('#swal-date-field').show();
                        }
                    });
                },
                preConfirm: () => {
                    const reason = $('#swal-reason').val().trim();
                    const type = $('#swal-type').val();
                    const until = $('#swal-until').val();

                    if (!reason) {
                        Swal.showValidationMessage('Please provide a reason for restriction');
                        return false;
                    }

                    if (reason.length < 10) {
                        Swal.showValidationMessage('Reason must be at least 10 characters long');
                        return false;
                    }

                    if (type === 'temporary' && !until) {
                        Swal.showValidationMessage('Please select an end date for temporary restriction');
                        return false;
                    }

                    if (type === 'temporary' && new Date(until) <= new Date()) {
                        Swal.showValidationMessage('End date must be in the future');
                        return false;
                    }

                    return { reason, type, until };
                }
            }).then((result) => {
                if (result.isConfirmed && result.value) {
                    $.ajax({
                        url: urls.restrictUser,
                        method: 'POST',
                        data: {
                            reason: result.value.reason,
                            restriction_type: result.value.type,
                            restricted_until: result.value.until,
                            _token: csrfToken
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'User Restricted',
                                text: response.message || 'User has been restricted successfully',
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: xhr.responseJSON?.message || 'Failed to restrict user'
                            });
                        }
                    });
                }
            });
        };

        // Lift Restriction
        window.liftRestriction = function(id) {
            if (!canManage) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Access Denied',
                    text: 'You do not have permission to lift restrictions.'
                });
                return;
            }

            Swal.fire({
                title: 'Lift Restriction',
                html: `
                    <div class="text-left space-y-4" style="text-align: left;">
                        <div style="background-color: #d1fae5; border: 1px solid #6ee7b7; border-radius: 8px; padding: 12px; margin-bottom: 16px;">
                            <p style="font-size: 14px; color: #065f46; margin: 0;">
                                This will immediately restore the user's access to the system.
                            </p>
                        </div>
                        <div>
                            <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Reason (optional)</label>
                            <textarea id="swal-lift-reason" style="width: 100%; padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;" rows="3" placeholder="Enter reason for lifting restriction..."></textarea>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: 'Lift Restriction',
                confirmButtonColor: '#10b981',
                cancelButtonText: 'Cancel',
                width: '500px'
            }).then((result) => {
                if (result.isConfirmed) {
                    const reason = $('#swal-lift-reason').val();
                    
                    $.ajax({
                        url: urls.liftRestriction,
                        method: 'POST',
                        data: {
                            reason: reason,
                            _token: csrfToken
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Restriction Lifted',
                                text: response.message || 'Restriction has been lifted successfully',
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: xhr.responseJSON?.message || 'Failed to lift restriction'
                            });
                        }
                    });
                }
            });
        };

        // Add Facility Permission
        window.addFacilityPermission = function() {
            if (!isSuperAdmin) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Access Denied',
                    text: 'Only Super Admins can manage facility permissions.'
                });
                return;
            }

            $.get(urls.facilities, function(response) {
                const facilities = response;
                
                if (!facilities || facilities.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Facilities',
                        text: 'No facilities available to assign permissions.'
                    });
                    return;
                }
                
                const options = facilities.map(f => 
                    `<option value="${f.id}">${f.name}</option>`
                ).join('');
                
                Swal.fire({
                    title: 'Add Facility Permission',
                    html: `
                        <div class="text-left space-y-4" style="text-align: left;">
                            <div style="margin-bottom: 16px;">
                                <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Facility *</label>
                                <select id="swal-facility" style="width: 100%; padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;">
                                    <option value="">Select Facility</option>
                                    ${options}
                                </select>
                            </div>
                            <div style="margin-top: 16px;">
                                <label style="display: flex; align-items: center; margin-bottom: 8px;">
                                    <input type="checkbox" id="swal-can-view" checked style="margin-right: 8px;">
                                    <span style="font-size: 14px; color: #374151;">Can View</span>
                                </label>
                                <label style="display: flex; align-items: center;">
                                    <input type="checkbox" id="swal-can-approve" style="margin-right: 8px;">
                                    <span style="font-size: 14px; color: #374151;">Can Approve Bookings</span>
                                </label>
                            </div>
                        </div>
                    `,
                    showCancelButton: true,
                    confirmButtonText: 'Add Permission',
                    cancelButtonText: 'Cancel',
                    focusConfirm: false,
                    preConfirm: () => {
                        const facilityId = $('#swal-facility').val();
                        const canView = $('#swal-can-view').is(':checked') ? 1 : 0;
                        const canApprove = $('#swal-can-approve').is(':checked') ? 1 : 0;
                        
                        if (!facilityId) {
                            Swal.showValidationMessage('Please select a facility');
                            return false;
                        }
                        
                        return {
                            facility_id: facilityId,
                            can_view: canView,
                            can_approve: canApprove
                        };
                    }
                }).then((result) => {
                    if (result.isConfirmed && result.value) {
                        $.ajax({
                            url: urls.facilityPermissions,
                            method: 'POST',
                            data: {
                                ...result.value,
                                _token: csrfToken
                            },
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: response.message || 'Permission added successfully',
                                    timer: 2000,
                                    showConfirmButton: false
                                }).then(() => {
                                    location.reload();
                                });
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: xhr.responseJSON?.message || 'Failed to add permission'
                                });
                            }
                        });
                    }
                });
            }).fail(function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to load facilities'
                });
            });
        };

        // Remove Facility Permission
        window.removeFacilityPermission = function(permissionId, facilityId) {
            if (!isSuperAdmin) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Access Denied',
                    text: 'Only Super Admins can remove facility permissions.'
                });
                return;
            }

            Swal.fire({
                title: 'Remove Permission?',
                text: 'This user will no longer have access to manage this facility.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'Yes, remove it',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `${urls.facilityPermissions}/${facilityId}`,
                        method: 'DELETE',
                        data: {
                            _token: csrfToken
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Removed!',
                                text: response.message || 'Permission removed successfully',
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: xhr.responseJSON?.message || 'Failed to remove permission'
                            });
                        }
                    });
                }
            });
        };

        // Initialize on document ready
        $(document).ready(function() {
            console.log('✓ User Profile Management initialized');
            console.log('✓ Can Manage:', canManage);
            console.log('✓ Is Super Admin:', isSuperAdmin);
        });
    </script>
    @endpush
</x-admin-layout>