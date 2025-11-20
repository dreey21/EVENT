<x-admin-layout>
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Availability Calendar - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .calendar-day {
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .calendar-day:hover {
            transform: scale(1.05);
            z-index: 10;
        }
        .calendar-day.blocked {
            background: #fee2e2;
            color: #991b1b;
            border: 2px solid #dc2626;
        }
        .calendar-day.maintenance {
            background: #fef3c7;
            color: #92400e;
            border: 2px solid #f59e0b;
        }
        .calendar-day.available {
            background: #d1fae5;
            color: #065f46;
            border: 2px solid #10b981;
        }
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        .status-blocked { background: #fee2e2; color: #991b1b; }
        .status-maintenance { background: #fef3c7; color: #92400e; }
        .status-holiday { background: #dbeafe; color: #1e40af; }
        .modal {
            display: none;
        }
        .modal.active {
            display: flex;
        }
    </style>
</head>
<body class="bg-gray-50">

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Availability Calendar</h1>
                <p class="text-gray-600 mt-2">Manage facility availability and blocked dates</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.facilities.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Facilities
                </a>
                <button onclick="openBlockDateModal()" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                    </svg>
                    Block Dates
                </button>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold text-gray-900">Calendar View</h2>
            <div class="flex items-center gap-4">
                <select id="calendar-facility-select" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">All Facilities</option>
                </select>
            </div>
        </div>

        <!-- Calendar Navigation -->
        <div class="flex items-center justify-between mb-6">
            <button onclick="previousMonth()" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>
            <h3 id="calendar-month-year" class="text-lg font-semibold text-gray-900"></h3>
            <button onclick="nextMonth()" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>
        </div>

        <!-- Calendar Legend -->
        <div class="flex flex-wrap gap-4 mb-6 text-sm">
            <div class="flex items-center">
                <div class="w-4 h-4 rounded bg-green-200 border-2 border-green-500 mr-2"></div>
                <span>Available</span>
            </div>
            <div class="flex items-center">
                <div class="w-4 h-4 rounded bg-red-200 border-2 border-red-600 mr-2"></div>
                <span>Blocked</span>
            </div>
            <div class="flex items-center">
                <div class="w-4 h-4 rounded bg-yellow-200 border-2 border-yellow-600 mr-2"></div>
                <span>Maintenance</span>
            </div>
        </div>

        <!-- Calendar Grid -->
        <div id="calendar-grid">
            <!-- Will be populated by JavaScript -->
        </div>

        <!-- Blocked Dates List -->
        <div class="mt-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Blocked Dates & Maintenance</h3>
            <div id="blocked-dates-list" class="space-y-2">
                <!-- Will be populated by JavaScript -->
            </div>
        </div>
    </div>
</div>

<!-- Block Date Modal -->
<div id="block-date-modal" class="modal fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full m-4">
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-semibold text-gray-900">Block Dates</h3>
                <button onclick="closeBlockDateModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="block-date-form" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Facility *</label>
                    <select id="block-facility" name="facility_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Facility</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Start Date *</label>
                        <input type="date" id="block-start-date" name="start_date" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">End Date *</label>
                        <input type="date" id="block-end-date" name="end_date" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Block Type *</label>
                    <select id="block-type" name="type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="blocked">Blocked</option>
                        <option value="maintenance">Maintenance</option>
                        <option value="holiday">Holiday</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Reason *</label>
                    <textarea id="block-reason" name="reason" required rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                </div>

                <div class="flex justify-end space-x-4 pt-4 border-t border-gray-200">
                    <button type="button" onclick="closeBlockDateModal()" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        Block Dates
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let facilities = [];
let blockedDates = [];
let currentMonth = new Date().getMonth();
let currentYear = new Date().getFullYear();
let selectedFacilityId = null;

document.addEventListener('DOMContentLoaded', function() {
    loadData();
    setupEventListeners();
});

async function loadData() {
    try {
        const [facilitiesRes, blockedDatesRes] = await Promise.all([
            fetch('/admin/facilities/data'),
            fetch('/admin/blocked-dates')
        ]);
        
        facilities = await facilitiesRes.json();
        blockedDates = await blockedDatesRes.json();
        
        populateFacilitySelects();
        renderCalendar();
        renderBlockedDatesList();
    } catch (error) {
        console.error('Error loading data:', error);
        showNotification('Failed to load data', 'error');
    }
}

function populateFacilitySelects() {
    const selects = ['calendar-facility-select', 'block-facility'];
    
    selects.forEach(selectId => {
        const select = document.getElementById(selectId);
        const options = selectId === 'calendar-facility-select' 
            ? '<option value="">All Facilities</option>'
            : '<option value="">Select Facility</option>';
        
        select.innerHTML = options + facilities.map(f => 
            `<option value="${f.id}">${f.name}</option>`
        ).join('');
    });
}

function setupEventListeners() {
    document.getElementById('calendar-facility-select').addEventListener('change', function() {
        selectedFacilityId = this.value ? parseInt(this.value) : null;
        renderCalendar();
        renderBlockedDatesList();
    });
}

function renderCalendar() {
    const calendarGrid = document.getElementById('calendar-grid');
    const monthYear = new Date(currentYear, currentMonth);
    
    document.getElementById('calendar-month-year').textContent = 
        monthYear.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
    
    const firstDay = new Date(currentYear, currentMonth, 1).getDay();
    const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
    
    let html = '<div class="grid grid-cols-7 gap-2 mb-4">';
    ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].forEach(day => {
        html += `<div class="text-center text-sm font-medium text-gray-600 py-2">${day}</div>`;
    });
    html += '</div><div class="grid grid-cols-7 gap-2">';
    
    for (let i = 0; i < firstDay; i++) {
        html += '<div></div>';
    }
    
    for (let day = 1; day <= daysInMonth; day++) {
        const date = new Date(currentYear, currentMonth, day);
        const dateStr = formatDateForDB(date);
        const status = getDateStatus(dateStr);
        
        html += `
            <div class="calendar-day ${status} p-3 rounded-lg text-center cursor-pointer relative"
                 title="${getDateTooltip(dateStr, status)}">
                <div class="font-medium">${day}</div>
            </div>
        `;
    }
    
    html += '</div>';
    calendarGrid.innerHTML = html;
}

function getDateStatus(dateStr) {
    const blocked = blockedDates.find(b => 
        (!selectedFacilityId || b.facility_id === selectedFacilityId) && 
        dateStr >= b.start_date && dateStr <= b.end_date
    );
    
    if (blocked) {
        return blocked.type === 'maintenance' ? 'maintenance' : 'blocked';
    }
    
    return 'available';
}

function getDateTooltip(dateStr, status) {
    if (status === 'blocked') return 'Date blocked';
    if (status === 'maintenance') return 'Maintenance scheduled';
    return 'Available';
}

function renderBlockedDatesList() {
    const container = document.getElementById('blocked-dates-list');
    
    const filtered = selectedFacilityId 
        ? blockedDates.filter(b => b.facility_id === selectedFacilityId)
        : blockedDates;
    
    if (filtered.length === 0) {
        container.innerHTML = '<p class="text-gray-500 text-sm">No blocked dates</p>';
        return;
    }
    
    container.innerHTML = filtered.map(block => `
        <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-gray-200 hover:shadow-md transition-shadow">
            <div class="flex-1">
                <div class="font-medium text-gray-900">${getFacilityName(block.facility_id)}</div>
                <div class="text-sm text-gray-600">
                    ${formatDate(block.start_date)} - ${formatDate(block.end_date)}
                </div>
                <div class="text-xs text-gray-500 mt-1">${block.reason}</div>
            </div>
            <div class="flex items-center gap-2">
                <span class="status-badge status-${block.type}">${block.type}</span>
                <button onclick="deleteBlockedDate(${block.id})" class="text-red-600 hover:text-red-800 p-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    `).join('');
}

function getFacilityName(facilityId) {
    const facility = facilities.find(f => f.id === facilityId);
    return facility ? facility.name : 'Unknown Facility';
}

function formatDate(dateStr) {
    const date = new Date(dateStr);
    return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
}

function formatDateForDB(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

function previousMonth() {
    currentMonth--;
    if (currentMonth < 0) {
        currentMonth = 11;
        currentYear--;
    }
    renderCalendar();
}

function nextMonth() {
    currentMonth++;
    if (currentMonth > 11) {
        currentMonth = 0;
        currentYear++;
    }
    renderCalendar();
}

function openBlockDateModal() {
    document.getElementById('block-date-modal').classList.add('active');
}

function closeBlockDateModal() {
    document.getElementById('block-date-modal').classList.remove('active');
    document.getElementById('block-date-form').reset();
}

async function deleteBlockedDate(id) {
    if (!confirm('Remove this blocked date period?')) return;
    
    try {
        const response = await fetch(`/admin/blocked-dates/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            showNotification('Blocked date removed', 'success');
            loadData();
        } else {
            showNotification(data.message || 'Failed to remove blocked date', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Failed to remove blocked date', 'error');
    }
}

document.getElementById('block-date-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    try {
        const formData = new FormData(this);
        
        const response = await fetch('/admin/blocked-dates', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            showNotification('Dates blocked successfully', 'success');
            closeBlockDateModal();
            loadData();
        } else {
            showNotification(data.message || 'Failed to block dates', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Failed to block dates', 'error');
    }
});

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 px-6 py-4 rounded-lg shadow-lg transform transition-all duration-300 ${
        type === 'success' ? 'bg-green-500' : 'bg-red-500'
    } text-white`;
    
    notification.innerHTML = `
        <div class="flex items-center gap-3">
            <span class="font-medium">${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    setTimeout(() => notification.remove(), 3000);
}
</script>
</body>
</html>
</x-admin-layout>