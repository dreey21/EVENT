<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - User Panel</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://unpkg.com/leaflet-geosearch@3.1.0/dist/geosearch.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        * {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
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
    {{-- Check if user is authenticated --}}
    @if (!Auth::check())
        @php
            abort(403, 'Access denied. Please login to continue.');
        @endphp
    @endif

    @php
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
    @endphp

    <div id="user-layout">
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
                            <img src="{{ asset('logo/bcp.png') }}" alt="BCP Logo" class="h-8 w-8 object-contain">
                        </div>
                    </div>
                    <div class="flex flex-col sidebar-text">
                        <span class="text-xl font-bold tracking-tight">User Portal</span>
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

            <!-- Navigation -->
            <nav class="flex-1 px-3 py-6 space-y-2 overflow-y-auto">
                <!-- Dashboard -->
                <a href="{{ route('users.dashboard') }}" 
                   class="nav-item flex items-center px-4 py-3 rounded-xl text-white/90 hover:text-white hover:bg-white/10 transition-all duration-200 group {{ request()->routeIs('users.dashboard') ? 'bg-white/15 text-white shadow-lg border-l-4 border-blue-300 active' : '' }}">
                    <div class="flex-shrink-0 mini-icon">
                        <svg class="w-5 h-5 {{ request()->routeIs('users.dashboard') ? 'text-blue-200' : 'text-white/70' }} group-hover:text-white transition-colors duration-200" 
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5v6l3-2 3 2V5"/>
                        </svg>
                    </div>
                    <span class="ml-3 font-medium sidebar-text">Dashboard</span>
                </a>

                <!-- Create Booking -->
                <a href="{{ route('users.create-booking') }}" 
                   class="nav-item flex items-center px-4 py-3 rounded-xl text-white/90 hover:text-white hover:bg-white/10 transition-all duration-200 group {{ request()->routeIs('users.create-booking') ? 'bg-white/15 text-white shadow-lg border-l-4 border-blue-300 active' : '' }}">
                    <div class="flex-shrink-0 mini-icon">
                        <svg class="w-5 h-5 {{ request()->routeIs('users.create-booking') ? 'text-blue-200' : 'text-white/70' }} group-hover:text-white transition-colors duration-200" 
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                    </div>
                    <span class="ml-3 font-medium sidebar-text">Create Booking</span>
                </a>

                <!-- Browse Facilities -->
                <a href="{{ route('users.browse-facilities') }}" 
                   class="nav-item flex items-center px-4 py-3 rounded-xl text-white/90 hover:text-white hover:bg-white/10 transition-all duration-200 group {{ request()->routeIs('users.browse-facilities') ? 'bg-white/15 text-white shadow-lg border-l-4 border-blue-300 active' : '' }}">
                    <div class="flex-shrink-0 mini-icon">
                        <svg class="w-5 h-5 {{ request()->routeIs('users.browse-facilities') ? 'text-blue-200' : 'text-white/70' }} group-hover:text-white transition-colors duration-200" 
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <span class="ml-3 font-medium sidebar-text">Browse Facilities</span>
                </a>

                <!-- My Bookings -->
                <a href="{{ route('users.my-bookings') }}" 
                   class="nav-item flex items-center px-4 py-3 rounded-xl text-white/90 hover:text-white hover:bg-white/10 transition-all duration-200 group {{ request()->routeIs('users.my-bookings') ? 'bg-white/15 text-white shadow-lg border-l-4 border-blue-300 active' : '' }}">
                    <div class="flex-shrink-0 mini-icon">
                        <svg class="w-5 h-5 {{ request()->routeIs('users.my-bookings') ? 'text-blue-200' : 'text-white/70' }} group-hover:text-white transition-colors duration-200" 
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="ml-3 font-medium sidebar-text">My Bookings</span>
                    @if(isset($userBookingsCount) && $userBookingsCount > 0)
                        <span class="ml-auto inline-flex items-center px-2 py-1 text-xs font-medium bg-blue-500 text-white rounded-full sidebar-text">{{ $userBookingsCount }}</span>
                    @endif
                </a>

                <!-- Divider -->
                <div class="my-3 border-t border-blue-400/30"></div>

                <!-- User Profile -->
               <!-- <a href="{{ route('users.profile.edit') }}" 
                   class="nav-item flex items-center px-4 py-3 rounded-xl text-white/90 hover:text-white hover:bg-white/10 transition-all duration-200 group {{ request()->routeIs('users.profile.edit') ? 'bg-white/15 text-white shadow-lg border-l-4 border-blue-300 active' : '' }}">
                    <div class="flex-shrink-0 mini-icon">
                        <svg class="w-5 h-5 {{ request()->routeIs('users.profile.edit') ? 'text-blue-200' : 'text-white/70' }} group-hover:text-white transition-colors duration-200" 
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <span class="ml-3 font-medium sidebar-text">My Profile</span>
                </a> -->
                    
                <!-- User Badge at Bottom of Nav -->
                <div class="mt-4 px-4 py-3 bg-white/10 rounded-lg">
                    <div class="flex items-center space-x-2">
                        <div class="flex-shrink-0">
                            <svg class="w-5 h-5 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-medium text-white/90 truncate">Your Role</p>
                            <p class="text-sm font-semibold text-white capitalize truncate">User</p>
                            @if($currentUser->department)
                                <p class="text-xs text-white/70 truncate mt-0.5 flex items-center">
                                    <svg class="w-3 h-3 mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    {{ $currentUser->department->name }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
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
                            
                            <!-- User Badge -->
                            <div class="flex items-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                                    </svg>
                                    User Portal
                                </span>
                            </div>
                        </div>


                       <!-- Right side - Notification Bell and User Menu -->
                        <div class="flex items-center space-x-4">
                            <!-- Notification Bell -->
                            <div class="relative" id="notification-dropdown-container">
                                <button id="notificationButton"
                                    class="relative p-2 rounded-xl text-gray-600 hover:text-gray-900 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all duration-200">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                    </svg>
                                    <span id="notificationBadge" class="hidden absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-500 rounded-full">
                                        0
                                    </span>
                                </button>

                                <!-- Notification Dropdown -->
                                <div id="notificationMenu"
                                    class="hidden absolute right-0 mt-2 w-96 bg-white rounded-xl shadow-xl z-50 border border-gray-200">
                                    <!-- Header -->
                                    <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between bg-gray-50 rounded-t-xl">
                                        <div>
                                            <h3 class="font-semibold text-gray-900">Notifications</h3>
                                            <p id="notificationCount" class="text-xs text-gray-500 mt-0.5">You have 0 unread notifications</p>
                                        </div>
                                        <button id="markAllReadBtn" class="text-xs text-blue-600 hover:text-blue-700 font-medium transition-colors">
                                            Mark all read
                                        </button>
                                    </div>

                                    <!-- Notifications List -->
                                    <div id="notificationsList" class="divide-y divide-gray-100 max-h-96 overflow-y-auto">
                                        <!-- Will be populated by JavaScript -->
                                    </div>

                                    <!-- Footer -->
                                    <div class="px-4 py-3 border-t border-gray-200 text-center bg-gray-50 rounded-b-xl">
                                        <a href="{{ route('users.notifications.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium transition-colors">
                                            View all notifications
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <!-- User Profile Dropdown -->
                            <div class="relative" id="user-dropdown-container">
                                <button id="userDropdownButton"
                                    class="flex items-center space-x-2 text-gray-700 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-lg p-2 transition-all duration-200">
                                    <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                        {{ substr($currentUser->name, 0, 1) }}
                                    </div>
                                    <div class="hidden sm:block text-left">
                                        <div class="font-medium text-gray-900">{{ $currentUser->name }}</div>
                                        <div class="text-xs text-gray-500 capitalize">
                                            User
                                            @if($currentUser->department)
                                                <span class="text-gray-400">•</span> {{ $currentUser->department->name }}
                                            @endif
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
                                                {{ substr($currentUser->name, 0, 1) }}
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="font-medium text-gray-900 truncate">{{ $currentUser->name }}</div>
                                                <div class="text-sm text-gray-500 truncate">{{ $currentUser->email }}</div>
                                                
                                                <div class="flex flex-col gap-0.5 mt-1">
                                                    <div class="text-xs font-medium">
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-blue-600 bg-blue-50">
                                                            User
                                                        </span>
                                                    </div>
                                                    @if($currentUser->department)
                                                        <div class="text-xs text-gray-600 flex items-center mt-1">
                                                            <svg class="w-3 h-3 mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                                            </svg>
                                                            <span class="truncate">{{ $currentUser->department->name }}</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Menu Items -->
                                    <div class="py-1">
                                        <form method="POST" action="{{ route('logout') }}" id="logoutForm" class="block">
                                            @csrf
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
                @yield('content')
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
        // Enhanced Session Management
        let warningTimeout = 25 * 60 * 1000; // 25 minutes
        let logoutTimeout = 5 * 60 * 1000;   // 5 minutes
        let warningTimer, logoutTimer;
        let isLogoutInProgress = false;

        (function() {
            const sidebarState = localStorage.getItem('userSidebarState') || 'visible';
            
            if (window.innerWidth >= 768 && sidebarState === 'hidden') {
                document.documentElement.classList.add('sidebar-initially-hidden');
            }
        })();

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


        // Notification functionality
        $(document).ready(function() {
            let notificationCheckInterval;

            // Toggle notification dropdown
            $("#notificationButton").click(function(e) {
                e.stopPropagation();
                const $menu = $("#notificationMenu");
                
                if ($menu.hasClass("hidden")) {
                    loadNotifications();
                    $menu.removeClass("hidden");
                } else {
                    $menu.addClass("hidden");
                }
            });

            // Load notifications
            function loadNotifications() {
                $.get("{{ route('users.notifications.recent') }}", function(response) {
                    if (response.success) {
                        updateNotificationBadge(response.unread_count);
                        renderNotifications(response.notifications);
                    }
                });
            }

            // Update badge
            function updateNotificationBadge(count) {
                const $badge = $("#notificationBadge");
                const $count = $("#notificationCount");
                
                if (count > 0) {
                    $badge.text(count).removeClass("hidden");
                    $count.text(`You have ${count} unread notification${count > 1 ? 's' : ''}`);
                } else {
                    $badge.addClass("hidden");
                    $count.text('You have 0 unread notifications');
                }
            }

            // Render notifications
            function renderNotifications(notifications) {
                const $list = $("#notificationsList");
                
                if (notifications.length === 0) {
                    $list.html(`
                        <div class="px-4 py-12 text-center">
                            <svg class="w-16 h-16 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            <p class="text-gray-500 font-medium">No notifications</p>
                            <p class="text-xs text-gray-400 mt-1">You're all caught up!</p>
                        </div>
                    `);
                    return;
                }

                let html = '';
                notifications.forEach(notif => {
                    const isUnread = !notif.is_read;
                    const icon = getNotificationIcon(notif.type);
                    const iconBgColor = getNotificationIconBgColor(notif.type);
                    const timeAgo = formatTimeAgo(notif.created_at);
                    const badge = getNotificationTypeBadge(notif.type);
                    
                    // Remove emojis and special characters from title
                    const cleanTitle = notif.title.replace(/[\u{1F300}-\u{1F9FF}]|[\u{2600}-\u{26FF}]|[\u{2700}-\u{27BF}]|✅|❌|⚠️|🔔|📅/gu, '').trim();
                    
                    // Get event details
                    const eventName = notif.booking && notif.booking.event_name ? notif.booking.event_name : 'Event';
                    const facilityName = notif.booking && notif.booking.facility ? notif.booking.facility.name : '';

                    html += `
                        <div class="notification-item px-4 py-3 hover:bg-gray-50 cursor-pointer transition-colors relative ${isUnread ? 'bg-blue-50' : ''}" 
                            data-id="${notif.id}" data-booking-id="${notif.booking_id || ''}">
                            ${isUnread ? '<div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-500"></div>' : ''}
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0">
                                    <div class="w-10 h-10 rounded-lg ${iconBgColor} flex items-center justify-center">
                                        ${icon}
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-semibold text-gray-900">
                                                ${cleanTitle}
                                            </p>
                                            <p class="text-sm text-gray-900 font-medium mt-1">
                                                ${eventName}
                                            </p>
                                            ${facilityName ? `
                                                <p class="text-xs text-gray-500 mt-0.5 flex items-center">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                                    </svg>
                                                    ${facilityName}
                                                </p>
                                            ` : ''}
                                        </div>
                                        ${isUnread ? '<span class="flex-shrink-0 w-2 h-2 bg-blue-500 rounded-full mt-1"></span>' : ''}
                                    </div>
                                    <div class="flex items-center gap-2 mt-2">
                                        <span class="text-xs text-gray-500">${timeAgo}</span>
                                        ${badge}
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });

                $list.html(html);

                // Handle notification clicks
                $(".notification-item").click(function() {
                    const notifId = $(this).data('id');
                    const bookingId = $(this).data('booking-id');
                    
                    // Close the notification dropdown
                    $("#notificationMenu").addClass("hidden");
                    
                    if (!bookingId) {
                        showNotification('No booking associated with this notification', 'info');
                        // Still mark as read
                        $.post(`{{ url('users/notifications') }}/${notifId}/read`, {
                            _token: '{{ csrf_token() }}'
                        });
                        return;
                    }
                    
                    // Mark as read and redirect to my-bookings
                    $.post(`{{ url('users/notifications') }}/${notifId}/read`, {
                        _token: '{{ csrf_token() }}'
                    }, function(response) {
                        if (response.success) {
                            window.location.href = `{{ route('users.my-bookings') }}?booking_id=${bookingId}`;
                        }
                    }).fail(function() {
                        window.location.href = `{{ route('users.my-bookings') }}?booking_id=${bookingId}`;
                    });
                });
            }
            


            // Get notification icon based on type
            function getNotificationIcon(type) {
                const icons = {
                    'booking_approved': '<svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>',
                    'booking_denied': '<svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>',
                    'booking_cancelled': '<svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
                    'post_event_reminder': '<svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
                    'post_event_overdue': '<svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>'
                };
                return icons[type] || icons['post_event_reminder'];
            }
            // Get notification background color based on type
            function getNotificationIconBgColor(type) {
                const colors = {
                    'booking_approved': 'bg-green-100',
                    'booking_denied': 'bg-red-100',
                    'booking_cancelled': 'bg-gray-100',
                    'post_event_reminder': 'bg-yellow-100',
                    'post_event_overdue': 'bg-red-100'
                };
                return colors[type] || 'bg-blue-100';
            }
            // Get notification badge
            function getNotificationTypeBadge(type) {
                const badges = {
                    'booking_approved': '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-700">Approved</span>',
                    'booking_denied': '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-700">Denied</span>',
                    'booking_cancelled': '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-700">Cancelled</span>',
                    'post_event_reminder': '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-700">Action Required</span>',
                    'post_event_overdue': '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-700">Overdue</span>'
                };
                return badges[type] || '';
            }
            // Get priority color
            function getPriorityColor(priority) {
                const colors = {
                    'urgent': 'bg-red-500',
                    'high': 'bg-orange-500',
                    'medium': 'bg-yellow-500',
                    'low': 'bg-blue-500'
                };
                return colors[priority] || 'bg-gray-500';
            }


            // Format time ago
            function formatTimeAgo(date) {
                const seconds = Math.floor((new Date() - new Date(date)) / 1000);
                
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
                        return `${interval} ${unit}${interval > 1 ? 's' : ''} ago`;
                    }
                }
                
                return 'Just now';
            }

            // Mark all as read
            $("#markAllReadBtn").click(function(e) {
                e.stopPropagation();
                
                $.post("{{ route('users.notifications.mark-all-read') }}", {
                    _token: '{{ csrf_token() }}'
                }, function(response) {
                    if (response.success) {
                        loadNotifications();
                        showNotification('All notifications marked as read', 'success');
                    }
                });
            });

            // Close dropdown when clicking outside
            $(document).click(function(e) {
                if (!$(e.target).closest("#notification-dropdown-container").length) {
                    $("#notificationMenu").addClass("hidden");
                }
            });

            // Initial load and periodic checks
            loadNotifications();
            notificationCheckInterval = setInterval(loadNotifications, 60000); // Check every minute

            // Clear interval on page unload
            $(window).on('beforeunload', function() {
                clearInterval(notificationCheckInterval);
            });
        });

        // Enhanced Notification System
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

        $(document).ready(function () {
            // Simplified Sidebar State Management
            const sidebarState = localStorage.getItem('userSidebarState') || 'visible';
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
                    localStorage.setItem('userSidebarState', 'visible');
                } else {
                    $sidebar.addClass('sidebar-hidden').attr('data-state', 'hidden');
                    $mainContent.removeClass('md:ml-72').addClass('md:ml-0');
                    localStorage.setItem('userSidebarState', 'hidden');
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
                    const sidebarState = localStorage.getItem('userSidebarState') || 'visible';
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

            console.log('User Portal loaded successfully!');
        });

    </script>
    
    @stack('scripts')
</body>

</html>