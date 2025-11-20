<x-admin-layout>
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Facilities Management - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .facility-card {
            transition: all 0.2s ease;
        }
        .facility-card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        .status-active { background: #d1fae5; color: #065f46; }
        .status-inactive { background: #fee2e2; color: #991b1b; }
        .modal {
            display: none;
        }
        .modal.active {
            display: flex;
        }
        .image-preview {
            max-width: 200px;
            max-height: 200px;
            object-fit: cover;
        }
    </style>
</head>
<body class="bg-gray-50">

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Facilities Management</h1>
                <p class="text-gray-600 mt-2">Manage facility information and settings</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.facilities.calendar') }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition-colors flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    Calendar
                </a>
                
                <a href="{{ route('admin.capacity.index') }}" class="bg-teal-600 text-white px-4 py-2 rounded-lg hover:bg-teal-700 transition-colors flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    Capacity
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-xl font-semibold text-gray-900">All Facilities</h2>
                <p class="text-sm text-gray-600 mt-1">View and manage your facilities</p>
            </div>
            <button onclick="openFacilityModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add New Facility
            </button>
        </div>

        <!-- Search and Filters -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="md:col-span-2">
                <input type="text" id="facility-search" placeholder="Search facilities..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
           <select id="facility-type-filter" 
                    class="w-full px-4 py-2.5 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 appearance-none cursor-pointer transition-all">
                <option value="">All Types</option>
                <option value="auditorium">Auditorium</option>
                <option value="conference">Conference Room</option>
                <option value="classroom">Classroom</option>
                <option value="gymnasium">Gymnasium</option>
                
                <option value="library">Library</option>
                
                <option value="sports">Sports Facility</option>
            </select>
            <select id="facility-status-filter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">All Status</option>
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>

        <!-- Facilities Grid -->
        <div id="facilities-list" class="grid grid-cols-1 gap-6">
            <!-- Will be populated by JavaScript -->
        </div>
    </div>
</div>

<!-- Facility Modal -->
<div id="facility-modal" class="modal fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto m-4">
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-semibold text-gray-900" id="facility-modal-title">Add New Facility</h3>
                <button onclick="closeFacilityModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="facility-form" class="space-y-6">
                <input type="hidden" id="facility-id" name="id">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Facility Name -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Facility Name *</label>
                        <input type="text" id="facility-name" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Type -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Type *</label>
                        <select id="facility-type-select" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 mb-2">
                            <option value="">Select Type</option>
                            <option value="auditorium">Auditorium</option>
                            <option value="conference">Conference Room</option>
                            <option value="classroom">Classroom</option>
                            <option value="gymnasium">Gymnasium</option>
                            <option value="theater">Theater</option>
                            <option value="library">Library</option>
                            <option value="outdoor">Outdoor Space</option>
                            <option value="sports">Sports Facility</option>
                            <option value="custom">Custom Type...</option>
                        </select>
                        
                        <input 
                            type="text" 
                            id="facility-type" 
                            name="type" 
                            placeholder="Enter custom facility type"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 hidden"
                            required>
                        
                        <p class="text-xs text-gray-500 mt-1">Select a type or choose "Custom Type" to enter your own</p>
                    </div>

                    <!-- Capacity -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Capacity *</label>
                        <input type="number" id="facility-capacity" name="capacity" required min="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Location -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Location *</label>
                        <select id="facility-location" name="location" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Location</option>
                            <option value="BCP Millionaire Campus">BCP Millionaire Campus</option>
                            <option value="BCP Quirino Highway">BCP Quirino Highway (Main Campus)</option>
                            <option value="BCP Annex Palma">BCP Annex Palma</option>
                            <option value="Millionaires Village">Millionaires Village (Basketball Court)</option>
                        </select>
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description *</label>
                        <textarea id="facility-description" name="description" required rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>

                    <!-- Features -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Features (comma-separated)</label>
                        <input type="text" id="facility-features" name="features" placeholder="Air Conditioning, WiFi, Stage, etc." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Equipment Available -->
                   <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Equipment Available</label>
                        <div id="equipment-list" class="space-y-2 mb-2">
                            <!-- Equipment items will be added here dynamically -->
                        </div>
                        <button type="button" onclick="addEquipmentField()" class="text-sm text-blue-600 hover:text-blue-800 font-medium flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Add Equipment
                        </button>
                        <p class="text-xs text-gray-500 mt-1">Add equipment with quantities, e.g., "Projector (2 units)", "Sound System", etc.</p>
                    </div>

                    <!-- Rules and Regulations -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Rules and Regulations</label>
                        <textarea id="facility-rules" name="rules_and_regulations" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>

                    <!-- Contact Information -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Contact Person</label>
                        <input type="text" id="facility-contact-person" name="contact_person" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Contact Phone</label>
                        <input type="tel" id="facility-contact-phone" name="contact_phone" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Contact Email</label>
                        <input type="email" id="facility-contact-email" name="contact_email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Image Upload -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Facility Image</label>
                        <input type="file" id="facility-image" name="image" accept="image/*" onchange="previewImage(event)" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <div id="image-preview-container" class="mt-4 hidden">
                            <img id="image-preview" class="image-preview rounded-lg border border-gray-300">
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="md:col-span-2">
                        <label class="flex items-center">
                            <input type="checkbox" id="facility-active" name="is_active" checked class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 mr-2">
                            <span class="text-sm font-medium text-gray-700">Active</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end space-x-4 pt-4 border-t border-gray-200">
                    <button type="button" onclick="closeFacilityModal()" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Save Facility
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
                <!-- Location Management Modal -->
                <div id="location-modal" class="modal fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50">
                    <div class="bg-white rounded-xl shadow-2xl max-w-5xl w-full max-h-[90vh] overflow-y-auto m-4">
                        <div class="p-6">
                            <div class="flex justify-between items-center mb-6">
                                <h3 class="text-2xl font-semibold text-gray-900">Manage Locations</h3>
                                <button onclick="closeLocationModal()" class="text-gray-400 hover:text-gray-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>

                            <!-- Add New Location Button -->
                            <div class="mb-6">
                                <button onclick="openLocationForm()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Add New Location
                                </button>
                            </div>

                            <!-- Location Form (Hidden by default) -->
                            <div id="location-form-container" class="hidden mb-6 p-4 bg-gray-50 rounded-lg">
                                <h4 class="text-lg font-semibold mb-4" id="location-form-title">Add New Location</h4>
                                <form id="location-form" class="space-y-4">
                                    <input type="hidden" id="location-id">
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Location Name *</label>
                                            <input type="text" id="location-name" required 
                                                placeholder="e.g., BCP South Campus"
                                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                        </div>
                                        
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Short Name *</label>
                                            <input type="text" id="location-short-name" required 
                                                placeholder="e.g., South Campus"
                                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                        </div>
                                        
                                        <div class="md:col-span-2">
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Full Address *</label>
                                            <textarea id="location-address" required rows="2"
                                                    placeholder="Enter the complete address"
                                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                                        </div>
                                        
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">City</label>
                                            <input type="text" id="location-city" 
                                                placeholder="e.g., Quezon City"
                                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                        </div>
                                        
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Province</label>
                                            <input type="text" id="location-province" 
                                                placeholder="e.g., Metro Manila"
                                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                        </div>
                                        
                                        <div class="md:col-span-2">
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                                            <textarea id="location-description" rows="2"
                                                    placeholder="Optional description or notes"
                                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                                        </div>
                                        
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Display Order</label>
                                            <input type="number" id="location-order" min="0" 
                                                placeholder="0"
                                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                        </div>
                                        
                                        <div class="flex items-center">
                                            <label class="flex items-center">
                                                <input type="checkbox" id="location-active" checked 
                                                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 mr-2">
                                                <span class="text-sm font-medium text-gray-700">Active</span>
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <div class="flex justify-end space-x-3 pt-4 border-t">
                                        <button type="button" onclick="cancelLocationForm()" 
                                                class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                                            Cancel
                                        </button>
                                        <button type="submit" 
                                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                            Save Location
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- Locations List -->
                            <div id="locations-list" class="space-y-3">
                                <!-- Will be populated by JavaScript -->
                            </div>
                        </div>
                    </div>
                </div>

<script>
let facilities = [];
let locations = []; 

// Load facilities AND locations on page load
document.addEventListener('DOMContentLoaded', function() {
    loadLocations(); 
    loadFacilities();
    setupFilters();
});

// NEW: Load locations dynamically
async function loadLocations() {
    try {
        const response = await fetch('/admin/locations');
        locations = await response.json();
        console.log('Loaded locations:', locations.length);
        populateLocationDropdowns();
    } catch (error) {
        console.error('Error loading locations:', error);
        showNotification('Failed to load locations', 'error');
    }
}

// NEW: Populate location dropdowns
function populateLocationDropdowns() {
    // Populate the location select in the facility modal
    const locationSelect = document.getElementById('facility-location');
    locationSelect.innerHTML = '<option value="">Select Location</option>';
    
    locations.forEach(location => {
        const option = document.createElement('option');
        option.value = location.address;
        option.textContent = `${location.short_name} - ${location.name}`;
        option.dataset.shortName = location.short_name;
        locationSelect.appendChild(option);
    });

    // Add "Manage Locations" option
    const manageOption = document.createElement('option');
    manageOption.value = '_manage_';
    manageOption.textContent = '➕ Manage Locations...';
    manageOption.style.fontWeight = 'bold';
    manageOption.style.color = '#3b82f6';
    locationSelect.appendChild(manageOption);
}

// Handle location select change
document.getElementById('facility-location').addEventListener('change', function() {
    if (this.value === '_manage_') {
        this.value = ''; // Reset selection
        openLocationManagementModal();
    }
});
// Location Management Functions
function openLocationManagementModal() {
    document.getElementById('location-modal').classList.add('active');
    renderLocationsList();
}

function closeLocationModal() {
    document.getElementById('location-modal').classList.remove('active');
    cancelLocationForm();
}

function openLocationForm(locationId = null) {
    const container = document.getElementById('location-form-container');
    const title = document.getElementById('location-form-title');
    const form = document.getElementById('location-form');
    
    if (locationId) {
        const location = locations.find(l => l.id === locationId);
        if (!location) return;
        
        title.textContent = 'Edit Location';
        document.getElementById('location-id').value = location.id;
        document.getElementById('location-name').value = location.name;
        document.getElementById('location-short-name').value = location.short_name;
        document.getElementById('location-address').value = location.address;
        document.getElementById('location-city').value = location.city || '';
        document.getElementById('location-province').value = location.province || '';
        document.getElementById('location-description').value = location.description || '';
        document.getElementById('location-order').value = location.order;
        document.getElementById('location-active').checked = location.is_active;
    } else {
        title.textContent = 'Add New Location';
        form.reset();
        document.getElementById('location-order').value = locations.length;
        document.getElementById('location-active').checked = true;
    }
    
    container.classList.remove('hidden');
}

function cancelLocationForm() {
    document.getElementById('location-form-container').classList.add('hidden');
    document.getElementById('location-form').reset();
}

document.getElementById('location-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const locationId = document.getElementById('location-id').value;
    const data = {
        name: document.getElementById('location-name').value,
        short_name: document.getElementById('location-short-name').value,
        address: document.getElementById('location-address').value,
        city: document.getElementById('location-city').value,
        province: document.getElementById('location-province').value,
        description: document.getElementById('location-description').value,
        order: parseInt(document.getElementById('location-order').value) || 0,
        is_active: document.getElementById('location-active').checked
    };
    
    try {
        const url = locationId ? `/admin/locations/${locationId}` : '/admin/locations';
        const method = locationId ? 'PUT' : 'POST';
        
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify(locationId ? { ...data, _method: 'PUT' } : data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification(locationId ? 'Location updated successfully' : 'Location created successfully', 'success');
            await loadLocations(); // Reload locations
            renderLocationsList();
            cancelLocationForm();
            
            // Refresh facilities display if needed
            loadFacilities();
        } else {
            showNotification(result.message || 'Operation failed', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Failed to save location', 'error');
    }
});

function renderLocationsList() {
    const container = document.getElementById('locations-list');
    
    if (locations.length === 0) {
        container.innerHTML = `
            <div class="text-center py-8 text-gray-500">
                <p>No locations found. Add your first location above.</p>
            </div>
        `;
        return;
    }
    
    container.innerHTML = locations.map(location => `
        <div class="flex items-center justify-between p-4 bg-white border border-gray-200 rounded-lg hover:shadow-md transition-shadow">
            <div class="flex-1">
                <div class="flex items-center mb-1">
                    <h4 class="text-lg font-semibold text-gray-900">${location.short_name}</h4>
                    <span class="ml-3 text-sm text-gray-500">${location.name}</span>
                    ${!location.is_active ? '<span class="ml-2 px-2 py-0.5 text-xs bg-gray-200 text-gray-600 rounded">Inactive</span>' : ''}
                </div>
                <p class="text-sm text-gray-600">${location.address}</p>
                ${location.description ? `<p class="text-xs text-gray-500 mt-1">${location.description}</p>` : ''}
                <div class="flex items-center mt-2 space-x-4 text-xs text-gray-500">
                    <span>Order: ${location.order}</span>
                    ${location.city ? `<span>📍 ${location.city}</span>` : ''}
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <button onclick="openLocationForm(${location.id})" 
                        class="px-3 py-2 text-blue-600 hover:bg-blue-50 rounded-lg text-sm font-medium">
                    Edit
                </button>
                <button onclick="deleteLocation(${location.id})" 
                        class="px-3 py-2 text-red-600 hover:bg-red-50 rounded-lg text-sm font-medium">
                    Delete
                </button>
            </div>
        </div>
    `).join('');
}

async function deleteLocation(id) {
    const location = locations.find(l => l.id === id);
    if (!location) return;
    
    if (!confirm(`Are you sure you want to delete "${location.name}"?\n\nThis action cannot be undone.`)) {
        return;
    }
    
    try {
        const response = await fetch(`/admin/locations/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('Location deleted successfully', 'success');
            await loadLocations();
            renderLocationsList();
            loadFacilities(); // Refresh facilities
        } else {
            showNotification(result.message || 'Failed to delete location', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Failed to delete location', 'error');
    }
}
// NEW: Group facilities by location dynamically
function groupFacilitiesByLocation(facilities) {
    const locationGroups = {};
    
    // Initialize location groups from dynamic locations
    locations.forEach(location => {
        locationGroups[location.name] = {
            info: {
                shortName: location.short_name,
                address: location.address,
                order: location.order
            },
            facilities: []
        };
    });
    
    // Assign facilities to locations
    facilities.forEach(facility => {
        // Find matching location by address
        const matchingLocation = locations.find(loc => 
            loc.address === facility.location || 
            facility.location.includes(loc.short_name) ||
            facility.location.includes(loc.name)
        );
        
        if (matchingLocation) {
            if (!locationGroups[matchingLocation.name]) {
                locationGroups[matchingLocation.name] = {
                    info: {
                        shortName: matchingLocation.short_name,
                        address: matchingLocation.address,
                        order: matchingLocation.order
                    },
                    facilities: []
                };
            }
            locationGroups[matchingLocation.name].facilities.push(facility);
        } else {
            // Unknown location - create a group for it
            if (!locationGroups['Other Locations']) {
                locationGroups['Other Locations'] = {
                    info: {
                        shortName: 'Other',
                        address: '',
                        order: 999
                    },
                    facilities: []
                };
            }
            locationGroups['Other Locations'].facilities.push(facility);
        }
    });
    
    // Return only groups with facilities, sorted by order
    const orderedGroups = {};
    Object.entries(locationGroups)
        .filter(([_, data]) => data.facilities.length > 0)
        .sort((a, b) => a[1].info.order - b[1].info.order)
        .forEach(([name, data]) => {
            orderedGroups[name] = data;
        });
    
    return orderedGroups;
}

async function loadFacilities() {
    try {
        const response = await fetch('/admin/facilities/data');
        facilities = await response.json();
        populateTypeFilter();  // Add this line
        renderFacilities();
    } catch (error) {
        console.error('Error loading facilities:', error);
        showNotification('Failed to load facilities', 'error');
    }
}
function populateTypeFilter() {
    const typeFilter = document.getElementById('facility-type-filter');
    const currentValue = typeFilter.value;
    
    // Get unique types from facilities
    const uniqueTypes = [...new Set(facilities.map(f => f.type))].sort();
    
    // Keep "All Types" option and rebuild the rest
    typeFilter.innerHTML = '<option value="">All Types</option>';
    
    uniqueTypes.forEach(type => {
        const option = document.createElement('option');
        option.value = type;
        option.textContent = formatType(type);
        typeFilter.appendChild(option);
    });
    
    // Restore previous selection if it still exists
    if (currentValue && uniqueTypes.includes(currentValue)) {
        typeFilter.value = currentValue;
    }
}

function renderFacilities(facilitiesToRender = null) {
    const container = document.getElementById('facilities-list');
    const items = facilitiesToRender || facilities;
    
    if (items.length === 0) {
        container.innerHTML = `
            <div class="col-span-full text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                <p class="text-gray-500 mb-4">No facilities found</p>
                <p class="text-sm text-gray-400">Add your first facility to get started</p>
            </div>
        `;
        return;
    }
    
    // Group facilities by location
    const locationGroups = groupFacilitiesByLocation(items);
    
    let html = '';
    
    Object.entries(locationGroups).forEach(([locationName, locationData]) => {
        const facilitiesCount = locationData.facilities.length;
        const activeFacilities = locationData.facilities.filter(f => f.is_active).length;
        
        html += `
            <div class="location-group col-span-full mb-8">
                <div class="location-header bg-white rounded-xl shadow-lg border border-gray-200 p-6 mb-4">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                                <h2 class="text-xl font-bold text-gray-900">${locationData.info.shortName}</h2>
                            </div>
                            <p class="text-sm text-gray-600 mb-3 leading-relaxed">${locationData.info.address}</p>
                            <div class="flex items-center space-x-6">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                    <span class="text-sm font-medium text-gray-700">${facilitiesCount} facilities</span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span class="text-sm font-medium text-green-600">${activeFacilities} active</span>
                                </div>
                            </div>
                        </div>
                        <div class="text-right ml-4">
                            <button 
                                onclick="toggleLocationGroup('${locationName.replace(/\s+/g, '-')}')"
                                class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium flex items-center transition-colors duration-200"
                                id="toggle-location-${locationName.replace(/\s+/g, '-')}"
                            >
                                <span class="toggle-text-location">Show</span>
                                <svg class="w-4 h-4 ml-2 transform transition-transform toggle-icon-location" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div id="location-${locationName.replace(/\s+/g, '-')}" class="location-facilities hidden">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 pl-4">
                        ${locationData.facilities.map(facility => createFacilityCard(facility)).join('')}
                    </div>
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
}
function createFacilityCard(facility) {
    return `
        <div class="facility-card bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="relative h-48 bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center">
                ${facility.image_url ? `
                    <img src="${facility.image_url}" alt="${facility.name}" class="w-full h-full object-cover" onerror="this.style.display='none'">
                ` : `
                    <svg class="w-16 h-16 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                `}
                <div class="absolute top-3 right-3">
                    <span class="status-badge status-${facility.is_active ? 'active' : 'inactive'}">
                        ${facility.is_active ? 'Active' : 'Inactive'}
                    </span>
                </div>
            </div>
            
            <div class="p-4">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">${facility.name}</h3>
                <p class="text-sm text-gray-600 mb-3 line-clamp-2">${facility.description || 'No description available'}</p>
                
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Type:</span>
                        <span class="font-medium capitalize">${formatType(facility.type)}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Capacity:</span>
                        <span class="font-medium">${facility.capacity} people</span>
                    </div>
                </div>
                
                <div class="mt-4 pt-4 border-t border-gray-100 flex gap-2">
                    <button onclick="editFacility(${facility.id})" class="flex-1 bg-blue-50 text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-100 text-sm font-medium transition-colors">
                        Edit
                    </button>
                    <button onclick="deleteFacility(${facility.id})" class="flex-1 bg-red-50 text-red-600 px-3 py-2 rounded-lg hover:bg-red-100 text-sm font-medium transition-colors">
                        Remove
                    </button>
                </div>
            </div>
        </div>
    `;
}



function toggleLocationGroup(locationKey) {
    const locationDiv = document.getElementById(`location-${locationKey}`);
    const toggleButton = document.getElementById(`toggle-location-${locationKey}`);
    const toggleText = toggleButton.querySelector('.toggle-text-location');
    const toggleIcon = toggleButton.querySelector('.toggle-icon-location');
    
    if (locationDiv.classList.contains('hidden')) {
        locationDiv.classList.remove('hidden');
        toggleText.textContent = 'Hide';
        toggleIcon.style.transform = 'rotate(180deg)';
    } else {
        locationDiv.classList.add('hidden');
        toggleText.textContent = 'Show';
        toggleIcon.style.transform = 'rotate(0deg)';
    }
}

function formatType(type) {
    const types = {
        'auditorium': 'Auditorium',
        'conference': 'Conference Room',
        'classroom': 'Classroom',
        'gymnasium': 'Gymnasium',
        'theater': 'Theater',
        'library': 'Library',
        'outdoor': 'Outdoor Space',
        'sports': 'Sports Facility'
    };
    
    // If it's a predefined type, return the formatted version
    if (types[type]) {
        return types[type];
    }
    
    // For custom types, capitalize each word
    return type
        .split(' ')
        .map(word => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
        .join(' ');
}

document.getElementById('facility-type-select').addEventListener('change', function() {
    const customInput = document.getElementById('facility-type');
    const value = this.value;
    
    if (value === 'custom') {
        customInput.classList.remove('hidden');
        customInput.required = true;
        customInput.value = '';
        customInput.focus();
    } else {
        customInput.classList.add('hidden');
        customInput.required = false;
        customInput.value = value;
    }
});

function setupFilters() {
    const searchInput = document.getElementById('facility-search');
    const typeFilter = document.getElementById('facility-type-filter');
    const statusFilter = document.getElementById('facility-status-filter');
    
    const applyFilters = () => {
        const searchTerm = searchInput.value.toLowerCase();
        const typeValue = typeFilter.value;
        const statusValue = statusFilter.value;
        
        const filtered = facilities.filter(facility => {
            const matchesSearch = !searchTerm || 
                facility.name.toLowerCase().includes(searchTerm) ||
                (facility.description && facility.description.toLowerCase().includes(searchTerm)) ||
                facility.location.toLowerCase().includes(searchTerm);
            
            // Simple exact match on type
            const matchesType = !typeValue || facility.type === typeValue;
            
            const matchesStatus = !statusValue || facility.is_active === (statusValue === '1');
            
            return matchesSearch && matchesType && matchesStatus;
        });
        
        renderFacilities(filtered);
    };
    
    searchInput.addEventListener('input', applyFilters);
    typeFilter.addEventListener('change', applyFilters);
    statusFilter.addEventListener('change', applyFilters);
}

function openFacilityModal(facilityId = null) {
    const modal = document.getElementById('facility-modal');
    const form = document.getElementById('facility-form');
    const title = document.getElementById('facility-modal-title');
    
    if (facilityId) {
        const facility = facilities.find(f => f.id === facilityId);
        if (!facility) return;
        
        title.textContent = 'Edit Facility';
        populateForm(facility);
    } else {
        title.textContent = 'Add New Facility';
        form.reset();
        document.getElementById('image-preview-container').classList.add('hidden');
        
        // NEW: Initialize with one empty equipment field for new facilities
        const equipmentContainer = document.getElementById('equipment-list');
        equipmentContainer.innerHTML = '';
        addEquipmentField();
    }
    
    modal.classList.add('active');
}

function closeFacilityModal() {
    document.getElementById('facility-modal').classList.remove('active');
    document.getElementById('facility-form').reset();
}

function populateForm(facility) {
    // Basic fields
    document.getElementById('facility-id').value = facility.id;
    document.getElementById('facility-name').value = facility.name;

    const typeSelect = document.getElementById('facility-type-select');
    const typeInput = document.getElementById('facility-type');
    const predefinedTypes = ['auditorium', 'conference', 'classroom', 'gymnasium', 'theater', 'library', 'outdoor', 'sports'];

    if (predefinedTypes.includes(facility.type)) {
        typeSelect.value = facility.type;
        typeInput.classList.add('hidden');
        typeInput.value = facility.type;
    } else {
        // Custom type
        typeSelect.value = 'custom';
        typeInput.classList.remove('hidden');
        typeInput.value = facility.type;
    }
    document.getElementById('facility-capacity').value = facility.capacity;
    document.getElementById('facility-location').value = facility.location;
    document.getElementById('facility-description').value = facility.description || '';
    
    // Features - comma-separated (keeping as is)
    document.getElementById('facility-features').value = Array.isArray(facility.features) ? facility.features.join(', ') : '';
    
    // Equipment - NEW: Dynamic list handling
    const equipmentContainer = document.getElementById('equipment-list');
    equipmentContainer.innerHTML = ''; // Clear existing fields
    
    if (facility.equipment_available && Array.isArray(facility.equipment_available) && facility.equipment_available.length > 0) {
        facility.equipment_available.forEach(equipment => {
            addEquipmentField(equipment);
        });
    } else {
        // Add one empty field if no equipment exists
        addEquipmentField();
    }
    
    // Other fields
    document.getElementById('facility-rules').value = facility.rules_and_regulations || '';
    document.getElementById('facility-contact-person').value = facility.contact_person || '';
    document.getElementById('facility-contact-phone').value = facility.contact_phone || '';
    document.getElementById('facility-contact-email').value = facility.contact_email || '';
    document.getElementById('facility-active').checked = facility.is_active;
    
    // Image preview
    if (facility.image_url) {
        const preview = document.getElementById('image-preview');
        const container = document.getElementById('image-preview-container');
        preview.src = facility.image_url;
        container.classList.remove('hidden');
    } else {
        document.getElementById('image-preview-container').classList.add('hidden');
    }
}

function editFacility(id) {
    openFacilityModal(id);
}

async function deleteFacility(id) {
    if (!confirm('Are you sure you want to remove this facility? This action cannot be undone.')) {
        return;
    }
    
    try {
        const response = await fetch(`/admin/facilities/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            showNotification('Facility removed successfully', 'success');
            loadFacilities();
        } else {
            showNotification(data.message || 'Failed to delete facility', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Failed to remove facility', 'error');
    }
}

function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('image-preview');
            const container = document.getElementById('image-preview-container');
            preview.src = e.target.result;
            container.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
}

document.getElementById('facility-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<svg class="animate-spin h-5 w-5 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
    
    try {
        const formData = new FormData(this);
        const facilityId = document.getElementById('facility-id').value;
        
        const features = formData.get('features');
        const equipment = formData.get('equipment_available');
        
        if (features) {
            formData.delete('features');
            features.split(',').forEach(f => formData.append('features[]', f.trim()));
        }
        
        if (equipment) {
            formData.delete('equipment_available');
            equipment.split(',').forEach(e => formData.append('equipment_available[]', e.trim()));
        }
        
        const isActiveCheckbox = document.getElementById('facility-active');
        formData.set('is_active', isActiveCheckbox.checked ? '1' : '0');
        
        if (facilityId) {
            formData.append('_method', 'PUT');
        }
        
        const url = facilityId ? `/admin/facilities/${facilityId}` : '/admin/facilities';
        
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            showNotification(facilityId ? 'Facility updated successfully' : 'Facility created successfully', 'success');
            closeFacilityModal();
            loadFacilities();
        } else {
            showNotification(data.message || 'Operation failed', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Failed to save facility', 'error');
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    }
});

function addEquipmentField(value = '') {
    const container = document.getElementById('equipment-list');
    const equipmentDiv = document.createElement('div');
    equipmentDiv.className = 'flex gap-2';
    equipmentDiv.innerHTML = `
        <input type="text" 
               name="equipment_available[]" 
               value="${escapeHtml(value)}" 
               placeholder="e.g., Projector (2 units), Sound System"
               class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
        <button type="button" 
                onclick="this.parentElement.remove()" 
                class="px-3 py-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    `;
    container.appendChild(equipmentDiv);
}

function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 px-6 py-4 rounded-lg shadow-lg transform transition-all duration-300 ${
        type === 'success' ? 'bg-green-500' : 
        type === 'error' ? 'bg-red-500' : 
        'bg-blue-500'
    } text-white`;
    
    notification.innerHTML = `
        <div class="flex items-center gap-3">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                ${type === 'success' ? 
                    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>' :
                    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>'
                }
            </svg>
            <span class="font-medium">${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 100);
    
    setTimeout(() => {
        notification.style.transform = 'translateX(400px)';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}
</script>
</body>
</html>
</x-admin-layout>