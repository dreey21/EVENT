
<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    
    <title><?php echo e(config('app.name', 'Laravel')); ?> - Admin Panel</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" 
          integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" 
          crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Scripts -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <link rel="stylesheet" href="https://unpkg.com/leaflet-geosearch@3.1.0/dist/geosearch.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        * {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        /* Notification Bell Animation */
        @keyframes ring {
            0%, 100% { transform: rotate(0deg); }
            10%, 30% { transform: rotate(-10deg); }
            20%, 40% { transform: rotate(10deg); }
        }

        .notification-ring {
            animation: ring 2s ease-in-out infinite;
        }

        /* Notification Badge Pulse */
        @keyframes badge-pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        #notificationBadge {
            animation: badge-pulse 2s ease-in-out infinite;
        }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        /* Smooth transitions for notification items */
        .notification-item {
            transition: all 0.2s ease-in-out;
        }

        .notification-item:hover {
            transform: translateX(4px);
        }

        /* Loading skeleton for notifications */
        .notification-skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s ease-in-out infinite;
        }

        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Enhanced Scrollbars */
        aside::-webkit-scrollbar {
            width: 8px;
        }
        aside::-webkit-scrollbar-thumb {
            border-radius: 6px;
            transition: background 0.2s ease-in-out;
        }
        aside::-webkit-scrollbar-track,
        aside::-webkit-scrollbar-thumb {
            background: transparent;
        }
        aside:hover::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.05);
        }
        aside:hover::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.2);
        }
        aside:hover::-webkit-scrollbar-thumb:hover {
            background: rgba(0, 0, 0, 0.3);
        }

        body::-webkit-scrollbar {
            width: 6px;
        }
        body::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.05);
        }
        body::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.2);
            border-radius: 3px;
        }
        body::-webkit-scrollbar-thumb:hover {
            background: rgba(0, 0, 0, 0.3);
        }

        /* Sidebar Animations - Simplified */
        #sidebar {
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        #main-content {
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Desktop sidebar hidden state */
        @media (min-width: 768px) {
            .sidebar-hidden {
                transform: translateX(-100%) !important;
            }
        }

        /* Mobile sidebar states */
        @media (max-width: 767px) {
            .sidebar-mobile-hidden {
                transform: translateX(-100%);
            }
            .sidebar-mobile-visible {
                transform: translateX(0);
            }
        }

        /* Navigation Enhancements */
        .nav-item {
            position: relative;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .nav-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 0;
            background: linear-gradient(135deg, #60a5fa, #3b82f6);
            border-radius: 0 2px 2px 0;
            transition: height 0.3s ease;
        }
        .nav-item.active::before,
        .nav-item:hover::before {
            height: 70%;
        }
        .nav-item:hover {
            background: linear-gradient(135deg, rgba(96, 165, 250, 0.1), rgba(59, 130, 246, 0.05));
            transform: translateX(4px);
        }
        .nav-item.active {
            background: linear-gradient(135deg, rgba(96, 165, 250, 0.15), rgba(59, 130, 246, 0.1));
            border-right: 3px solid #3b82f6;
        }

        /* Glass Effect */
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Loading States */
        .loading-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        

        /* Enhanced Focus States */
        .focus-ring:focus {
            outline: 2px solid #3b82f6;
            outline-offset: 2px;
        }

        
        
        .submenu-item {
            position: relative;
            transition: all 0.2s ease;
        }
        .submenu-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 2px;
            height: 0;
            background: #93c5fd;
            border-radius: 0 1px 1px 0;
            transition: height 0.2s ease;
        }
        .submenu-item:hover::before {
            height: 60%;
        }
        .submenu-item:hover {
            background: rgba(255, 255, 255, 0.05);
            transform: translateX(2px);
        }
        .submenu-item.active {
            background: rgba(255, 255, 255, 0.1);
            border-left: 2px solid #93c5fd;
        }
       

        /* Enhanced Logout Loader */
        #logoutLoader {
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.5s ease-in-out;
        }
        #logoutLoader.active {
            opacity: 1;
            visibility: visible;
        }

        /* Enhanced Animations */
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        [x-cloak] { display: none; }
    </style>
</head>

