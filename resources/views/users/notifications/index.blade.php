@extends('layouts.users')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Notifications</h1>
                <p class="text-gray-600 mt-1">Stay updated with your booking activities</p>
            </div>
            <div class="flex items-center space-x-3">
                <button id="markAllReadBtn" 
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                    Mark All as Read
                </button>
                <button id="refreshBtn"
                        class="p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
        <div class="border-b border-gray-200">
            <nav class="flex space-x-8 px-6" aria-label="Tabs">
                <button data-filter="all" 
                        class="notification-filter-tab border-b-2 border-blue-600 text-blue-600 py-4 px-1 text-sm font-medium">
                    All
                </button>
                <button data-filter="unread" 
                        class="notification-filter-tab border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 py-4 px-1 text-sm font-medium">
                    Unread
                </button>
                <button data-filter="booking_approved" 
                        class="notification-filter-tab border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 py-4 px-1 text-sm font-medium">
                    Approved
                </button>
                <button data-filter="booking_denied" 
                        class="notification-filter-tab border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 py-4 px-1 text-sm font-medium">
                    Denied
                </button>
                <button data-filter="post_event_reminder" 
                        class="notification-filter-tab border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 py-4 px-1 text-sm font-medium">
                    Reminders
                </button>
                <button data-filter="post_event_overdue" 
                        class="notification-filter-tab border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 py-4 px-1 text-sm font-medium">
                    Overdue
                </button>
            </nav>
        </div>
    </div>

    <!-- Notifications List -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div id="notificationsListPage" class="divide-y divide-gray-200">
            <!-- Notifications will be inserted here -->
        </div>

        <!-- Pagination -->
        <div id="paginationContainer" class="px-6 py-4 border-t border-gray-200"></div>
    </div>
</div>

