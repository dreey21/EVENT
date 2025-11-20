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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Request Form - User Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .form-transition {
            transition: all 0.3s ease;
        }
        .step-indicator {
            transition: all 0.3s ease;
        }
        .step-indicator.active {
            background: linear-gradient(135deg, #3B82F6, #1D4ED8);
            color: white;
        }
        .step-indicator.completed {
            background: linear-gradient(135deg, #10B981, #059669);
            color: white;
        }
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .facility-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .location-section {
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .location-header {
            background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
            padding: 1rem;
            cursor: pointer;
            display: flex;
            justify-content: between;
            align-items: center;
            transition: all 0.3s ease;
        }

        .location-header:hover {
            background: linear-gradient(135deg, #e5e7eb, #d1d5db);
        }

        .location-header.expanded {
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        }

        .location-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            padding: 0 1rem;
        }

        .location-content.expanded {
            max-height: 2000px;
            padding: 1rem;
        }

        .chevron-icon {
            transition: transform 0.3s ease;
        }

        .chevron-icon.rotated {
            transform: rotate(180deg);
        }
        .time-slot:hover {
            background: #EBF8FF;
            border-color: #3B82F6;
        }
        .time-slot.selected {
            background: #3B82F6;
            color: white;
            border-color: #1D4ED8;
        }
        .classroom-number-field {
            animation: slideDown 0.3s ease-out;
        }
        @keyframes slideDown {
            from {
                opacity: 0;
                max-height: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                max-height: 200px;
                transform: translateY(0);
            }
        }
        .section-header {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
            font-weight: bold;
            padding: 0.75rem 1rem;
            margin: -2rem -2rem 1.5rem -2rem;
            font-size: 1.1rem;
        }
        .file-input-hover:hover {
            background-color: #f3f4f6;
        }
        .upload-zone {
            border: 2px dashed #d1d5db;
            transition: all 0.3s ease;
        }
        .upload-zone.dragover {
            border-color: #3b82f6;
            background-color: #eff6ff;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between py-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Create Booking (Admin)</h1>
                    <p class="text-gray-600 mt-2">Create a facility booking on behalf of a user</p>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="<?php echo e(route('admin.bookings.index')); ?>" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Back to Bookings
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Step Indicator -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="step-indicator active w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold" id="step-1-indicator">1</div>
                    <div class="w-16 h-1 bg-gray-200 mx-2" id="line-1"></div>
                    <div class="step-indicator w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold bg-gray-200 text-gray-600" id="step-2-indicator">2</div>
                    <div class="w-16 h-1 bg-gray-200 mx-2" id="line-2"></div>
                    <div class="step-indicator w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold bg-gray-200 text-gray-600" id="step-3-indicator">3</div>
                    <div class="w-16 h-1 bg-gray-200 mx-2" id="line-3"></div>
                    <div class="step-indicator w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold bg-gray-200 text-gray-600" id="step-4-indicator">4</div>
                </div>
                <div class="text-sm text-gray-600">
                    Step <span id="current-step">1</span> of 4
                </div>
            </div>
            <div class="flex items-center justify-between mt-2">
                <span class="text-xs text-gray-500">Request Details</span>
                <span class="text-xs text-gray-500">Event Information</span>
                <span class="text-xs text-gray-500">Facility & Documents</span>
                <span class="text-xs text-gray-500">Review & Submit</span>
            </div>
        </div>

        <!-- Form Container -->
        <form id="booking-form" class="bg-white rounded-xl shadow-sm border border-gray-100 no-loader" 
            action="<?php echo e(route('admin.bookings.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
           
            
            <!-- Step 1: Request Details -->
            <div id="step-1" class="step-content p-8 fade-in">
                <div class="section-header">REQUEST DETAILS</div>
                
                <!-- HIDDEN: User ID automatically set to logged-in admin -->
                <input type="hidden" id="user_id" name="user_id" value="<?php echo e(Auth::id()); ?>">
                
                <!-- Info message showing who the booking is for -->
                <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <p class="text-sm font-medium text-blue-900">Creating booking as:</p>
                            <p class="text-sm text-blue-700 mt-1"><?php echo e(Auth::user()->name); ?> (<?php echo e(Auth::user()->email); ?>)</p>
                        </div>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Event Requested By -->
                    <div>
                        <label for="requested_by" class="block text-sm font-medium text-gray-700 mb-2">Event Requested By *</label>
                        <input type="text" id="requested_by" name="requested_by" required 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Your full name" value="<?php echo e(Auth::user()->name ?? ''); ?>">
                    </div>

                    <!-- Position/Designation -->
                    <div>
                        <label for="position_designation" class="block text-sm font-medium text-gray-700 mb-2">Position / Designation *</label>
                        <input type="text" id="position_designation" name="position_designation" required 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Your position or designation">
                    </div>

                    <!-- Organization/Department -->
                    <div>
                        <label for="department" class="block text-sm font-medium text-gray-700 mb-2">Organization / Department *</label>
                        <input type="text" id="department" name="department" required 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Your department or organization">
                    </div>

                    <!-- Contact Number/Email -->
                    <div>
                        <label for="contact_info" class="block text-sm font-medium text-gray-700 mb-2">Contact Number / Email *</label>
                        <input type="text" id="contact_info" name="contact_info" required 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Phone number or email" value="<?php echo e(Auth::user()->email ?? ''); ?>">
                    </div>

                    <!-- Date of Submission (Auto-filled) -->
                    <div class="md:col-span-2">
                        <label for="submission_date" class="block text-sm font-medium text-gray-700 mb-2">Date of Submission</label>
                        <input type="date" id="submission_date" name="submission_date" readonly
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50"
                            value="<?php echo e(date('Y-m-d')); ?>">
                    </div>
                </div>

                <div class="flex justify-end mt-8">
                    <button type="button" onclick="nextStep()" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                        Next: Event Information
                    </button>
                </div>
            </div>

            <!-- Step 2: Event Information -->
            <div id="step-2" class="step-content p-8 hidden">
                <div class="section-header">EVENT INFORMATION</div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Event Name -->
                    <div class="md:col-span-2">
                        <label for="event_name" class="block text-sm font-medium text-gray-700 mb-2">Event Name *</label>
                        <input type="text" id="event_name" name="event_name" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Enter the name of your event">
                    </div>

                    <!-- Purpose -->
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Purpose / Description *</label>
                        <textarea id="description" name="description" rows="4" required
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                  placeholder="Provide details about your event purpose and description..."></textarea>
                    </div>

                    <!-- Participants -->
                    <div>
                        <label for="expected_attendees" class="block text-sm font-medium text-gray-700 mb-2">Participants / Expected Attendees *</label>
                        <input type="number" id="expected_attendees" name="expected_attendees" required min="1"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Number of participants">
                    </div>

                    <!-- Modality -->
                    <div>
                        <label for="modality" class="block text-sm font-medium text-gray-700 mb-2">Modality</label>
                        <select id="modality" name="modality" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="Face-to-Face">Face-to-Face</option>
                            <option value="Online">Online</option>
                            <option value="Hybrid">Hybrid</option>
                        </select>
                    </div>

                    <!-- Event Date -->
                    <div>
                        <label for="event_date" class="block text-sm font-medium text-gray-700 mb-2">Event Date *</label>
                        <input type="date" id="event_date" name="event_date" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               min="">
                    </div>

                    <!-- Event Time -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Event Time *</label>
                        <div class="grid grid-cols-2 gap-3">
                            <select id="start_time" name="start_time" required 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Start Time</option>
                                <option value="07:00">7:00 AM</option>
                                <option value="07:30">7:30 AM</option>
                                <option value="08:00">8:00 AM</option>
                                <option value="08:30">8:30 AM</option>
                                <option value="09:00">9:00 AM</option>
                                <option value="09:30">9:30 AM</option>
                                <option value="10:00">10:00 AM</option>
                                <option value="10:30">10:30 AM</option>
                                <option value="11:00">11:00 AM</option>
                                <option value="11:30">11:30 AM</option>
                                <option value="12:00">12:00 PM</option>
                                <option value="12:30">12:30 PM</option>
                                <option value="13:00">1:00 PM</option>
                                <option value="13:30">1:30 PM</option>
                                <option value="14:00">2:00 PM</option>
                                <option value="14:30">2:30 PM</option>
                                <option value="15:00">3:00 PM</option>
                                <option value="15:30">3:30 PM</option>
                                <option value="16:00">4:00 PM</option>
                                <option value="16:30">4:30 PM</option>
                                <option value="17:00">5:00 PM</option>
                                <option value="17:30">5:30 PM</option>
                                <option value="18:00">6:00 PM</option>
                                <option value="18:30">6:30 PM</option>
                                <option value="19:00">7:00 PM</option>
                                <option value="19:30">7:30 PM</option>
                                <option value="20:00">8:00 PM</option>
                                <option value="20:30">8:30 PM</option>
                                <option value="21:00">9:00 PM</option>
                                <option value="21:30">9:30 PM</option>
                                <option value="22:00">10:00 PM</option>
                            </select>
                            
                            <select id="end_time" name="end_time" required 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">End Time</option>
                                <option value="07:30">7:30 AM</option>
                                <option value="08:00">8:00 AM</option>
                                <option value="08:30">8:30 AM</option>
                                <option value="09:00">9:00 AM</option>
                                <option value="09:30">9:30 AM</option>
                                <option value="10:00">10:00 AM</option>
                                <option value="10:30">10:30 AM</option>
                                <option value="11:00">11:00 AM</option>
                                <option value="11:30">11:30 AM</option>
                                <option value="12:00">12:00 PM</option>
                                <option value="12:30">12:30 PM</option>
                                <option value="13:00">1:00 PM</option>
                                <option value="13:30">1:30 PM</option>
                                <option value="14:00">2:00 PM</option>
                                <option value="14:30">2:30 PM</option>
                                <option value="15:00">3:00 PM</option>
                                <option value="15:30">3:30 PM</option>
                                <option value="16:00">4:00 PM</option>
                                <option value="16:30">4:30 PM</option>
                                <option value="17:00">5:00 PM</option>
                                <option value="17:30">5:30 PM</option>
                                <option value="18:00">6:00 PM</option>
                                <option value="18:30">6:30 PM</option>
                                <option value="19:00">7:00 PM</option>
                                <option value="19:30">7:30 PM</option>
                                <option value="20:00">8:00 PM</option>
                                <option value="20:30">8:30 PM</option>
                                <option value="21:00">9:00 PM</option>
                                <option value="21:30">9:30 PM</option>
                                <option value="22:00">10:00 PM</option>
                                <option value="22:30">10:30 PM</option>
                            </select>
                        </div>
                    </div>

                    <!-- Venue (will be filled after facility selection) -->
                    <div>
                        <label for="venue" class="block text-sm font-medium text-gray-700 mb-2">Venue</label>
                        <input type="text" id="venue" name="venue" readonly
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50"
                               placeholder="Will be set after facility selection">
                    </div>

                    <!-- Overall In-Charge -->
                    <div>
                        <label for="overall_in_charge" class="block text-sm font-medium text-gray-700 mb-2">Overall In-Charge</label>
                        <input type="text" id="overall_in_charge" name="overall_in_charge" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Person responsible for the event">
                    </div>
                </div>
                    

                <!-- Event Committee Assignments -->
                <div class="mt-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">EVENT COMMITTEE ASSIGNMENTS</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="invitation_committee" class="block text-sm font-medium text-gray-700 mb-1">1. Invitation Committee:</label>
                            <input type="text" id="invitation_committee" name="invitation_committee" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="program_committee" class="block text-sm font-medium text-gray-700 mb-1">2. Program Committee:</label>
                            <input type="text" id="program_committee" name="program_committee" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="sound_system_committee" class="block text-sm font-medium text-gray-700 mb-1">3. Sound System Committee:</label>
                            <input type="text" id="sound_system_committee" name="sound_system_committee" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="stage_decoration_committee" class="block text-sm font-medium text-gray-700 mb-1">4. Stage Decoration Committee:</label>
                            <input type="text" id="stage_decoration_committee" name="stage_decoration_committee" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="demolition_cleanup_committee" class="block text-sm font-medium text-gray-700 mb-1">5. Demolition / Clean-Up Committee:</label>
                            <input type="text" id="demolition_cleanup_committee" name="demolition_cleanup_committee" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="food_refreshments_committee" class="block text-sm font-medium text-gray-700 mb-1">6. Food / Refreshments Committee:</label>
                            <input type="text" id="food_refreshments_committee" name="food_refreshments_committee" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="safety_security_committee" class="block text-sm font-medium text-gray-700 mb-1">7. Safety & Security Committee:</label>
                            <input type="text" id="safety_security_committee" name="safety_security_committee" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="documentation_committee" class="block text-sm font-medium text-gray-700 mb-1">8. Documentation Committee:</label>
                            <input type="text" id="documentation_committee" name="documentation_committee" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="registration_committee" class="block text-sm font-medium text-gray-700 mb-1">9. Registration Committee:</label>
                            <input type="text" id="registration_committee" name="registration_committee" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="evaluation_committee" class="block text-sm font-medium text-gray-700 mb-1">10. Evaluation Committee:</label>
                            <input type="text" id="evaluation_committee" name="evaluation_committee" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                </div>

                <div class="flex justify-between items-center mt-8">
                    <button type="button" onclick="previousStep()" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">
                        Previous
                    </button>
                    <button type="button" onclick="nextStep()" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                        Next: Facility & Documents
                    </button>
                </div>

            </div>

            <!-- Step 3: Select Facility -->
            <div id="step-3" class="step-content p-8 hidden">
                <div class="section-header">SELECT FACILITY & UPLOAD DOCUMENTS</div>
                
                <!-- Facility Filters -->
                <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                    <div class="flex flex-wrap items-center gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Capacity Needed</label>
                            <select id="capacity-filter" class="px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                                <option value="">Any Capacity</option>
                                <option value="25">Up to 25</option>
                                <option value="50">Up to 50</option>
                                <option value="100">Up to 100</option>
                                <option value="200">Up to 200</option>
                                <option value="300">300+</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Facility Type</label>
                            <select id="type-filter" class="px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                                <option value="">All Types</option>
                                <option value="auditorium">Auditorium</option>
                                <option value="gymnasium">Gymnasium</option>
                                <option value="library">Library</option>
                                <option value="conference">Conference Room</option>
                                <option value="sports">Sports Court</option>
                                <option value="ceremony">Ceremony</option>
                                <option value="training">Training Ground</option>
                                <option value="practice">Practice Ground</option>
                                <option value="classroom">Classroom</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                            <select id="location-filter" class="px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                                <option value="">All Locations</option>
                                
                            </select>
                        </div>
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                            <input type="text" id="facility-search" placeholder="Search facilities..." 
                                class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                </div>

                <!-- Classroom Number Selection (Hidden by default) -->
                <div id="classroom-number-section" class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg hidden classroom-number-field">
                    <h3 class="text-lg font-medium text-blue-900 mb-3">Classroom Number</h3>
                    <p class="text-sm text-blue-700 mb-4">Since you selected a classroom, please specify which room number you'd like to book:</p>
                    
                    <div>
                        <label for="classroom_number" class="block text-sm font-medium text-blue-700 mb-2">Room Number #</label>
                        <input type="text" 
                            id="classroom_number" 
                            name="classroom_number" 
                           
                            class="w-full px-4 py-3 border border-blue-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="e.g., 201, 401, Room 205">
                        <p class="text-xs text-blue-600 mt-2">Enter the specific room number for this classroom booking</p>
                    </div>
                </div>

                <!-- Available Facilities -->
                <div id="facilities-container" class="mb-8">
                    <!-- Facilities will be populated here with collapsible locations -->
                </div>

                <!-- Equipment Needed -->
                <div class="mb-8 hidden" id="equipment-section">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Equipment Available</h3>
                    <p class="text-sm text-gray-600 mb-4">Select the equipment you need for your event.</p>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3" id="equipment-grid">
                        <!-- Equipment options will be populated dynamically when facility is selected -->
                    </div>
                </div>

                <!-- File Attachments -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Pre-Event Requirements (File Attachments)</h3>
                    <p class="text-sm text-gray-600 mb-4">Upload the required documents as PDF or DOCX files. Each file should be under 10MB.</p>
                    
                    <div class="space-y-4">
                        <!-- Letter of Request -->
                        <div class="border border-gray-200 rounded-lg p-4 file-input-hover">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                1. Letter of Request (signed by Program Head or Dean) *
                            </label>
                            <div class="flex items-center space-x-4">
                                <input type="file" 
                                       id="letter_of_request" 
                                       name="letter_of_request" 
                                       accept=".pdf,.docx,.doc"
                                       class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                <span class="text-xs text-red-500 font-medium">Required</span>
                            </div>
                        </div>

                        <!-- Student Board Resolution -->
                        <div class="border border-gray-200 rounded-lg p-4 file-input-hover">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                2. Student Board Resolution
                            </label>
                            <p class="text-xs text-gray-500 mb-2">Required if the event will be held outside the school or involves a proposal for collections</p>
                            <input type="file" 
                                   id="student_board_resolution" 
                                   name="student_board_resolution" 
                                   accept=".pdf,.docx,.doc"
                                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>

                        <!-- Event Program/Invitation -->
                        <div class="border border-gray-200 rounded-lg p-4 file-input-hover">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                3. Event Program / Invitation
                            </label>
                            <input type="file" 
                                   id="event_program" 
                                   name="event_program" 
                                   accept=".pdf,.docx,.doc"
                                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>

                        <!-- List of Permits -->
                        <div class="border border-gray-200 rounded-lg p-4 file-input-hover">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                4. List of Permits Needed
                            </label>
                            <p class="text-xs text-gray-500 mb-2">If applicable</p>
                            <input type="file" 
                                   id="permits_list" 
                                   name="permits_list" 
                                   accept=".pdf,.docx,.doc"
                                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>

                        <!-- Copy of Certificate -->
                        <div class="border border-gray-200 rounded-lg p-4 file-input-hover">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                5. Copy of Certificate
                            </label>
                            <p class="text-xs text-gray-500 mb-2">If applicable</p>
                            <input type="file" 
                                   id="certificate_copy" 
                                   name="certificate_copy" 
                                   accept=".pdf,.docx,.doc"
                                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>
                    </div>

                    <!-- File Upload Summary -->
                    <div id="file-upload-summary" class="mt-4 p-4 bg-gray-50 rounded-lg hidden">
                        <h4 class="text-sm font-medium text-gray-700 mb-2">Uploaded Files:</h4>
                        <ul id="uploaded-files-list" class="text-sm text-gray-600 space-y-1"></ul>
                    </div>
                </div>

                <!-- Additional Notes -->
                <div class="mb-6">
                    <label for="additional_notes" class="block text-sm font-medium text-gray-700 mb-2">Additional Notes</label>
                    <textarea id="additional_notes" name="additional_notes" rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Any special requirements or additional information..."></textarea>
                </div>

                <div class="flex justify-between mt-8">
                    <button type="button" onclick="previousStep()" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">
                        Previous
                    </button>
                    <button type="button" onclick="nextStep()" id="facility-next-btn" disabled class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium disabled:bg-gray-300 disabled:cursor-not-allowed">
                        Next: Review Request
                    </button>
                </div>
            </div>
            <!-- Step 4: Review & Submit -->
            <div id="step-4" class="step-content p-8 hidden">
                <div class="section-header">REVIEW & SUBMIT</div>
                
                
                <div class="bg-gray-50 rounded-lg p-6 mb-6">
                    <div id="booking-summary">
                        <!-- Booking summary will be populated here -->
                    </div>
                </div>

                
                <div class="bg-green-50 border border-green-200 rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-semibold text-green-800 mb-4">ADMIN OPTIONS:</h3>
                    
                    <div class="space-y-4">
                        <!-- Auto-approve checkbox -->
                        <label class="flex items-start">
                            <input type="checkbox" id="auto_approve" name="auto_approve" value="1" 
                                class="mr-3 mt-1 rounded border-gray-300 text-green-600 focus:ring-2 focus:ring-green-500">
                            <div class="text-sm">
                                <span class="font-medium text-gray-900">Auto-approve this booking</span>
                                <p class="text-gray-600 mt-1">If checked, this booking will be automatically approved without requiring further review.</p>
                            </div>
                        </label>
                        
                        <!-- Admin notes -->
                        <div>
                            <label for="admin_notes" class="block text-sm font-medium text-gray-700 mb-2">Admin Notes (Optional)</label>
                            <textarea id="admin_notes" name="admin_notes" rows="3"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                    placeholder="Add any admin notes or special instructions..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Important Reminders -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-semibold text-yellow-800 mb-4">IMPORTANT REMINDERS:</h3>
                    <ul class="list-disc list-inside text-sm text-yellow-700 space-y-2">
                        <li>Requests must be submitted to the Office of School Activities <strong>8 days or more before the event date</strong> to comply with the VPAA's 7-day requirement.</li>
                        <li>The Office of School Activities is open <strong>Monday to Friday, 8:00 a.m. to 5:00 p.m. only</strong>.</li>
                        <li>Incomplete requirements will not be accepted.</li>
                    </ul>
                </div>

                <!-- Pre-Event Requirements Notice -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-semibold text-blue-800 mb-4">PRE-EVENT REQUIREMENTS (to be attached upon submission):</h3>
                    <ul class="list-disc list-inside text-sm text-blue-700 space-y-1">
                        <li>Letter of Request (signed by Program Head or Dean)</li>
                        <li>Student Board Resolution (if the event will be held outside the school or involves a proposal for collections)</li>
                        <li>Event Program / Invitation</li>
                        <li>List of Permits Needed (if applicable)</li>
                        <li>Copy of Certificate (if applicable)</li>
                    </ul>
                </div>

                <!-- Post-Event Requirements Notice -->
                <div class="bg-green-50 border border-green-200 rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-semibold text-green-800 mb-4">POST-EVENT REQUIREMENTS (to be submitted within 3-5 days after the event):</h3>
                    <ul class="list-disc list-inside text-sm text-green-700 space-y-1">
                        <li>Post-Evaluation Result</li>
                        <li>Accomplishment / Narrative Report</li>
                    </ul>
                </div>

                <!-- Conflict Warning -->
                <div id="conflict-warning" class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6 hidden">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-yellow-400 mt-0.5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.728-.833-2.498 0L3.316 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                        <div>
                            <h3 class="text-sm font-medium text-yellow-800">Potential Time Conflict</h3>
                            <p class="text-sm text-yellow-700 mt-1">There may be other bookings at similar times. Admin review will be required.</p>
                        </div>
                    </div>
                </div>

                <!-- Terms & Conditions -->
                <div class="border border-gray-200 rounded-lg p-4 mb-6">
                    <label class="flex items-start">
                        <input type="checkbox" id="terms-checkbox" required class="mr-3 mt-1 rounded border-gray-300 focus:ring-2 focus:ring-blue-500">
                        <div class="text-sm">
                            <span class="font-medium text-gray-900">I agree to the terms and conditions *</span>
                            <p class="text-gray-600 mt-1">By submitting this event request, I acknowledge that:</p>
                            <ul class="list-disc list-inside text-gray-600 mt-2 space-y-1">
                                <li>The request is subject to approval by facility management and school administration</li>
                                <li>I am responsible for the proper use of the facility and equipment</li>
                                <li>Any damages or violations may result in charges or booking restrictions</li>
                                <li>All pre-event and post-event requirements must be submitted as specified</li>
                                <li>The event must comply with all school policies and regulations</li>
                                <li>Cancellations must be made at least 24 hours in advance</li>
                            </ul>
                        </div>
                    </label>
                </div>

                <div class="flex justify-between">
                    <button type="button" onclick="previousStep()" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">
                        Previous
                    </button>
                    <button type="submit" class="px-8 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium">
                        Submit Event Request
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Validation Modal -->
    <div id="validation-modal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-2xl max-w-md w-full fade-in">
                <div class="p-6 text-center">
                    <div id="validation-icon" class="w-16 h-16 mx-auto rounded-full flex items-center justify-center mb-4">
                        <!-- Icon will be set dynamically -->
                    </div>
                    <h3 id="validation-title" class="text-xl font-semibold text-gray-900 mb-2"></h3>
                    <p id="validation-message" class="text-gray-600 mb-6"></p>
                    <div id="validation-details" class="hidden mb-6"></div>
                    <div class="space-y-3">
                        <button id="validation-ok-btn" class="block w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                            OK
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="success-modal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-2xl max-w-md w-full fade-in">
                <div class="p-6 text-center">
                    <div class="w-16 h-16 mx-auto bg-green-100 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Event Request Submitted!</h3>
                    <p class="text-gray-600 mb-6">Your event request has been submitted successfully and is now pending approval. You'll receive a notification once it's reviewed.</p>
                    <div class="space-y-3">
                        <a href="<?php echo e(route('users.my-bookings')); ?>" class="block w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                            View My Requests
                        </a>
                        <button onclick="resetForm()" class="block w-full px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">
                            Submit Another Request
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
          const ADMIN_INFO = {
        id: <?php echo e(Auth::id()); ?>,
        name: "<?php echo e(Auth::user()->name); ?>",
        email: "<?php echo e(Auth::user()->email); ?>"
    };
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const originalFetch = window.fetch;
        window.fetch = function(url, options = {}) {
            options.headers = options.headers || {};
            options.headers['X-CSRF-TOKEN'] = csrfToken;
            options.credentials = 'same-origin';
            return originalFetch(url, options);
        };

        let locations = [];
        let facilities = [];
        let currentStep = 1;
        let selectedFacility = null;
        let formData = {};

        // Initialize form
        document.addEventListener('DOMContentLoaded', function() {
            loadLocations().then(() => {
                // **CHANGE 1: Remove the 8-day minimum for admin**
                const today = new Date();
                // Admin can book starting from today (no 8-day minimum)
                document.getElementById('event_date').min = today.toISOString().split('T')[0];
                
                loadFacilities(); 
                setupEventListeners();
            }).catch(error => {
                console.error('Failed to initialize form:', error);
                showValidationModal('error', 'Initialization Error', 'Failed to load location data. Please refresh the page.');
            });
        });

        /**
         * Load locations from API
         */
        async function loadLocations() {
            try {
                const response = await fetch('/api/locations/active');
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                
                // Check if data is an array and not empty
                if (!Array.isArray(data)) {
                    throw new Error('Invalid location data format');
                }
                
                locations = data;
                console.log('Loaded locations:', locations.length);
                
                if (locations.length === 0) {
                    console.warn('No active locations found');
                }
                
                populateLocationFilter();
            } catch (error) {
                console.error('Error loading locations:', error);
                // Show user-friendly error
                showValidationModal('error', 'Loading Error', 
                    'Failed to load locations. Some features may not work correctly. Please refresh the page.');
                throw error;
            }
        }
        function populateLocationFilter() {
            const locationFilter = document.getElementById('location-filter');
            
            // Clear existing options except the first one
            locationFilter.innerHTML = '<option value="">All Locations</option>';
            
            // Sort locations by order field
            const sortedLocations = [...locations].sort((a, b) => a.order - b.order);
            
            sortedLocations.forEach(location => {
                const option = document.createElement('option');
                option.value = location.address; // Use address for filtering
                option.textContent = location.short_name; // Display short name
                option.dataset.fullName = location.name; // Store full name for reference
                locationFilter.appendChild(option);
            });
            
            console.log('Location filter populated with', sortedLocations.length, 'locations');
        }
        function normalizeLocation(location) {
            if (!location) return '';
            
            // Check for exact match first
            const exactMatch = locations.find(loc => loc.address === location);
            if (exactMatch) return exactMatch.address;
            
            // Check for partial matches (by short name, name, or address substring)
            const partialMatch = locations.find(loc => 
                location.toLowerCase().includes(loc.short_name.toLowerCase()) || 
                location.toLowerCase().includes(loc.name.toLowerCase()) ||
                loc.address.toLowerCase().includes(location.toLowerCase())
            );
            
            if (partialMatch) return partialMatch.address;
            
            // Return original if no match found
            console.warn('No matching location found for:', location);
            return location;
        }
        function getLocationShortName(location) {
            const normalized = normalizeLocation(location);
            const found = locations.find(loc => loc.address === normalized);
            return found ? found.short_name : location;
        }

        function getLocationDetails(location) {
            const normalized = normalizeLocation(location);
            return locations.find(loc => loc.address === normalized) || { 
                short_name: location, 
                name: location,
                address: location,
                order: 999
            };
        }
        function setupEventListeners() {
            // Facility search and filters
            document.getElementById('facility-search').addEventListener('input', filterFacilities);
            document.getElementById('capacity-filter').addEventListener('change', filterFacilities);
            document.getElementById('type-filter').addEventListener('change', filterFacilities);
            document.getElementById('location-filter').addEventListener('change', filterFacilities);
            
            // Basic time validation only (no conflict checking)
            document.getElementById('start_time').addEventListener('change', validateTimesOnly);
            document.getElementById('end_time').addEventListener('change', validateTimesOnly);

            // Form submission
            document.getElementById('booking-form').addEventListener('submit', handleSubmit);
            
            // Validation modal close
            document.getElementById('validation-ok-btn').addEventListener('click', closeValidationModal);
        }

         function validateEventDate(eventDate) {
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            const selectedDate = new Date(eventDate);
            selectedDate.setHours(0, 0, 0, 0);
            
            // Admin only needs to ensure date is not in the past
            if (selectedDate < today) {
                return {
                    valid: false,
                    message: 'Event date cannot be in the past.'
                };
            }
            
            return { valid: true };
        }
        function validateTimesOnly() {
            const startTime = document.getElementById('start_time').value;
            const endTime = document.getElementById('end_time').value;

            if (startTime && endTime) {
                if (startTime >= endTime) {
                    showValidationModal('error', 'Invalid Time Selection', 'End time must be after start time.');
                    document.getElementById('end_time').value = '';
                    return false;
                }
                
                // Check duration (prevent extremely long events)
                const start = new Date(`2000-01-01T${startTime}:00`);
                const end = new Date(`2000-01-01T${endTime}:00`);
                const duration = (end - start) / (1000 * 60 * 60); // hours
                
                if (duration > 12) {
                    showValidationModal('error', 'Event Too Long', 'Events cannot be longer than 12 hours.');
                    document.getElementById('end_time').value = '';
                    return false;
                }
            }
            
            return true;
        }
        
       function validateCurrentStep() {
        if (currentStep === 1) {
            // Include user_id for admin form
            const required = ['user_id', 'requested_by', 'position_designation', 'department', 'contact_info'];
            for (let field of required) {
                const element = document.getElementById(field);
                if (!element || !element.value.trim()) {
                    showValidationModal('error', 'Missing Required Field', 
                        `Please fill in the ${field.replace('_', ' ')} field.`);
                    if (element) element.focus();
                    return false;
                }
            }
            return true;
        }

        if (currentStep === 2) {
            const required = ['event_name', 'description', 'expected_attendees', 'event_date', 'start_time', 'end_time'];
            for (let field of required) {
                const element = document.getElementById(field);
                if (!element.value.trim()) {
                    showValidationModal('error', 'Missing Required Field', 
                        `Please fill in the ${field.replace('_', ' ')} field.`);
                    element.focus();
                    return false;
                }
            }

            // Validate event date
            const eventDate = document.getElementById('event_date').value;
            if (eventDate) {
                const dateValidation = validateEventDate(eventDate);
                if (!dateValidation.valid) {
                    showValidationModal('error', 'Invalid Event Date', dateValidation.message);
                    document.getElementById('event_date').focus();
                    return false;
                }
            }

            // Validate times
            if (!validateTimesOnly()) {
                return false;
            }

            return true;
        }

        if (currentStep === 3) {
            if (!selectedFacility) {
                showValidationModal('error', 'No Facility Selected', 'Please select a facility for your event.');
                return false;
            }

            // Classroom validation
            if (selectedFacility.type === 'classroom') {
                const classroomNumber = document.getElementById('classroom_number').value.trim();
                
                if (!classroomNumber) {
                    showValidationModal('error', 'Missing Room Number', 'Please specify a room number for the classroom.');
                    document.getElementById('classroom_number').focus();
                    return false;
                }
            }

            return true;
        }

        return true;
    }
        
        
        function showValidationModal(type, title, message, details = '') {
            const modal = document.getElementById('validation-modal');
            const icon = document.getElementById('validation-icon');
            const titleEl = document.getElementById('validation-title');
            const messageEl = document.getElementById('validation-message');
            const detailsEl = document.getElementById('validation-details');
            
            // Set icon and colors based on type
            if (type === 'error') {
                icon.className = 'w-16 h-16 mx-auto bg-red-100 rounded-full flex items-center justify-center mb-4';
                icon.innerHTML = `
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                `;
            } else if (type === 'conflict') {
                icon.className = 'w-16 h-16 mx-auto bg-yellow-100 rounded-full flex items-center justify-center mb-4';
                icon.innerHTML = `
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.728-.833-2.498 0L3.316 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                `;
            }
            
            titleEl.textContent = title;
            messageEl.textContent = message;
            
            if (details) {
                detailsEl.innerHTML = `
                    <div class="bg-gray-50 rounded-lg p-4 text-left">
                        <p class="font-medium text-gray-900 mb-2">Details:</p>
                        <div class="text-sm text-gray-700 whitespace-pre-line">${details}</div>
                    </div>
                `;
                detailsEl.classList.remove('hidden');
            } else {
                detailsEl.classList.add('hidden');
            }
            
            modal.classList.remove('hidden');
        }

        function closeValidationModal() {
            document.getElementById('validation-modal').classList.add('hidden');
        }

       
    
        async function loadFacilities() {
            try {
                const response = await fetch('/api/facilities');
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                facilities = await response.json();
                console.log('Loaded facilities:', facilities.length);
                renderFacilities();
            } catch (error) {
                console.error('Error loading facilities:', error);
                // Show user-friendly error message
                const container = document.getElementById('facilities-container');
                container.innerHTML = `
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-red-900">Error Loading Facilities</h3>
                        <p class="mt-1 text-sm text-red-500">Unable to load facility data. Please refresh the page.</p>
                    </div>
                `;
            }
        }

        

        function validateTimes() {
            const startTime = document.getElementById('start_time').value;
            const endTime = document.getElementById('end_time').value;

            if (startTime && endTime && startTime >= endTime) {
                alert('End time must be after start time');
                document.getElementById('end_time').value = '';
            }
        }

       function nextStep() {
            const isValid = validateCurrentStep();
            if (!isValid) {
                return;
            }
            
            saveStepData();
            
            // Hide current step
            document.getElementById(`step-${currentStep}`).classList.add('hidden');
            document.getElementById(`step-${currentStep}-indicator`).classList.remove('active');
            document.getElementById(`step-${currentStep}-indicator`).classList.add('completed');

            // Show next step
            currentStep++;
            document.getElementById(`step-${currentStep}`).classList.remove('hidden');
            document.getElementById(`step-${currentStep}`).classList.add('fade-in');
            document.getElementById(`step-${currentStep}-indicator`).classList.add('active');
            document.getElementById('current-step').textContent = currentStep;

            // Update progress lines
            if (currentStep > 1) {
                document.getElementById('line-1').classList.remove('bg-gray-200');
                document.getElementById('line-1').classList.add('bg-blue-600');
            }
            if (currentStep > 2) {
                document.getElementById('line-2').classList.remove('bg-gray-200');
                document.getElementById('line-2').classList.add('bg-blue-600');
            }
            if (currentStep > 3) {
                document.getElementById('line-3').classList.remove('bg-gray-200');
                document.getElementById('line-3').classList.add('bg-blue-600');
            }

            if (currentStep === 4) {
                generateBookingSummary();
            }

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

    
        function previousStep() {
            // Hide current step
            document.getElementById(`step-${currentStep}`).classList.add('hidden');
            document.getElementById(`step-${currentStep}-indicator`).classList.remove('active');

            // Show previous step
            currentStep--;
            document.getElementById(`step-${currentStep}`).classList.remove('hidden');
            document.getElementById(`step-${currentStep}`).classList.add('fade-in');
            document.getElementById(`step-${currentStep}-indicator`).classList.remove('completed');
            document.getElementById(`step-${currentStep}-indicator`).classList.add('active');
            document.getElementById('current-step').textContent = currentStep;

            // Update progress lines
            if (currentStep === 1) {
                document.getElementById('line-1').classList.add('bg-gray-200');
                document.getElementById('line-1').classList.remove('bg-blue-600');
            }
            if (currentStep === 2) {
                document.getElementById('line-2').classList.add('bg-gray-200');
                document.getElementById('line-2').classList.remove('bg-blue-600');
            }
            if (currentStep === 3) {
                document.getElementById('line-3').classList.add('bg-gray-200');
                document.getElementById('line-3').classList.remove('bg-blue-600');
            }

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

       
         function saveStepData() {
            if (currentStep === 1) {
                formData.requestDetails = {
                    user_id: document.getElementById('user_id').value, // Added for admin
                    requested_by: document.getElementById('requested_by').value,
                    position_designation: document.getElementById('position_designation').value,
                    department: document.getElementById('department').value,
                    contact_info: document.getElementById('contact_info').value,
                    submission_date: document.getElementById('submission_date').value
                };
            }

            if (currentStep === 2) {
                formData.eventInfo = {
                    event_name: document.getElementById('event_name').value,
                    description: document.getElementById('description').value,
                    expected_attendees: document.getElementById('expected_attendees').value,
                    modality: document.getElementById('modality').value,
                    event_date: document.getElementById('event_date').value,
                    start_time: document.getElementById('start_time').value,
                    end_time: document.getElementById('end_time').value,
                    overall_in_charge: document.getElementById('overall_in_charge').value,
                    committees: {
                        invitation: document.getElementById('invitation_committee').value,
                        program: document.getElementById('program_committee').value,
                        sound_system: document.getElementById('sound_system_committee').value,
                        stage_decoration: document.getElementById('stage_decoration_committee').value,
                        demolition_cleanup: document.getElementById('demolition_cleanup_committee').value,
                        food_refreshments: document.getElementById('food_refreshments_committee').value,
                        safety_security: document.getElementById('safety_security_committee').value,
                        documentation: document.getElementById('documentation_committee').value,
                        registration: document.getElementById('registration_committee').value,
                        evaluation: document.getElementById('evaluation_committee').value
                    }
                };
            }

            if (currentStep === 3) {
                formData.facilityInfo = {
                    facility: selectedFacility,
                    equipment: Array.from(document.querySelectorAll('input[name="equipment[]"]:checked')).map(cb => cb.value),
                    additional_notes: document.getElementById('additional_notes').value
                };

                // Update venue field
                document.getElementById('venue').value = selectedFacility.name;
            }
        }

        function renderFacilities() {
            const container = document.getElementById('facilities-container');
            
            if (facilities.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-12">
                        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Loading Facilities...</h3>
                        <p class="mt-1 text-sm text-gray-500">Please wait while we fetch facility data.</p>
                    </div>
                `;
                return;
            }

            container.innerHTML = '';
            const filteredFacilities = getFilteredFacilities();

            if (filteredFacilities.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No facilities found</h3>
                        <p class="mt-1 text-sm text-gray-500">Try adjusting your search criteria.</p>
                    </div>
                `;
                return;
            }

            // Group facilities by location
            const facilitiesByLocation = {};
            
            filteredFacilities.forEach(facility => {
                const locationDetails = getLocationDetails(facility.location);
                const locationKey = locationDetails.address;
                
                if (!facilitiesByLocation[locationKey]) {
                    facilitiesByLocation[locationKey] = {
                        details: locationDetails,
                        facilities: []
                    };
                }
                facilitiesByLocation[locationKey].facilities.push(facility);
            });

            // Sort locations by order field
            const sortedLocations = Object.entries(facilitiesByLocation)
                .sort((a, b) => {
                    const orderA = a[1].details.order || 999;
                    const orderB = b[1].details.order || 999;
                    return orderA - orderB;
                });

            // Render each location section
            sortedLocations.forEach(([locationKey, locationGroup], index) => {
                const locationDetails = locationGroup.details;
                const locationFacilities = locationGroup.facilities;
                
                const locationSection = document.createElement('div');
                locationSection.className = 'location-section';
                
                const sectionId = `location-${index}`;
                
                locationSection.innerHTML = `
                    <div class="location-header" onclick="toggleLocationSection('${sectionId}')">
                        <div class="flex items-center flex-1">
                            <svg class="w-5 h-5 mr-2 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">${escapeHtml(locationDetails.short_name)}</h3>
                                ${locationDetails.name !== locationDetails.short_name ? `<p class="text-xs text-gray-500 mt-0.5">${escapeHtml(locationDetails.name)}</p>` : ''}
                                <p class="text-sm text-gray-600 mt-1">${locationFacilities.length} ${locationFacilities.length === 1 ? 'facility' : 'facilities'} available</p>
                            </div>
                        </div>
                        <svg class="w-5 h-5 text-gray-500 chevron-icon flex-shrink-0" id="chevron-${sectionId}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                    <div class="location-content" id="content-${sectionId}">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4" id="facilities-${sectionId}">
                            <!-- Facilities will be added here -->
                        </div>
                    </div>
                `;
                
                container.appendChild(locationSection);
                
                // Add facilities to this location section
                const facilitiesContainer = document.getElementById(`facilities-${sectionId}`);
                locationFacilities.forEach(facility => {
                    const facilityCard = document.createElement('div');
                    facilityCard.className = 'facility-card bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition-all duration-200 cursor-pointer';
                    facilityCard.onclick = (e) => selectFacility(facility, e);
                    
                    facilityCard.innerHTML = `
                        <div class="relative">
                            <img src="${facility.image}" 
                                alt="${escapeHtml(facility.name)}" 
                                class="w-full h-32 object-cover"
                                loading="lazy"
                                onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjEyOCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZTVlN2ViIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCwgc2Fucy1zZXJpZiIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzZiNzI4MCIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPk5vIEltYWdlPC90ZXh0Pjwvc3ZnPg==';">
                            <div class="absolute top-2 right-2">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    ${facility.capacity} capacity
                                </span>
                            </div>
                        </div>
                        <div class="p-3">
                            <h4 class="text-base font-semibold text-gray-900 mb-1">${escapeHtml(facility.name)}</h4>
                            <p class="text-xs text-gray-600 mb-2 line-clamp-2">${escapeHtml(facility.description || 'No description available')}</p>
                            
                            ${facility.features && Array.isArray(facility.features) && facility.features.length > 0 ? `
                                <div class="flex flex-wrap gap-1 mb-3">
                                    ${facility.features.slice(0, 2).map(feature => 
                                        `<span class="inline-flex items-center px-2 py-0.5 rounded text-xs bg-gray-100 text-gray-700">${escapeHtml(feature)}</span>`
                                    ).join('')}
                                    ${facility.features.length > 2 ? `<span class="text-xs text-gray-500">+${facility.features.length - 2} more</span>` : ''}
                                </div>
                            ` : ''}
                            
                            <button type="button" class="w-full py-2 px-3 border-2 border-blue-600 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition-colors duration-200 font-medium text-sm">
                                Select This Facility
                            </button>
                        </div>
                    `;

                    facilitiesContainer.appendChild(facilityCard);
                });
            });
        }
        function toggleLocationSection(sectionId) {
            const content = document.getElementById(`content-${sectionId}`);
            const header = content.previousElementSibling;
            const chevron = document.getElementById(`chevron-${sectionId}`);
            
            if (content.classList.contains('expanded')) {
                // Collapse
                content.classList.remove('expanded');
                header.classList.remove('expanded');
                chevron.classList.remove('rotated');
            } else {
                // Expand
                content.classList.add('expanded');
                header.classList.add('expanded');
                chevron.classList.add('rotated');
            }
        }

        function getFilteredFacilities() {
            const search = document.getElementById('facility-search').value.toLowerCase();
            const capacity = document.getElementById('capacity-filter').value;
            const type = document.getElementById('type-filter').value;
            const locationFilter = document.getElementById('location-filter').value;
            const attendees = parseInt(document.getElementById('expected_attendees').value) || 0;

            return facilities.filter(facility => {
                const matchesSearch = facility.name.toLowerCase().includes(search) || 
                                    facility.description.toLowerCase().includes(search) ||
                                    getLocationShortName(facility.location).toLowerCase().includes(search);
                
                const matchesCapacity = !capacity || facility.capacity >= parseInt(capacity);
                const matchesType = !type || facility.type === type;
                
                // Match by normalized address
                const normalizedFacilityLocation = normalizeLocation(facility.location);
                const matchesLocation = !locationFilter || normalizedFacilityLocation === locationFilter;
                
                const hasEnoughCapacity = attendees === 0 || facility.capacity >= attendees;

                return matchesSearch && matchesCapacity && matchesType && matchesLocation && hasEnoughCapacity;
            });
        }

        function filterFacilities() {
            renderFacilities();
        }

       function selectFacility(facility, event) {
            // Prevent event bubbling
            if (event) {
                event.preventDefault();
                event.stopPropagation();
            }

            // Remove previous selection
            document.querySelectorAll('.facility-card').forEach(card => {
                card.classList.remove('ring-2', 'ring-blue-500', 'bg-blue-50');
            });

            // Add selection to clicked facility
            if (event && event.currentTarget) {
                event.currentTarget.classList.add('ring-2', 'ring-blue-500', 'bg-blue-50');
            }

            selectedFacility = facility;

            // Show/hide classroom number section based on facility type
            const classroomSection = document.getElementById('classroom-number-section');
            if (facility.type === 'classroom') {
                classroomSection.classList.remove('hidden');
                document.getElementById('classroom_number').value = '';
            } else {
                classroomSection.classList.add('hidden');
                document.getElementById('classroom_number').value = '';
            }

            // Update equipment section
            updateEquipmentSection(facility);

            // Enable the next button
            document.getElementById('facility-next-btn').disabled = false;

            console.log('Selected facility:', facility.name);
        }
        function updateEquipmentSection(facility) {
            const equipmentSection = document.getElementById('equipment-section');
            
            if (!equipmentSection) {
                console.error('Equipment section not found');
                return;
            }

            const equipmentGrid = equipmentSection.querySelector('#equipment-grid');
            if (!equipmentGrid) {
                console.error('Equipment grid not found');
                return;
            }

            // Clear existing equipment checkboxes
            equipmentGrid.innerHTML = '';

            // Get equipment list
            const equipmentList = facility.equipment_available || facility.equipment || [];

            // Add facility-specific equipment
            if (Array.isArray(equipmentList) && equipmentList.length > 0) {
                equipmentList.forEach(equipment => {
                    const equipmentItem = document.createElement('label');
                    equipmentItem.className = 'flex items-center p-2 rounded hover:bg-gray-50 cursor-pointer';
                    equipmentItem.innerHTML = `
                        <input type="checkbox" name="equipment[]" value="${escapeHtml(equipment)}" 
                            class="mr-2 rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-blue-500">
                        <span class="text-sm text-gray-700">${escapeHtml(equipment)}</span>
                    `;
                    equipmentGrid.appendChild(equipmentItem);
                });

                // Update the header
                const equipmentHeader = equipmentSection.querySelector('h3');
                if (equipmentHeader) {
                    equipmentHeader.textContent = `Equipment Available at ${facility.name}`;
                }

                // Update the description
                const equipmentDescription = equipmentSection.querySelector('p');
                if (equipmentDescription) {
                    equipmentDescription.textContent = `Select the equipment you need for your event at ${facility.name}.`;
                }
            } else {
                // If no equipment available, show a message
                equipmentGrid.innerHTML = `
                    <div class="col-span-full text-center py-8 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                        <p class="text-gray-600 text-sm font-medium">No equipment available</p>
                        <p class="text-gray-500 text-xs mt-1">This facility does not have additional equipment.</p>
                    </div>
                `;

                // Update the header
                const equipmentHeader = equipmentSection.querySelector('h3');
                if (equipmentHeader) {
                    equipmentHeader.textContent = `Equipment at ${facility.name}`;
                }

                // Update the description
                const equipmentDescription = equipmentSection.querySelector('p');
                if (equipmentDescription) {
                    equipmentDescription.textContent = `No additional equipment is available for ${facility.name}.`;
                }
            }

            // SHOW the equipment section now that a facility is selected
            equipmentSection.classList.remove('hidden');
            equipmentSection.style.display = 'block';

            // Add or update the facility location note with SHORT NAME
            let locationNote = equipmentSection.querySelector('.location-note');
            if (!locationNote) {
                locationNote = document.createElement('div');
                locationNote.className = 'location-note mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg';
                equipmentSection.appendChild(locationNote);
            }
            
            // Use getLocationShortName for display
            const locationShortName = getLocationShortName(facility.location);
            
            locationNote.innerHTML = `
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-blue-900">Facility Location</p>
                        <p class="text-sm text-blue-700 mt-1">${escapeHtml(locationShortName)}</p>
                        <p class="text-sm text-blue-600 mt-1">Capacity: <span class="font-semibold">${facility.capacity}</span> people</p>
                    </div>
                </div>
            `;

            console.log('Equipment section updated for facility:', facility.name, 'Equipment count:', equipmentList.length);
        }

        // Helper function to escape HTML (add this if not already present)
        function escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return String(text).replace(/[&<>"']/g, m => map[m]);
        }


       function generateBookingSummary() {
            let classroomInfo = '';
            if (selectedFacility.type === 'classroom') {
                const classroomNumber = document.getElementById('classroom_number').value.trim();
                
                classroomInfo = `
                    <div class="flex justify-between">
                        <span class="text-gray-600">Room Number:</span>
                        <span class="font-medium">${classroomNumber}</span>
                    </div>
                `;
            }

            // Generate committee assignments summary
            let committeeAssignments = '';
            const committees = formData.eventInfo.committees;
            const filledCommittees = Object.entries(committees).filter(([key, value]) => value.trim() !== '');
            
            if (filledCommittees.length > 0) {
                committeeAssignments = `
                    <div class="md:col-span-2 mt-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Committee Assignments</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            ${filledCommittees.map(([key, value]) => `
                                <div class="flex justify-between">
                                    <span class="text-gray-600">${key.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())}:</span>
                                    <span class="font-medium">${value}</span>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                `;
            }

            const summaryHtml = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Info: Booking created for current admin -->
                    <div class="md:col-span-2 bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <h3 class="text-sm font-semibold text-blue-900 mb-2">Booking Created For:</h3>
                        <p class="text-lg font-bold text-blue-800">${ADMIN_INFO.name} (${ADMIN_INFO.email})</p>
                    </div>


                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Event Details</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Event Name:</span>
                                <span class="font-medium">${formData.eventInfo.event_name}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Date:</span>
                                <span class="font-medium">${formData.eventInfo.event_date}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Time:</span>
                                <span class="font-medium">${formData.eventInfo.start_time} - ${formData.eventInfo.end_time}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Facility:</span>
                                <span class="font-medium">${selectedFacility.name}</span>
                            </div>
                            ${classroomInfo}
                            <div class="flex justify-between">
                                <span class="text-gray-600">Expected Attendees:</span>
                                <span class="font-medium">${formData.eventInfo.expected_attendees}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Modality:</span>
                                <span class="font-medium">${formData.eventInfo.modality}</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Request Details</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Requested By:</span>
                                <span class="font-medium">${formData.requestDetails.requested_by}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Position:</span>
                                <span class="font-medium">${formData.requestDetails.position_designation}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Department:</span>
                                <span class="font-medium">${formData.requestDetails.department}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Contact:</span>
                                <span class="font-medium">${formData.requestDetails.contact_info}</span>
                            </div>
                        </div>
                    </div>

                    ${formData.eventInfo.overall_in_charge ? `
                    <div class="md:col-span-2">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Event Management</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Overall In-Charge:</span>
                                <span class="font-medium">${formData.eventInfo.overall_in_charge}</span>
                            </div>
                        </div>
                    </div>
                    ` : ''}

                    <div class="md:col-span-2">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Event Purpose</h3>
                        <p class="text-gray-600 bg-white p-3 rounded border">${formData.eventInfo.description}</p>
                    </div>

                    ${formData.facilityInfo.equipment.length > 0 ? `
                    <div class="md:col-span-2">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Equipment Requested</h3>
                        <div class="flex flex-wrap gap-2">
                            ${formData.facilityInfo.equipment.map(item => 
                                `<span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800">${item}</span>`
                            ).join('')}
                        </div>
                    </div>
                    ` : ''}

                    ${committeeAssignments}

                    ${formData.facilityInfo.additional_notes ? `
                    <div class="md:col-span-2">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Additional Notes</h3>
                        <p class="text-gray-600 bg-white p-3 rounded border">${formData.facilityInfo.additional_notes}</p>
                    </div>
                    ` : ''}
                </div>
            `;

            document.getElementById('booking-summary').innerHTML = summaryHtml;
        }

        function generateFilesReview() {
            const fileInputs = [
                { id: 'letter_of_request', label: 'Letter of Request', required: true },
                { id: 'student_board_resolution', label: 'Student Board Resolution', required: false },
                { id: 'event_program', label: 'Event Program/Invitation', required: false },
                { id: 'permits_list', label: 'List of Permits', required: false },
                { id: 'certificate_copy', label: 'Copy of Certificate', required: false }
            ];

            const uploadedFiles = [];
            fileInputs.forEach(input => {
                const fileInput = document.getElementById(input.id);
                if (fileInput.files.length > 0) {
                    const file = fileInput.files[0];
                    const fileSize = (file.size / 1024 / 1024).toFixed(2);
                    uploadedFiles.push({
                        label: input.label,
                        name: file.name,
                        size: fileSize,
                        required: input.required
                    });
                }
            });

            const reviewDiv = document.getElementById('uploaded-files-review');
            const reviewList = document.getElementById('files-review-list');

            if (uploadedFiles.length > 0) {
                reviewDiv.classList.remove('hidden');
                reviewList.innerHTML = uploadedFiles.map(file => 
                    `<div class="flex items-center justify-between p-3 bg-white rounded-lg border">
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <div>
                                <p class="text-sm font-medium text-gray-900">${file.label}</p>
                                <p class="text-xs text-gray-500">${file.name} (${file.size} MB)</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            ${file.required ? '<span class="text-xs font-medium text-red-600">Required</span>' : '<span class="text-xs text-gray-500">Optional</span>'}
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                    </div>`
                ).join('');
            } else {
                reviewDiv.classList.add('hidden');
            }
        }

        async function handleSubmit(e) {
        e.preventDefault();

        // Terms validation
        if (!document.getElementById('terms-checkbox').checked) {
            showValidationModal('error', 'Terms Required', 'Please accept the terms and conditions to continue.');
            return;
        }

        // Show loading state
        const submitBtn = document.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Creating Booking...';
        submitBtn.disabled = true;

        const form = document.getElementById('booking-form');
        const formDataToSubmit = new FormData(form);
        
        // Add user_id (required for admin)
        const userId = document.getElementById('user_id').value;
        if (userId) {
            formDataToSubmit.set('user_id', userId);
        }
        
        // Add classroom number logic
        if (selectedFacility && selectedFacility.type === 'classroom') {
            const classroomNumber = document.getElementById('classroom_number').value.trim();
            formDataToSubmit.set('classroom_number', classroomNumber);
        }
        
        // Add facility_id
        if (selectedFacility) {
            formDataToSubmit.set('facility_id', selectedFacility.id);
        }
        
        // Add committee assignments as JSON
        const committees = {
            invitation: document.getElementById('invitation_committee').value,
            program: document.getElementById('program_committee').value,
            sound_system: document.getElementById('sound_system_committee').value,
            stage_decoration: document.getElementById('stage_decoration_committee').value,
            demolition_cleanup: document.getElementById('demolition_cleanup_committee').value,
            food_refreshments: document.getElementById('food_refreshments_committee').value,
            safety_security: document.getElementById('safety_security_committee').value,
            documentation: document.getElementById('documentation_committee').value,
            registration: document.getElementById('registration_committee').value,
            evaluation: document.getElementById('evaluation_committee').value
        };
        formDataToSubmit.set('committees', JSON.stringify(committees));
        
        // Ensure equipment array is properly formatted
        const equipmentCheckboxes = document.querySelectorAll('input[name="equipment[]"]:checked');
        formDataToSubmit.delete('equipment[]');
        equipmentCheckboxes.forEach(checkbox => {
            formDataToSubmit.append('equipment[]', checkbox.value);
        });

        // **ADDED: Include admin-specific fields**
        const autoApprove = document.getElementById('auto_approve');
        if (autoApprove && autoApprove.checked) {
            formDataToSubmit.set('auto_approve', '1');
        }
        
        const adminNotes = document.getElementById('admin_notes');
        if (adminNotes && adminNotes.value) {
            formDataToSubmit.set('admin_notes', adminNotes.value);
        }

        try {
            // **CHANGED: Submit to admin route instead of user route**
            const response = await fetch('/admin/bookings/store', {
                method: 'POST',
                body: formDataToSubmit,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            });

            submitBtn.textContent = originalText;
            submitBtn.disabled = false;

            const responseText = await response.text();
            
            if (!response.ok) {
                try {
                    const errorData = JSON.parse(responseText);
                    
                    if (response.status === 422 && errorData.errors) {
                        let errorMessage = 'Please fix the following errors:\n';
                        
                        if (errorData.errors.conflict) {
                            showValidationModal('conflict', 'Schedule Conflict', errorData.errors.conflict);
                            return;
                        }
                        
                        Object.keys(errorData.errors).forEach(field => {
                            errorMessage += `\n• ${field}: ${errorData.errors[field][0]}`;
                        });
                        throw new Error(errorMessage);
                    }
                    
                    if (errorData.message && errorData.message.includes('conflicts with')) {
                        showValidationModal('conflict', 'Schedule Conflict', errorData.message);
                        return;
                    }
                    
                    throw new Error(errorData.message || `HTTP error! status: ${response.status}`);
                } catch (parseError) {
                    if (parseError.message.includes('conflicts with')) {
                        return;
                    }
                    throw new Error(`Server error: ${response.status}. ${responseText}`);
                }
            }

            const contentType = response.headers.get('content-type');
            let data;
            
            if (contentType && contentType.includes('application/json')) {
                try {
                    data = JSON.parse(responseText);
                } catch (parseError) {
                    data = { 
                        success: true, 
                        message: 'Booking created successfully!'
                    };
                }
            } else {
                if (response.status === 200 || response.status === 201 || response.status === 302) {
                    data = { 
                        success: true, 
                        message: 'Booking created successfully!' 
                    };
                } else {
                    throw new Error(`Unexpected response type. Status: ${response.status}`);
                }
            }
            
            if (data && (data.success || data.success !== false)) {
                // **CHANGED: Redirect to admin bookings page with the new booking**
                if (data.booking_id) {
                    window.location.href = `/admin/bookings?view=${data.booking_id}`;
                } else if (data.redirect_url) {
                    window.location.href = data.redirect_url;
                } else {
                    window.location.href = '/admin/bookings';
                }
            }
        } catch (error) {
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
            
            let errorMessage = 'There was an error creating the booking.';
            
            if (error.name === 'TypeError' && error.message.includes('fetch')) {
                errorMessage = 'Network connection error. Please check your internet connection and try again.';
            } else if (error.message.includes('fix the following errors')) {
                errorMessage = error.message;
            } else if (error.message) {
                errorMessage = error.message;
            }
            
            showValidationModal('error', 'Submission Error', errorMessage);
        }
    }

        function resetForm() {
        // Reset form
        document.getElementById('booking-form').reset();
        selectedFacility = null;
        formData = {};

        // Hide classroom section
        document.getElementById('classroom-number-section').classList.add('hidden');
        
        // HIDE equipment section
        const equipmentSection = document.getElementById('equipment-section');
        if (equipmentSection) {
            equipmentSection.classList.add('hidden');
            equipmentSection.style.display = 'none';
        }
        
        // Reset all steps
        document.getElementById('step-2').classList.add('hidden');
        document.getElementById('step-3').classList.add('hidden');
        document.getElementById('step-4').classList.add('hidden');
        document.getElementById('step-1').classList.remove('hidden');

        // Reset indicators
        document.getElementById('step-1-indicator').className = 'step-indicator active w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold';
        document.getElementById('step-2-indicator').className = 'step-indicator w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold bg-gray-200 text-gray-600';
        document.getElementById('step-3-indicator').className = 'step-indicator w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold bg-gray-200 text-gray-600';
        document.getElementById('step-4-indicator').className = 'step-indicator w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold bg-gray-200 text-gray-600';

        // Reset progress lines
        document.getElementById('line-1').className = 'w-16 h-1 bg-gray-200 mx-2';
        document.getElementById('line-2').className = 'w-16 h-1 bg-gray-200 mx-2';
        document.getElementById('line-3').className = 'w-16 h-1 bg-gray-200 mx-2';

        currentStep = 1;
        document.getElementById('current-step').textContent = '1';

        // Set minimum date (no 8-day restriction for admin)
        const today = new Date();
        document.getElementById('event_date').min = today.toISOString().split('T')[0];
        
        // Reset submission date to today
        document.getElementById('submission_date').value = new Date().toISOString().split('T')[0];

        // Reset venue field
        document.getElementById('venue').value = '';

        // Re-render facilities
        renderFacilities();

        // Scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
</script>
</body>
</html>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal91fdd17964e43374ae18c674f95cdaa3)): ?>
<?php $attributes = $__attributesOriginal91fdd17964e43374ae18c674f95cdaa3; ?>
<?php unset($__attributesOriginal91fdd17964e43374ae18c674f95cdaa3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal91fdd17964e43374ae18c674f95cdaa3)): ?>
<?php $component = $__componentOriginal91fdd17964e43374ae18c674f95cdaa3; ?>
<?php unset($__componentOriginal91fdd17964e43374ae18c674f95cdaa3); ?>
<?php endif; ?><?php /**PATH C:\Users\Innotech\Desktop\Event\resources\views/admin/create-booking.blade.php ENDPATH**/ ?>