<body class="font-sans antialiased bg-gray-50">
    
    <?php if(!Auth::check() || !Auth::user()->hasRole(['admin', 'super_admin', 'facility_manager', 'viewer'])): ?>
        <?php
            abort(403, 'Access denied. Admin access required.');
        ?>
    <?php endif; ?>
    
    <?php
        // Get fresh user WITHOUT any relationship preloading
        $currentUser = \App\Models\User::withoutGlobalScopes()->findOrFail(Auth::id());
        
        // Manually set department if exists
        if ($currentUser->department_id) {
            $department = \App\Models\Department::find($currentUser->department_id);
            if ($department) {
                $currentUser->setRelation('department', $department);
            }
        }
        
        // Verify it's set
        if (!$currentUser->department && $currentUser->department_id) {
            // Last resort: create a simple object
            $currentUser->department = \App\Models\Department::find($currentUser->department_id);
        }
    ?>

    <div id="admin-layout">
        <!-- Sidebar Overlay for Mobile -->
        <div id="sidebar-overlay" 
             class="fixed inset-0 bg-black/50 backdrop-blur-sm z-40 opacity-0 invisible transition-all duration-300 md:hidden"></div>

        <!-- Enhanced Sidebar -->
        <aside id="sidebar" 
            class="fixed top-0 left-0 z-50 w-72 h-full bg-blue-600 text-white shadow-2xl border-r border-blue-500 flex flex-col sidebar-mobile-hidden md:translate-x-0"
            data-state="visible">
                        
            <!-- Sidebar Header -->
            <div class="flex items-center justify-between p-4 border-b border-blue-500 bg-blue-700 flex-shrink-0">
                <div class="flex items-center space-x-3">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 flex items-center justify-center">
                            <img src="<?php echo e(asset('logo/bcp.png')); ?>" alt="BCP Logo" class="h-8 w-8 object-contain">
                        </div>
                    </div>
                    <div class="flex flex-col sidebar-text">
                        <span class="text-xl font-bold tracking-tight">Admin Panel</span>
                        <span class="text-xs text-blue-200 font-medium">Event Management System</span>
                    </div>
                </div>
                
                <!-- Close Button (Mobile Only) -->
                <button id="closeSidebar"
                    class="md:hidden p-2 rounded-lg text-white/80 hover:text-white hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white/20 transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <nav class="flex-1 px-3 py-6 space-y-2 overflow-y-auto">
                <!-- Dashboard - All admin roles can see this -->
                <a href="<?php echo e(route('admin.dashboard')); ?>" 
                class="nav-item flex items-center px-4 py-3 rounded-xl text-white/90 hover:text-white hover:bg-white/10 transition-all duration-200 group <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-white/15 text-white shadow-lg border-l-4 border-blue-300 active' : ''); ?>">
                    <div class="flex-shrink-0 mini-icon">
                        <svg class="w-5 h-5 <?php echo e(request()->routeIs('admin.dashboard') ? 'text-blue-200' : 'text-white/70'); ?> group-hover:text-white transition-colors duration-200" 
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5v6l3-2 3 2V5"/>
                        </svg>
                    </div>
                    <span class="ml-3 font-medium sidebar-text">Dashboard</span>
                </a>

                <!-- Bookings Management - All admin roles can see this -->
                <a href="<?php echo e(route('admin.bookings.index')); ?>" 
                class="nav-item flex items-center px-4 py-3 rounded-xl text-white/90 hover:text-white hover:bg-white/10 transition-all duration-200 group <?php echo e(request()->routeIs('admin.bookings*') ? 'bg-white/15 text-white shadow-lg border-l-4 border-blue-300 active' : ''); ?>">
                    <div class="flex-shrink-0 mini-icon">
                        <svg class="w-5 h-5 <?php echo e(request()->routeIs('admin.bookings*') ? 'text-blue-200' : 'text-white/70'); ?> group-hover:text-white transition-colors duration-200" 
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="ml-3 font-medium sidebar-text">Bookings</span>
                </a>

                <!-- Divider -->
                <div class="my-3 border-t border-blue-400/30"></div>

                <!-- Facility Management with Submenu - All admin roles can see this -->
                <div class="relative">
                    <div class="px-4 py-2">
                        <div class="flex items-center text-white/90 text-xs font-semibold uppercase tracking-wider">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            Facilities
                        </div>
                    </div>
                    <!-- Submenu -->
                    <div class="space-y-1 pl-2">
                        <a href="<?php echo e(route('admin.facilities.index')); ?>" 
                        class="submenu-item flex items-center px-4 py-2.5 rounded-lg text-white/80 hover:text-white text-sm <?php echo e(request()->routeIs('admin.facilities.index') ? 'active' : ''); ?>">
                            <svg class="w-4 h-4 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                            </svg>
                            <span>All Facilities</span>
                        </a>
                        
                        <a href="<?php echo e(route('admin.facilities.calendar')); ?>" 
                        class="submenu-item flex items-center px-4 py-2.5 rounded-lg text-white/80 hover:text-white text-sm <?php echo e(request()->routeIs('admin.facilities.calendar') ? 'active' : ''); ?>">
                            <svg class="w-4 h-4 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>Availability Calendar</span>
                        </a>
                        
                        <a href="<?php echo e(route('admin.capacity.index')); ?>" 
                        class="submenu-item flex items-center px-4 py-2.5 rounded-lg text-white/80 hover:text-white text-sm <?php echo e(request()->routeIs('admin.capacity*') ? 'active' : ''); ?>">
                            <svg class="w-4 h-4 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            <span>Capacity Overview</span>
                        </a>
                    </div>
                </div>

                <!-- Divider -->
                <div class="my-3 border-t border-blue-400/30"></div>

                <!-- User & Department Management - Hide for Viewer and Facility Manager -->
                <?php if($currentUser->hasRole(['admin', 'super_admin'])): ?>
                <div class="relative">
                    <div class="px-4 py-2">
                        <div class="flex items-center text-white/90 text-xs font-semibold uppercase tracking-wider">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                            User Management
                        </div>
                    </div>
                    <!-- Submenu -->
                    <div class="space-y-1 pl-2">
                        <a href="<?php echo e(route('admin.user-management.index')); ?>" 
                        class="submenu-item flex items-center px-4 py-2.5 rounded-lg text-white/80 hover:text-white text-sm <?php echo e(request()->routeIs('admin.user-management*') ? 'active' : ''); ?>">
                            <svg class="w-4 h-4 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                            <span>All Users</span>
                        </a>
                        
                        <a href="<?php echo e(route('admin.departments.index')); ?>" 
                        class="submenu-item flex items-center px-4 py-2.5 rounded-lg text-white/80 hover:text-white text-sm <?php echo e(request()->routeIs('admin.departments*') ? 'active' : ''); ?>">
                            <svg class="w-4 h-4 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <span>Departments</span>
                        </a>
                        
                        <a href="<?php echo e(route('admin.student.index')); ?>" 
                        class="submenu-item flex items-center px-4 py-2.5 rounded-lg text-white/80 hover:text-white text-sm <?php echo e(request()->routeIs('admin.student*') ? 'active' : ''); ?>">
                            <svg class="w-4 h-4 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                            <span>Student Records</span>
                        </a>

                        <a href="<?php echo e(route('admin.activity-logs')); ?>" 
                        class="submenu-item flex items-center px-4 py-2.5 rounded-lg text-white/80 hover:text-white text-sm <?php echo e(request()->routeIs('admin.activity-logs*') ? 'active' : ''); ?>">
                            <svg class="w-4 h-4 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            <span>Activity Logs</span>
                        </a>
                    </div>
                </div>

                <!-- Divider -->
                <div class="my-3 border-t border-blue-400/30"></div>
                <?php endif; ?>

                <!-- Reports & Analytics - All admin roles can see this -->
                <a href="<?php echo e(route('admin.reports')); ?>" 
                class="nav-item flex items-center px-4 py-3 rounded-xl text-white/90 hover:text-white hover:bg-white/10 transition-all duration-200 group <?php echo e(request()->routeIs('admin.reports*') ? 'bg-white/15 text-white shadow-lg border-l-4 border-blue-300 active' : ''); ?>">
                    <div class="flex-shrink-0 mini-icon">
                        <svg class="w-5 h-5 <?php echo e(request()->routeIs('admin.reports*') ? 'text-blue-200' : 'text-white/70'); ?> group-hover:text-white transition-colors duration-200" 
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <span class="ml-3 font-medium sidebar-text">Reports</span>
                </a>

                <div class="my-3 border-t border-blue-400/30"></div>

                <!-- OSAS & Faculty Management -->
                <div class="relative">
                    <div class="px-4 py-2">
                        <div class="flex items-center text-white/90 text-xs font-semibold uppercase tracking-wider">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Assistance & Faculty
                        </div>
                    </div>
                    <!-- Submenu -->
                    <div class="space-y-1 pl-2">
                        <a href="<?php echo e(route('admin.osas-view.index')); ?>" 
                        class="submenu-item flex items-center px-4 py-2.5 rounded-lg text-white/80 hover:text-white text-sm <?php echo e(request()->routeIs('admin.osas-view*') ? 'active' : ''); ?>">
                            <svg class="w-4 h-4 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                            </svg>
                            <span>OSAS Assistance</span>
                        </a>
                        
                        <a href="<?php echo e(route('admin.faculty-view.index')); ?>" 
                        class="submenu-item flex items-center px-4 py-2.5 rounded-lg text-white/80 hover:text-white text-sm <?php echo e(request()->routeIs('admin.faculty-view*') ? 'active' : ''); ?>">
                            <svg class="w-4 h-4 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                            <span>Faculty Events</span>
                        </a>
                    </div>
                </div>

                <!-- Role Badge at Bottom of Nav -->
                <div class="mt-4 px-4 py-3 bg-white/10 rounded-lg">
                    <div class="flex items-center space-x-2">
                        <div class="flex-shrink-0">
                            <?php if($currentUser->role === 'super_admin'): ?>
                                <svg class="w-5 h-5 text-purple-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            <?php elseif($currentUser->role === 'admin'): ?>
                                <svg class="w-5 h-5 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            <?php elseif($currentUser->role === 'facility_manager'): ?>
                                <svg class="w-5 h-5 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            <?php else: ?>
                                <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            <?php endif; ?>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-medium text-white/90 truncate">Your Role</p>
                            <p class="text-sm font-semibold text-white capitalize truncate">
                                <?php echo e(ucwords(str_replace('_', ' ', $currentUser->role))); ?>

                            </p>
                            <?php if($currentUser->department): ?>
                                <p class="text-xs text-white/70 truncate mt-0.5 flex items-center">
                                    <svg class="w-3 h-3 mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    <?php echo e($currentUser->department->name); ?>

                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Divider -->
                <div class="my-4 border-t border-blue-500"></div>
            </nav>
        </aside>

        <!-- Main Content -->
        <div id="main-content" class="min-h-screen md:ml-72 transition-all duration-300">
            <!-- Enhanced Top Navigation -->
            <nav class="bg-white/95 backdrop-blur-lg shadow-lg sticky top-0 z-30 border-b border-gray-200/50">
                <div class="mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center justify-between h-16">
                        <!-- Left side - Toggle Button -->
                        <div class="flex items-center space-x-4">
                            <!-- Mobile Toggle Button -->
                            <button id="toggleSidebar"
                                class="md:hidden p-2 rounded-xl text-gray-600 hover:text-gray-900 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all duration-200">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                                </svg>
                            </button>

                            <!-- Desktop Toggle Button - Fixed visibility -->
                            <button id="toggleSidebarDesktop"
                                class="hidden md:flex p-2 rounded-xl text-gray-600 hover:text-gray-900 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all duration-200"
                                aria-label="Toggle sidebar">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                                </svg>
                            </button>
                            
                            <!-- Admin Badge -->
                            <div class="flex items-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Administrator Panel
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="relative" id="notifications-container">
                                <button id="notificationsButton"
                                    class="relative p-2 rounded-lg text-gray-600 hover:text-gray-900 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all duration-200">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                    </svg>
                                    <!-- Notification Badge -->
                                    <span id="notificationBadge" class="absolute top-1 right-1 hidden w-5 h-5 bg-red-500 rounded-full text-white text-xs flex items-center justify-center font-semibold">
                                        0
                                    </span>
                                </button>

                                <!-- Notifications Dropdown -->
                                <div id="notificationsDropdown"
                                    class="glass-effect absolute right-0 mt-2 w-96 rounded-xl shadow-xl py-2 z-50 hidden max-h-[32rem] overflow-hidden flex flex-col">
                                    
                                    <!-- Header -->
                                    <div class="px-4 py-3 border-b border-gray-200/50 flex items-center justify-between flex-shrink-0">
                                        <div>
                                            <h3 class="text-lg font-semibold text-gray-900">Notifications</h3>
                                            <p class="text-xs text-gray-500 mt-0.5">You have <span id="unreadCountText">0</span> unread notifications</p>
                                        </div>
                                        <button id="markAllReadBtn" 
                                            class="text-sm text-blue-600 hover:text-blue-700 font-medium transition-colors hidden">
                                            Mark all read
                                        </button>
                                    </div>

                                    <!-- Notifications List -->
                                    <div id="notificationsList" class="overflow-y-auto flex-1" style="max-height: 24rem;">
                                        <!-- Notifications will be loaded here -->
                                        <div class="flex items-center justify-center py-12">
                                            <div class="text-center">
                                                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                                </svg>
                                                <p class="text-gray-500 font-medium">Loading notifications...</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Footer -->
                                    <div class="px-4 py-3 border-t border-gray-200/50 flex-shrink-0">
                                        <a href="<?php echo e(route('admin.notifications.index')); ?>" 
                                            class="block text-center text-sm text-blue-600 hover:text-blue-700 font-medium transition-colors">
                                            View all notifications
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <!-- Right side - User Menu -->
                        <div class="flex items-center space-x-4">
                            <!-- User Profile Dropdown -->
                            <div class="relative" id="user-dropdown-container">
                                <button id="userDropdownButton"
                                    class="flex items-center space-x-2 text-gray-700 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-lg p-2 transition-all duration-200">
                                    <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                        <?php echo e(substr(Auth::user()->name, 0, 1)); ?>

                                    </div>
                                    <div class="hidden sm:block text-left">
                                       <div class="font-medium text-gray-900"><?php echo e($currentUser->name); ?></div>
                                        <div class="text-xs text-gray-500 capitalize">
                                            <?php echo e(ucwords(str_replace('_', ' ', $currentUser->role))); ?>

                                            <?php if($currentUser->department): ?>
                                                <span class="text-gray-400">•</span> <?php echo e($currentUser->department->name); ?>

                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <svg id="dropdownArrow" class="w-4 h-4 text-gray-400 transition-transform duration-200"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>

                               <!-- Dropdown Menu -->
                                <div id="userDropdownMenu"
                                    class="glass-effect absolute right-0 mt-2 w-64 rounded-xl shadow-xl py-2 z-50 hidden overflow-visible">
                                    
                                <!-- User Info Header -->
                                <div class="px-4 py-3 border-b border-gray-200/50">
                                    
                                    
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 min-w-[2.5rem] min-h-[2.5rem] bg-blue-600 rounded-full flex items-center justify-center text-white font-semibold flex-shrink-0">
                                            <?php echo e(substr($currentUser->name, 0, 1)); ?>

                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="font-medium text-gray-900 truncate"><?php echo e($currentUser->name); ?></div>
                                            <div class="text-sm text-gray-500 truncate"><?php echo e($currentUser->email); ?></div>
                                            
                                            
                                            
                                            <div class="flex flex-col gap-0.5 mt-1">
                                                <div class="text-xs font-medium capitalize">
                                                    <?php
                                                        $roleDisplay = str_replace('_', ' ', $currentUser->role);
                                                        $roleColors = [
                                                            'super admin' => 'text-purple-600 bg-purple-50',
                                                            'admin' => 'text-blue-600 bg-blue-50',
                                                            'facility manager' => 'text-green-600 bg-green-50',
                                                            'viewer' => 'text-gray-600 bg-gray-50',
                                                            'user' => 'text-orange-600 bg-orange-50',
                                                        ];
                                                        $colorClass = $roleColors[strtolower($roleDisplay)] ?? 'text-gray-600 bg-gray-50';
                                                    ?>
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full <?php echo e($colorClass); ?>">
                                                        <?php echo e(ucwords($roleDisplay)); ?>

                                                    </span>
                                                </div>
                                                <?php if($currentUser->department): ?>
                                                    <div class="text-xs text-gray-600 flex items-center mt-1">
                                                        <svg class="w-3 h-3 mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                                        </svg>
                                                        <span class="truncate"><?php echo e($currentUser->department->name); ?></span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                    <!-- Menu Items -->
                                    <div class="py-1">
                                        <form method="POST" action="<?php echo e(route('logout')); ?>" id="logoutForm" class="block">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" id="logoutButton"
                                                    class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors duration-200">
                                                <svg class="w-4 h-4 mr-3 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                                </svg>
                                                Sign out
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <main class="p-6">
                <?php echo e($slot); ?>

            </main>
        </div>
    </div>

    <!-- Enhanced Logout Loader -->
    <div id="logoutLoader"
         class="fixed inset-0 bg-white/95 backdrop-blur-lg flex flex-col items-center justify-center z-[9999] hidden opacity-0 transition-all duration-500">
        <div class="text-center">
            <div class="w-20 h-20 mx-auto mb-6 relative">
                <div class="w-20 h-20 border-4 border-blue-200 rounded-full animate-spin border-t-blue-600"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Signing Out</h3>
            <p class="text-gray-600">Please wait while we secure your session...</p>
            <div class="mt-6 w-48 h-2 bg-gray-200 rounded-full overflow-hidden mx-auto">
                <div class="h-full bg-gradient-to-r from-blue-500 to-blue-600 rounded-full animate-pulse"></div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-geosearch@3.1.0/dist/bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.js"></script>

    <script>
        
        // Enhanced Session Management (from first code)
        let warningTimeout = 25 * 60 * 1000; // 25 minutes
        let logoutTimeout = 5 * 60 * 1000;   // 5 minutes
        let warningTimer, logoutTimer;
        let isLogoutInProgress = false;




        (function() {
            const sidebarState = localStorage.getItem('adminSidebarState') || 'visible';
            
            if (window.innerWidth >= 768 && sidebarState === 'hidden') {
                // Add classes to document to prevent initial transition
                document.documentElement.classList.add('sidebar-initially-hidden');
            }
        })();

        // Notification System
        const NotificationManager = {
            dropdown: null,
            button: null,
            badge: null,
            list: null,
            unreadCountText: null,
            markAllReadBtn: null,
            pollInterval: null,
            
            init() {
                this.dropdown = $('#notificationsDropdown');
                this.button = $('#notificationsButton');
                this.badge = $('#notificationBadge');
                this.list = $('#notificationsList');
                this.unreadCountText = $('#unreadCountText');
                this.markAllReadBtn = $('#markAllReadBtn');
                
                this.bindEvents();
                this.loadNotifications();
                this.startPolling();
            },
            
            bindEvents() {
                // Toggle dropdown
                this.button.click((e) => {
                    e.stopPropagation();
                    const isVisible = !this.dropdown.hasClass('hidden');
                    
                    if (isVisible) {
                        this.dropdown.addClass('hidden');
                    } else {
                        this.dropdown.removeClass('hidden');
                        this.loadNotifications();
                    }
                });
                
                // Mark all as read
                this.markAllReadBtn.click(() => {
                    this.markAllAsRead();
                });
                
                // Close on outside click
                $(document).click((e) => {
                    if (!$(e.target).closest('#notifications-container').length) {
                        this.dropdown.addClass('hidden');
                    }
                });
            },
            
            async loadNotifications() {
                try {
                    const response = await fetch('/admin/notifications/recent?limit=10');
                    const data = await response.json();
                    
                    if (data.success) {
                        this.updateBadge(data.unread_count);
                        this.renderNotifications(data.notifications);
                    }
                } catch (error) {
                    console.error('Error loading notifications:', error);
                    this.showError();
                }
            },
            
            async updateUnreadCount() {
                try {
                    const response = await fetch('/admin/notifications/unread-count');
                    const data = await response.json();
                    
                    if (data.success) {
                        this.updateBadge(data.count);
                    }
                } catch (error) {
                    console.error('Error updating unread count:', error);
                }
            },
            
            updateBadge(count) {
                if (count > 0) {
                    this.badge.text(count > 99 ? '99+' : count).removeClass('hidden');
                    this.unreadCountText.text(count);
                    this.markAllReadBtn.removeClass('hidden');
                } else {
                    this.badge.addClass('hidden');
                    this.unreadCountText.text('0');
                    this.markAllReadBtn.addClass('hidden');
                }
            },
            
            renderNotifications(notifications) {
                if (!notifications || notifications.length === 0) {
                    this.list.html(`
                        <div class="flex items-center justify-center py-12">
                            <div class="text-center">
                                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                                <p class="text-gray-500 font-medium">No notifications</p>
                                <p class="text-xs text-gray-400 mt-1">You're all caught up!</p>
                            </div>
                        </div>
                    `);
                    return;
                }
                
                let html = '';
                notifications.forEach(notification => {
                    const icon = this.getIcon(notification.type);
                    const color = this.getColor(notification.type);
                    // FIXED: Use action_url from database instead of constructing URL
                    const bookingUrl = notification.action_url || '#';
                    
                    html += `
                        <div class="notification-item border-b border-gray-100 hover:bg-gray-50 transition-colors ${!notification.is_read ? 'bg-blue-50' : ''}" 
                            data-id="${notification.id}">
                            <a href="${bookingUrl}" class="block px-4 py-3">
                                <div class="flex items-start space-x-3">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 rounded-full bg-${color}-100 flex items-center justify-center">
                                            ${icon}
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-start justify-between">
                                            <p class="text-sm font-semibold text-gray-900 truncate">
                                                ${notification.title}
                                            </p>
                                            ${!notification.is_read ? 
                                                '<span class="ml-2 w-2 h-2 bg-blue-600 rounded-full flex-shrink-0"></span>' : 
                                                ''}
                                        </div>
                                        <p class="text-sm text-gray-600 mt-1 line-clamp-2">
                                            ${notification.message}
                                        </p>
                                        <div class="flex items-center justify-between mt-2">
                                            <p class="text-xs text-gray-400">
                                                ${this.formatTimeAgo(notification.created_at)}
                                            </p>
                                            ${!notification.is_read ? 
                                                `<button onclick="NotificationManager.markAsRead(${notification.id}, event)" 
                                                        class="text-xs text-blue-600 hover:text-blue-700 font-medium">
                                                    Mark as read
                                                </button>` : 
                                                ''}
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    `;
                });
                
                this.list.html(html);
            },
            
            getIcon(type) {
                const icons = {
                    'new_booking': `
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    `,
                    'upcoming_event': `
                        <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    `,
                    'overdue_requirement': `
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-1.732-1.333-2.464 0L4.348 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    `,
                    'booking_cancelled': `
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    `,
                    'post_event_submitted': `
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    `,
                };
                
                return icons[type] || icons['new_booking'];
            },
            
            getColor(type) {
                const colors = {
                    'new_booking': 'blue',
                    'upcoming_event': 'yellow',
                    'overdue_requirement': 'red',
                    'booking_cancelled': 'gray',
                    'post_event_submitted': 'green',
                };
                
                return colors[type] || 'blue';
            },
            
            formatTimeAgo(timestamp) {
                const date = new Date(timestamp);
                const now = new Date();
                const seconds = Math.floor((now - date) / 1000);
                
                const intervals = {
                    year: 31536000,
                    month: 2592000,
                    week: 604800,
                    day: 86400,
                    hour: 3600,
                    minute: 60
                };
                
                for (const [unit, secondsInUnit] of Object.entries(intervals)) {
                    const interval = Math.floor(seconds / secondsInUnit);
                    if (interval >= 1) {
                        return `${interval} ${unit}${interval === 1 ? '' : 's'} ago`;
                    }
                }
                
                return 'Just now';
            },
            
            async markAsRead(notificationId, event) {
                event.preventDefault();
                event.stopPropagation();
                
                try {
                    const response = await fetch(`/admin/notifications/${notificationId}/read`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        this.loadNotifications();
                        showNotification('Notification marked as read', 'success');
                    }
                } catch (error) {
                    console.error('Error marking notification as read:', error);
                    showNotification('Failed to mark notification as read', 'error');
                }
            },
            
            async markAllAsRead() {
                try {
                    const response = await fetch('/admin/notifications/mark-all-read', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        this.loadNotifications();
                        showNotification('All notifications marked as read', 'success');
                    }
                } catch (error) {
                    console.error('Error marking all as read:', error);
                    showNotification('Failed to mark all as read', 'error');
                }
            },
            
            showError() {
                this.list.html(`
                    <div class="flex items-center justify-center py-12">
                        <div class="text-center">
                            <svg class="w-12 h-12 text-red-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-gray-500 font-medium">Failed to load notifications</p>
                            <button onclick="NotificationManager.loadNotifications()" 
                                    class="mt-3 text-sm text-blue-600 hover:text-blue-700 font-medium">
                                Try again
                            </button>
                        </div>
                    </div>
                `);
            },
            
            startPolling() {
                // Poll for new notifications every 30 seconds
                this.pollInterval = setInterval(() => {
                    this.updateUnreadCount();
                }, 30000);
            },
            
            stopPolling() {
                if (this.pollInterval) {
                    clearInterval(this.pollInterval);
                }
            }
        };

        // Initialize notification system when document is ready
        $(document).ready(function() {
            NotificationManager.init();
        });  

        function showWarningModal() {
            Swal.fire({
                title: "⚠️ Session Expiring Soon",
                html: `
                    <div class="text-center">
                        <div class="mb-4">
                            <svg class="w-16 h-16 text-orange-500 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="text-gray-600 mb-4">Your session will expire in <strong>5 minutes</strong> due to inactivity.</p>
                        <div class="bg-orange-50 border border-orange-200 rounded-lg p-3">
                            <p class="text-sm text-orange-800">Click "Stay Logged In" to continue your session.</p>
                        </div>
                    </div>
                `,
                icon: null,
                showCancelButton: true,
                confirmButtonText: '<svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>Stay Logged In',
                cancelButtonText: '<svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>Logout Now',
                confirmButtonColor: '#3b82f6',
                cancelButtonColor: '#ef4444',
                allowOutsideClick: false,
                customClass: {
                    popup: 'rounded-xl shadow-2xl',
                    confirmButton: 'rounded-lg font-medium',
                    cancelButton: 'rounded-lg font-medium'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    resetTimers();
                    showNotification('Session extended successfully!', 'success');
                } else {
                    logoutUser();
                }
            });
            logoutTimer = setTimeout(logoutUser, logoutTimeout);
        }

        function logoutUser() {
            isLogoutInProgress = true;
            document.getElementById('logoutLoader').classList.remove('hidden');
            document.getElementById('logoutLoader').classList.add('opacity-100');
            setTimeout(() => {
                // Create and submit logout form
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/logout';
                form.innerHTML = '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').getAttribute('content') + '">';
                document.body.appendChild(form);
                form.submit();
            }, 1000);
        }

        function resetTimers() {
            clearTimeout(warningTimer);
            clearTimeout(logoutTimer);
            warningTimer = setTimeout(showWarningModal, warningTimeout);
        }

        // Enhanced Activity Detection
        const activityEvents = ['click', 'mousemove', 'keydown', 'scroll', 'touchstart', 'focus'];
        activityEvents.forEach(event => {
            document.addEventListener(event, resetTimers, { passive: true });
        });

        // Initialize session timer
        warningTimer = setTimeout(showWarningModal, warningTimeout);

        // Enhanced Notification System (from first code)
        function showNotification(message, type = 'info') {
            const bgColors = {
                success: 'bg-green-500',
                error: 'bg-red-500',
                warning: 'bg-orange-500',
                info: 'bg-blue-500'
            };
            
            const icons = {
                success: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>',
                error: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.464 0L4.348 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>',
                warning: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.464 0L4.348 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>',
                info: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
            };

            const notification = document.createElement('div');
            notification.className = `fixed top-20 right-6 ${bgColors[type]} text-white px-6 py-4 rounded-xl shadow-lg z-[9999] transform translate-x-full transition-all duration-300 flex items-center space-x-3 max-w-sm`;
            notification.innerHTML = `
                ${icons[type]}
                <span class="font-medium">${message}</span>
                <button onclick="this.parentElement.remove()" class="ml-4 text-white/80 hover:text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);
            
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => notification.remove(), 300);
            }, 5000);
        }

        // Page Loader Management (from first code)
        
        
        $(document).ready(function () {
            // Simplified Sidebar State Management
            const sidebarState = localStorage.getItem('adminSidebarState') || 'visible';
            const $sidebar = $('#sidebar');
            const $mainContent = $('#main-content');
            const $overlay = $('#sidebar-overlay');

            // Apply initial state for desktop only
            if (window.innerWidth >= 768 && sidebarState === 'hidden') {
                $sidebar.addClass('sidebar-hidden').attr('data-state', 'hidden');
                $mainContent.removeClass('md:ml-72').addClass('md:ml-0');
            }

            // Mobile Sidebar Toggle
            $("#toggleSidebar").click(function () {
                if ($sidebar.hasClass('sidebar-mobile-hidden')) {
                    $sidebar.removeClass('sidebar-mobile-hidden').addClass('sidebar-mobile-visible');
                    $overlay.removeClass("opacity-0 invisible").addClass("opacity-100 visible");
                    $("body").addClass("overflow-hidden");
                } else {
                    $sidebar.removeClass('sidebar-mobile-visible').addClass('sidebar-mobile-hidden');
                    $overlay.removeClass("opacity-100 visible").addClass("opacity-0 invisible");
                    $("body").removeClass("overflow-hidden");
                }
            });

            // Desktop Sidebar Toggle
            $("#toggleSidebarDesktop").click(function () {
                const isHidden = $sidebar.hasClass('sidebar-hidden');
                
                if (isHidden) {
                    $sidebar.removeClass('sidebar-hidden').attr('data-state', 'visible');
                    $mainContent.removeClass('md:ml-0').addClass('md:ml-72');
                    localStorage.setItem('adminSidebarState', 'visible');
                } else {
                    $sidebar.addClass('sidebar-hidden').attr('data-state', 'hidden');
                    $mainContent.removeClass('md:ml-72').addClass('md:ml-0');
                    localStorage.setItem('adminSidebarState', 'hidden');
                }
            });

            // Sidebar Close (Mobile)
            $("#closeSidebar, #sidebar-overlay").click(function () {
                $sidebar.removeClass('sidebar-mobile-visible').addClass('sidebar-mobile-hidden');
                $overlay.removeClass("opacity-100 visible").addClass("opacity-0 invisible");
                $("body").removeClass("overflow-hidden");
            });

            // Window Resize Handler
            $(window).resize(function () {
                const width = $(window).width();
                
                if (width >= 768) {
                    // Desktop mode
                    $sidebar.removeClass("sidebar-mobile-hidden sidebar-mobile-visible");
                    $overlay.removeClass("opacity-100 visible").addClass("opacity-0 invisible");
                    $("body").removeClass("overflow-hidden");
                    
                    // Apply saved desktop state
                    const sidebarState = localStorage.getItem('adminSidebarState') || 'visible';
                    if (sidebarState === 'hidden') {
                        $sidebar.addClass('sidebar-hidden').attr('data-state', 'hidden');
                        $mainContent.removeClass('md:ml-72').addClass('md:ml-0');
                    } else {
                        $sidebar.removeClass('sidebar-hidden').attr('data-state', 'visible');
                        $mainContent.removeClass('md:ml-0').addClass('md:ml-72');
                    }
                } else {
                    // Mobile mode
                    $sidebar.removeClass('sidebar-hidden').addClass("sidebar-mobile-hidden");
                    $mainContent.removeClass('md:ml-0 md:ml-72');
                }
            });

            // Enhanced User Dropdown
            $("#userDropdownButton").click(function (event) {
                event.stopPropagation();
                const $menu = $("#userDropdownMenu");
                const $arrow = $("#dropdownArrow");
                const isVisible = !$menu.hasClass("hidden");
                
                if (isVisible) {
                    $menu.addClass("hidden");
                    $arrow.removeClass("rotate-180");
                    $(this).attr('aria-expanded', 'false');
                } else {
                    $menu.removeClass("hidden");
                    $arrow.addClass("rotate-180");
                    $(this).attr('aria-expanded', 'true');
                }
            });

            // Enhanced Click Outside Handler
            $(document).click(function (event) {
                if (!$(event.target).closest("#user-dropdown-container").length) {
                    $("#userDropdownMenu").addClass("hidden");
                    $("#dropdownArrow").removeClass("rotate-180");
                    $("#userDropdownButton").attr('aria-expanded', 'false');
                }
            });

            // Enhanced Logout Handler
            $("#logoutButton").click(function (event) {
                event.preventDefault();
                isLogoutInProgress = true;
                $("#logoutLoader").removeClass("hidden").addClass("opacity-100");
                setTimeout(() => {
                    $("#logoutForm").submit();
                }, 1000);
            });

            // Quick Action Button
            document.getElementById('quickAction').addEventListener('click', function () {
                Swal.fire({
                    title: 'Admin Quick Actions',
                    html: `
                        <div class="grid grid-cols-2 gap-4 mt-4">
                            <button id="quickCreateBooking" class="quick-action-btn p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors duration-200">
                                <svg class="w-8 h-8 text-blue-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                <p class="text-sm font-medium text-blue-800">New Booking</p>
                            </button>
                            <button id="quickViewReports" class="quick-action-btn p-4 bg-green-50 hover:bg-green-100 rounded-lg transition-colors duration-200">
                                <svg class="w-8 h-8 text-green-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                                <p class="text-sm font-medium text-green-800">View Reports</p>
                            </button>
                        </div>`,
                    showConfirmButton: false,
                    customClass: { popup: 'rounded-xl shadow-2xl' },
                    didOpen: () => {
                        $('#quickCreateBooking').on('click', function () {
                            Swal.close();
                            PageLoader.showAndRedirect('/admin/bookings/create');
                        });

                        $('#quickViewReports').on('click', function () {
                            Swal.close();
                            PageLoader.showAndRedirect('/admin/reports');
                        });
                    }
                });
            });

            // Enhanced Navigation Highlighting
            $('.nav-item').hover(
                function() {
                    $(this).addClass('transform scale-[1.02]');
                },
                function() {
                    $(this).removeClass('transform scale-[1.02]');
                }
            );

            // Keyboard Navigation Support
            $(document).keydown(function(e) {
                // Alt + S to toggle sidebar
                if (e.altKey && e.keyCode === 83) {
                    e.preventDefault();
                    if ($(window).width() >= 768) {
                        $("#toggleSidebarDesktop").click();
                    } else {
                        $("#toggleSidebar").click();
                    }
                }
                
                // Esc to close dropdowns/modals
                if (e.keyCode === 27) {
                    $("#userDropdownMenu").addClass("hidden");
                    $("#sidebar-overlay").click();
                }
            });

            // Auto-show loader on navigation links
            $('a:not([target="_blank"]):not([href^="#"]):not([href^="mailto:"]):not([href^="tel:"])').click(function(e) {
                const link = $(this);
                
                if (link.hasClass('no-loader') || 
                    link.attr('data-ajax') === 'true' ||
                    link.text().toLowerCase().includes('logout') ||
                    link.text().toLowerCase().includes('sign out')) {
                    return;
                }
                
                const href = link.attr('href');
                if (href && (href.startsWith('http') && !href.includes(window.location.hostname))) {
                    return;
                }
                
                PageLoader.show();
            });

            // Auto-show loader on form submissions
            $('form').submit(function(e) {
                const form = $(this);
                
                if (form.hasClass('no-loader') || 
                    form.attr('data-ajax') === 'true' || 
                    form.hasClass('logout-form') ||
                    form.find('[name="logout"]').length > 0) {
                    return;
                }
                
                setTimeout(() => {
                    PageLoader.show();
                }, 100);
            });
            
            $('button[onclick*="edit"], button[onclick*="delete"], button[onclick*="open"], button[onclick*="Modal"]').click(function(e) {
                e.stopImmediatePropagation();
                // Don't show loader for modal/action buttons
            });

            console.log('Admin Panel loaded successfully!');
        });

        
        
    </script>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html><?php /**PATH C:\Users\Innotech\Desktop\Event\resources\views/layouts/admin.blade.php ENDPATH**/ ?>