@push('scripts')
<script>
const NotificationPage = {
    currentFilter: 'all',
    currentPage: 1,
    
    init() {
        this.bindEvents();
        this.loadNotifications();
    },
    
    bindEvents() {
        // Filter tabs
        $('.notification-filter-tab').click(function() {
            $('.notification-filter-tab').removeClass('border-blue-600 text-blue-600')
                .addClass('border-transparent text-gray-500');
            $(this).removeClass('border-transparent text-gray-500')
                .addClass('border-blue-600 text-blue-600');
            
            NotificationPage.currentFilter = $(this).data('filter');
            NotificationPage.currentPage = 1;
            NotificationPage.loadNotifications();
        });
        
        // Mark all as read
        $('#markAllReadBtn').click(() => this.markAllAsRead());
        
        // Refresh
        $('#refreshBtn').click(() => this.loadNotifications());
    },
    
    async loadNotifications() {
        const $list = $('#notificationsListPage');
        
        $list.html(`
            <div class="flex items-center justify-center py-12">
                <div class="text-center">
                    <div class="w-12 h-12 border-4 border-blue-200 border-t-blue-600 rounded-full animate-spin mx-auto mb-4"></div>
                    <p class="text-gray-500 font-medium">Loading notifications...</p>
                </div>
            </div>
        `);
        
        try {
            const url = new URL('/users/notifications', window.location.origin);
            url.searchParams.append('page', this.currentPage);
            if (this.currentFilter !== 'all') {
                url.searchParams.append('filter', this.currentFilter);
            }
            
            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.renderNotifications(data.notifications);
            } else {
                this.showError();
            }
        } catch (error) {
            console.error('Error loading notifications:', error);
            this.showError();
        }
    },
    
    renderNotifications(notificationsData) {
        const $list = $('#notificationsListPage');
        
        $list.empty();
        
        const notifications = notificationsData.data || [];
        
        if (notifications.length === 0) {
            $list.html(`
                <div class="flex items-center justify-center py-12">
                    <div class="text-center">
                        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <p class="text-gray-500 font-medium text-lg">No notifications found</p>
                        <p class="text-sm text-gray-400 mt-1">You're all caught up!</p>
                    </div>
                </div>
            `);
            $('#paginationContainer').empty();
            return;
        }
        
        let html = '';
        notifications.forEach(notification => {
            const icon = this.getIcon(notification.type);
            const iconBgColor = this.getIconBgColor(notification.type);
            const typeBadge = this.getTypeBadge(notification.type);
            
            // Remove emojis from title
            const cleanTitle = notification.title.replace(/[\u{1F300}-\u{1F9FF}]|[\u{2600}-\u{26FF}]|[\u{2700}-\u{27BF}]|✅|❌|⚠️|🔔|📅/gu, '').trim();
            
            // Get event details
            const eventName = notification.booking && notification.booking.event_name ? notification.booking.event_name : '';
            const facilityName = notification.booking && notification.booking.facility ? notification.booking.facility.name : '';
            
            html += `
                <div class="notification-item p-6 hover:bg-gray-50 transition-colors relative cursor-pointer ${!notification.is_read ? 'bg-blue-50' : ''}" 
                    data-id="${notification.id}" 
                    data-booking-id="${notification.booking_id || ''}"
                    onclick="NotificationPage.handleNotificationClick(${notification.id}, ${notification.booking_id || 'null'})">
                    ${!notification.is_read ? '<div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-500"></div>' : ''}
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-lg ${iconBgColor} flex items-center justify-center">
                                ${icon}
                            </div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-2 mb-1">
                                        <h3 class="text-base font-semibold text-gray-900">
                                            ${cleanTitle}
                                        </h3>
                                        ${!notification.is_read ? 
                                            '<span class="w-2 h-2 bg-blue-600 rounded-full flex-shrink-0"></span>' : 
                                            ''}
                                    </div>
                                    ${eventName ? `
                                        <p class="text-sm text-gray-900 font-medium mt-1">
                                            ${eventName}
                                        </p>
                                    ` : ''}
                                    ${facilityName ? `
                                        <p class="text-xs text-gray-500 mt-1 flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                            ${facilityName}
                                        </p>
                                    ` : ''}
                                    <div class="flex items-center gap-2 mt-3">
                                        <span class="text-xs text-gray-500">
                                            ${this.formatTimeAgo(notification.created_at)}
                                        </span>
                                        ${typeBadge}
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2 ml-4" onclick="event.stopPropagation()">
                                    ${!notification.is_read ? 
                                        `<button onclick="NotificationPage.markAsRead(${notification.id})" 
                                                class="text-sm text-blue-600 hover:text-blue-700 font-medium px-3 py-1 rounded-lg hover:bg-blue-50 transition-colors">
                                            Mark as read
                                        </button>` : 
                                        ''}
                                    <button onclick="NotificationPage.deleteNotification(${notification.id})" 
                                            class="text-gray-400 hover:text-red-600 transition-colors p-1">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
        
        $list.html(html);
        this.renderPagination(notificationsData);
    },
    
    handleNotificationClick(notificationId, bookingId) {
        if (!bookingId) {
            return;
        }
        
        // Mark as read and redirect
        $.post(`/users/notifications/${notificationId}/read`, {
            _token: $('meta[name="csrf-token"]').attr('content')
        }, function() {
            window.location.href = `/users/my-bookings?booking_id=${bookingId}`;
        }).fail(function() {
            window.location.href = `/users/my-bookings?booking_id=${bookingId}`;
        });
    },
    
    renderPagination(data) {
        const $container = $('#paginationContainer');
        
        if (data.last_page <= 1) {
            $container.empty();
            return;
        }
        
        let html = '<div class="flex items-center justify-between">';
        html += `<div class="text-sm text-gray-700">
            Showing <span class="font-medium">${data.from}</span> to 
            <span class="font-medium">${data.to}</span> of 
            <span class="font-medium">${data.total}</span> results
        </div>`;
        
        html += '<div class="flex space-x-2">';
        
        // Previous button
        html += `<button onclick="NotificationPage.goToPage(${data.current_page - 1})" 
            ${data.current_page === 1 ? 'disabled' : ''}
            class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
            Previous
        </button>`;
        
        // Page numbers
        for (let i = 1; i <= data.last_page; i++) {
            if (i === data.current_page) {
                html += `<button class="px-3 py-2 text-sm font-medium text-white bg-blue-600 border border-blue-600 rounded-lg">
                    ${i}
                </button>`;
            } else if (i === 1 || i === data.last_page || (i >= data.current_page - 1 && i <= data.current_page + 1)) {
                html += `<button onclick="NotificationPage.goToPage(${i})" 
                    class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                    ${i}
                </button>`;
            } else if (i === data.current_page - 2 || i === data.current_page + 2) {
                html += '<span class="px-2 py-2 text-gray-500">...</span>';
            }
        }
        
        // Next button
        html += `<button onclick="NotificationPage.goToPage(${data.current_page + 1})" 
            ${data.current_page === data.last_page ? 'disabled' : ''}
            class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
            Next
        </button>`;
        
        html += '</div></div>';
        
        $container.html(html);
    },
    
    goToPage(page) {
        this.currentPage = page;
        this.loadNotifications();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    },
    
    getIcon(type) {
        const icons = {
            'booking_approved': `<svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>`,
            'booking_denied': `<svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>`,
            'booking_cancelled': `<svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`,
            'post_event_reminder': `<svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`,
            'post_event_overdue': `<svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>`,
        };
        return icons[type] || icons['post_event_reminder'];
    },
    
    getIconBgColor(type) {
        const colors = {
            'booking_approved': 'bg-green-100',
            'booking_denied': 'bg-red-100',
            'booking_cancelled': 'bg-gray-100',
            'post_event_reminder': 'bg-yellow-100',
            'post_event_overdue': 'bg-red-100',
        };
        return colors[type] || 'bg-blue-100';
    },
    
    getTypeBadge(type) {
        const badges = {
            'booking_approved': '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-700">Approved</span>',
            'booking_denied': '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-700">Denied</span>',
            'booking_cancelled': '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-700">Cancelled</span>',
            'post_event_reminder': '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-700">Action Required</span>',
            'post_event_overdue': '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-700">Overdue</span>',
        };
        return badges[type] || '';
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
    
    async markAsRead(notificationId) {
        event.stopPropagation();
        try {
            const response = await fetch(`/users/notifications/${notificationId}/read`, {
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
            const response = await fetch('/users/notifications/mark-all-read', {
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
    
    async deleteNotification(notificationId) {
        event.stopPropagation();
        const result = await Swal.fire({
            title: 'Delete Notification?',
            text: "This action cannot be undone",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, delete it',
            cancelButtonText: 'Cancel'
        });
        
        if (result.isConfirmed) {
            try {
                const response = await fetch(`/users/notifications/${notificationId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.loadNotifications();
                    showNotification('Notification deleted', 'success');
                }
            } catch (error) {
                console.error('Error deleting notification:', error);
                showNotification('Failed to delete notification', 'error');
            }
        }
    },
    
    showError() {
        $('#notificationsListPage').html(`
            <div class="flex items-center justify-center py-12">
                <div class="text-center">
                    <svg class="w-16 h-16 text-red-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-gray-500 font-medium text-lg">Failed to load notifications</p>
                    <button onclick="NotificationPage.loadNotifications()" 
                            class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                        Try Again
                    </button>
                </div>
            </div>
        `);
    }
};

$(document).ready(function() {
    NotificationPage.init();
});
</script>
@endpush
@endsection