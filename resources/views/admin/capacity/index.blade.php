<x-admin-layout>
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Capacity Management - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .capacity-card {
            transition: all 0.2s ease;
        }
        .capacity-card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }
    </style>
</head>
<body class="bg-gray-50">

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Capacity Management</h1>
                <p class="text-gray-600 mt-2">Monitor facility capacity and utilization</p>
            </div>
            <a href="{{ route('admin.facilities.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Facilities
            </a>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium text-gray-600">Total Facilities</h3>
                <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
            <p class="text-3xl font-bold text-gray-900" id="total-facilities">0</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium text-gray-600">Total Capacity</h3>
                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
            <p class="text-3xl font-bold text-gray-900" id="total-capacity">0</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium text-gray-600">Current Bookings</h3>
                <svg class="w-8 h-8 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
            <p class="text-3xl font-bold text-gray-900" id="current-bookings">0</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium text-gray-600">Avg Utilization</h3>
                <svg class="w-8 h-8 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
            </div>
            <p class="text-3xl font-bold text-gray-900" id="avg-utilization">0%</p>
        </div>
    </div>

    <!-- Capacity Details -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-6">Facility Capacity Details</h2>
        
        <div id="capacity-overview" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Will be populated by JavaScript -->
        </div>
    </div>
</div>

<script>
let capacityData = [];

document.addEventListener('DOMContentLoaded', function() {
    loadCapacityData();
});

async function loadCapacityData() {
    try {
        const response = await fetch('/admin/capacity/data');
        capacityData = await response.json();
        
        renderCapacityOverview();
        updateSummaryStats();
    } catch (error) {
        console.error('Error loading capacity data:', error);
        showNotification('Failed to load capacity data', 'error');
    }
}

function renderCapacityOverview() {
    const container = document.getElementById('capacity-overview');
    
    if (capacityData.length === 0) {
        container.innerHTML = `
            <div class="col-span-full text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                <p class="text-gray-500 mb-4">No facility data available</p>
                <p class="text-sm text-gray-400">Add facilities to track capacity</p>
            </div>
        `;
        return;
    }
    
    container.innerHTML = capacityData.map(facility => {
        const utilizationColor = getUtilizationColor(facility.utilization_rate);
        const availableCapacity = facility.capacity - facility.current_bookings;
        
        return `
            <div class="capacity-card bg-white rounded-xl border border-gray-200 p-6">
                <h4 class="font-semibold text-gray-900 mb-4">${facility.name}</h4>
                
                <div class="space-y-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Max Capacity:</span>
                        <span class="font-medium">${facility.capacity} people</span>
                    </div>
                    
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Current Bookings:</span>
                        <span class="font-medium">${facility.current_bookings}</span>
                    </div>
                    
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Available Capacity:</span>
                        <span class="font-medium text-green-600">${availableCapacity}</span>
                    </div>
                    
                    <div>
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-gray-600">Utilization:</span>
                            <span class="font-medium ${utilizationColor}">${facility.utilization_rate}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="${getUtilizationBarColor(facility.utilization_rate)} h-3 rounded-full transition-all duration-500" 
                                 style="width: ${Math.min(facility.utilization_rate, 100)}%"></div>
                        </div>
                    </div>
                    
                    <div class="pt-3 border-t border-gray-100">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-gray-500">Status:</span>
                            <span class="${getStatusClass(facility.utilization_rate)}">${getStatus(facility.utilization_rate)}</span>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

function updateSummaryStats() {
    const totalFacilities = capacityData.length;
    const totalCapacity = capacityData.reduce((sum, f) => sum + f.capacity, 0);
    const currentBookings = capacityData.reduce((sum, f) => sum + f.current_bookings, 0);
    const avgUtilization = totalFacilities > 0 
        ? (capacityData.reduce((sum, f) => sum + f.utilization_rate, 0) / totalFacilities).toFixed(1)
        : 0;
    
    document.getElementById('total-facilities').textContent = totalFacilities;
    document.getElementById('total-capacity').textContent = totalCapacity.toLocaleString();
    document.getElementById('current-bookings').textContent = currentBookings;
    document.getElementById('avg-utilization').textContent = avgUtilization + '%';
}

function getUtilizationColor(rate) {
    if (rate >= 80) return 'text-red-600';
    if (rate >= 60) return 'text-orange-600';
    if (rate >= 40) return 'text-yellow-600';
    return 'text-green-600';
}

function getUtilizationBarColor(rate) {
    if (rate >= 80) return 'bg-red-500';
    if (rate >= 60) return 'bg-orange-500';
    if (rate >= 40) return 'bg-yellow-500';
    return 'bg-green-500';
}

function getStatus(rate) {
    if (rate >= 80) return 'High Utilization';
    if (rate >= 60) return 'Moderate Use';
    if (rate >= 40) return 'Available';
    return 'Low Usage';
}

function getStatusClass(rate) {
    if (rate >= 80) return 'px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium';
    if (rate >= 60) return 'px-2 py-1 bg-orange-100 text-orange-700 rounded-full text-xs font-medium';
    if (rate >= 40) return 'px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium';
    return 'px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium';
}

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