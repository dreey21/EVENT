@extends('layouts.users')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event Request - User Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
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

        .upload-zone {
            border: 2px dashed #d1d5db;
            transition: all 0.3s ease;
        }

        .upload-zone.dragover {
            border-color: #3b82f6;
            background-color: #eff6ff;
        }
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
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between py-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Edit Event Request</h1>
                    <p class="text-gray-600 mt-2">Update your facility booking request</p>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('users.my-bookings') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Back to My Bookings
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Current Information Notice -->
        <div class="mb-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
            <div class="flex items-start">
                <svg class="w-6 h-6 text-blue-600 mt-0.5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-blue-900 mb-2">Editing Event Request</h3>
                    <div class="text-blue-800 space-y-1">
                        <p><strong>Event:</strong> {{ $booking->event_name }}</p>
                        <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($booking->event_date)->format('M d, Y') }}</p>
                        <p><strong>Facility:</strong> {{ $booking->facility->name ?? 'N/A' }}</p>
                        <p><strong>Status:</strong> <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">{{ ucfirst($booking->status) }}</span></p>
                    </div>
                    <p class="text-sm text-blue-700 mt-3">You can edit this request because it's still pending approval. Once approved, no changes can be made.</p>
                </div>
            </div>
        </div>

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
                <span class="text-xs text-gray-500">Edit Request Details</span>
                <span class="text-xs text-gray-500">Event Information</span>
                <span class="text-xs text-gray-500">Select Facility</span>
                <span class="text-xs text-gray-500">Review & Submit</span>
            </div>
        </div>

        <!-- Form Container -->
        <form id="booking-form" class="bg-white rounded-xl shadow-sm border border-gray-100 no-loader" action="{{ route('users.bookings.update', $booking) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <!-- Step 1: Request Details -->
            <div id="step-1" class="step-content p-8 fade-in">
                <div class="section-header">REQUEST DETAILS</div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Event Requested By -->
                    <div>
                        <label for="requested_by" class="block text-sm font-medium text-gray-700 mb-2">Event Requested By *</label>
                        <input type="text" id="requested_by" name="requested_by" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Your full name" value="{{ old('requested_by', $booking->requested_by) }}">
                    </div>

                    <!-- Position/Designation -->
                    <div>
                        <label for="position_designation" class="block text-sm font-medium text-gray-700 mb-2">Position / Designation *</label>
                        <input type="text" id="position_designation" name="position_designation" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Your position or designation" value="{{ old('position_designation', $booking->position_designation) }}">
                    </div>

                    <!-- Organization/Department -->
                    <div>
                        <label for="department" class="block text-sm font-medium text-gray-700 mb-2">Organization / Department *</label>
                        <input type="text" id="department" name="department" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Your department or organization" value="{{ old('department', $booking->department) }}">
                    </div>

                    <!-- Contact Number/Email -->
                    <div>
                        <label for="contact_info" class="block text-sm font-medium text-gray-700 mb-2">Contact Number / Email *</label>
                        <input type="text" id="contact_info" name="contact_info" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Phone number or email" value="{{ old('contact_info', $booking->contact_info) }}">
                    </div>

                    <!-- Date of Submission (Auto-filled) -->
                    <div class="md:col-span-2">
                        <label for="submission_date" class="block text-sm font-medium text-gray-700 mb-2">Date of Submission</label>
                        <input type="date" id="submission_date" name="submission_date" readonly
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50"
                               value="{{ $booking->created_at->format('Y-m-d') }}">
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
                            placeholder="Enter the name of your event" value="{{ old('event_name', $booking->event_name) }}">
                    </div>

                    <!-- Purpose -->
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Purpose / Description *</label>
                        <textarea id="description" name="description" rows="4" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="Provide details about your event purpose and description...">{{ old('description', $booking->description) }}</textarea>
                    </div>

                    <!-- Participants -->
                    <div>
                        <label for="expected_attendees" class="block text-sm font-medium text-gray-700 mb-2">Participants / Expected Attendees *</label>
                        <input type="number" id="expected_attendees" name="expected_attendees" required min="1"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Number of participants" value="{{ old('expected_attendees', $booking->expected_attendees) }}">
                    </div>

                    <!-- Modality -->
                    <div>
                        <label for="modality" class="block text-sm font-medium text-gray-700 mb-2">Modality</label>
                        <select id="modality" name="modality" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="Face-to-Face" {{ old('modality', $booking->modality) === 'Face-to-Face' ? 'selected' : '' }}>Face-to-Face</option>
                            <option value="Online" {{ old('modality', $booking->modality) === 'Online' ? 'selected' : '' }}>Online</option>
                            <option value="Hybrid" {{ old('modality', $booking->modality) === 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                        </select>
                    </div>

                    <!-- Event Date -->
                    <div>
                        <label for="event_date" class="block text-sm font-medium text-gray-700 mb-2">Event Date *</label>
                        <input type="date" id="event_date" name="event_date" required 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            min="" value="{{ old('event_date', $booking->event_date) }}">
                    </div>

                    <!-- Event Time -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Event Time *</label>
                        <div class="grid grid-cols-2 gap-3">
                            <select id="start_time" name="start_time" required 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Start Time</option>
                                <option value="07:00" {{ old('start_time', $booking->start_time) === '07:00' ? 'selected' : '' }}>7:00 AM</option>
                                <option value="07:30" {{ old('start_time', $booking->start_time) === '07:30' ? 'selected' : '' }}>7:30 AM</option>
                                <option value="08:00" {{ old('start_time', $booking->start_time) === '08:00' ? 'selected' : '' }}>8:00 AM</option>
                                <option value="08:30" {{ old('start_time', $booking->start_time) === '08:30' ? 'selected' : '' }}>8:30 AM</option>
                                <option value="09:00" {{ old('start_time', $booking->start_time) === '09:00' ? 'selected' : '' }}>9:00 AM</option>
                                <option value="09:30" {{ old('start_time', $booking->start_time) === '09:30' ? 'selected' : '' }}>9:30 AM</option>
                                <option value="10:00" {{ old('start_time', $booking->start_time) === '10:00' ? 'selected' : '' }}>10:00 AM</option>
                                <option value="10:30" {{ old('start_time', $booking->start_time) === '10:30' ? 'selected' : '' }}>10:30 AM</option>
                                <option value="11:00" {{ old('start_time', $booking->start_time) === '11:00' ? 'selected' : '' }}>11:00 AM</option>
                                <option value="11:30" {{ old('start_time', $booking->start_time) === '11:30' ? 'selected' : '' }}>11:30 AM</option>
                                <option value="12:00" {{ old('start_time', $booking->start_time) === '12:00' ? 'selected' : '' }}>12:00 PM</option>
                                <option value="12:30" {{ old('start_time', $booking->start_time) === '12:30' ? 'selected' : '' }}>12:30 PM</option>
                                <option value="13:00" {{ old('start_time', $booking->start_time) === '13:00' ? 'selected' : '' }}>1:00 PM</option>
                                <option value="13:30" {{ old('start_time', $booking->start_time) === '13:30' ? 'selected' : '' }}>1:30 PM</option>
                                <option value="14:00" {{ old('start_time', $booking->start_time) === '14:00' ? 'selected' : '' }}>2:00 PM</option>
                                <option value="14:30" {{ old('start_time', $booking->start_time) === '14:30' ? 'selected' : '' }}>2:30 PM</option>
                                <option value="15:00" {{ old('start_time', $booking->start_time) === '15:00' ? 'selected' : '' }}>3:00 PM</option>
                                <option value="15:30" {{ old('start_time', $booking->start_time) === '15:30' ? 'selected' : '' }}>3:30 PM</option>
                                <option value="16:00" {{ old('start_time', $booking->start_time) === '16:00' ? 'selected' : '' }}>4:00 PM</option>
                                <option value="16:30" {{ old('start_time', $booking->start_time) === '16:30' ? 'selected' : '' }}>4:30 PM</option>
                                <option value="17:00" {{ old('start_time', $booking->start_time) === '17:00' ? 'selected' : '' }}>5:00 PM</option>
                                <option value="17:30" {{ old('start_time', $booking->start_time) === '17:30' ? 'selected' : '' }}>5:30 PM</option>
                                <option value="18:00" {{ old('start_time', $booking->start_time) === '18:00' ? 'selected' : '' }}>6:00 PM</option>
                                <option value="18:30" {{ old('start_time', $booking->start_time) === '18:30' ? 'selected' : '' }}>6:30 PM</option>
                                <option value="19:00" {{ old('start_time', $booking->start_time) === '19:00' ? 'selected' : '' }}>7:00 PM</option>
                                <option value="19:30" {{ old('start_time', $booking->start_time) === '19:30' ? 'selected' : '' }}>7:30 PM</option>
                                <option value="20:00" {{ old('start_time', $booking->start_time) === '20:00' ? 'selected' : '' }}>8:00 PM</option>
                                <option value="20:30" {{ old('start_time', $booking->start_time) === '20:30' ? 'selected' : '' }}>8:30 PM</option>
                                <option value="21:00" {{ old('start_time', $booking->start_time) === '21:00' ? 'selected' : '' }}>9:00 PM</option>
                                <option value="21:30" {{ old('start_time', $booking->start_time) === '21:30' ? 'selected' : '' }}>9:30 PM</option>
                                <option value="22:00" {{ old('start_time', $booking->start_time) === '22:00' ? 'selected' : '' }}>10:00 PM</option>
                            </select>
                            
                            <select id="end_time" name="end_time" required 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">End Time</option>
                                <option value="07:30" {{ old('end_time', $booking->end_time) === '07:30' ? 'selected' : '' }}>7:30 AM</option>
                                <option value="08:00" {{ old('end_time', $booking->end_time) === '08:00' ? 'selected' : '' }}>8:00 AM</option>
                                <option value="08:30" {{ old('end_time', $booking->end_time) === '08:30' ? 'selected' : '' }}>8:30 AM</option>
                                <option value="09:00" {{ old('end_time', $booking->end_time) === '09:00' ? 'selected' : '' }}>9:00 AM</option>
                                <option value="09:30" {{ old('end_time', $booking->end_time) === '09:30' ? 'selected' : '' }}>9:30 AM</option>
                                <option value="10:00" {{ old('end_time', $booking->end_time) === '10:00' ? 'selected' : '' }}>10:00 AM</option>
                                <option value="10:30" {{ old('end_time', $booking->end_time) === '10:30' ? 'selected' : '' }}>10:30 AM</option>
                                <option value="11:00" {{ old('end_time', $booking->end_time) === '11:00' ? 'selected' : '' }}>11:00 AM</option>
                                <option value="11:30" {{ old('end_time', $booking->end_time) === '11:30' ? 'selected' : '' }}>11:30 AM</option>
                                <option value="12:00" {{ old('end_time', $booking->end_time) === '12:00' ? 'selected' : '' }}>12:00 PM</option>
                                <option value="12:30" {{ old('end_time', $booking->end_time) === '12:30' ? 'selected' : '' }}>12:30 PM</option>
                                <option value="13:00" {{ old('end_time', $booking->end_time) === '13:00' ? 'selected' : '' }}>1:00 PM</option>
                                <option value="13:30" {{ old('end_time', $booking->end_time) === '13:30' ? 'selected' : '' }}>1:30 PM</option>
                                <option value="14:00" {{ old('end_time', $booking->end_time) === '14:00' ? 'selected' : '' }}>2:00 PM</option>
                                <option value="14:30" {{ old('end_time', $booking->end_time) === '14:30' ? 'selected' : '' }}>2:30 PM</option>
                                <option value="15:00" {{ old('end_time', $booking->end_time) === '15:00' ? 'selected' : '' }}>3:00 PM</option>
                                <option value="15:30" {{ old('end_time', $booking->end_time) === '15:30' ? 'selected' : '' }}>3:30 PM</option>
                                <option value="16:00" {{ old('end_time', $booking->end_time) === '16:00' ? 'selected' : '' }}>4:00 PM</option>
                                <option value="16:30" {{ old('end_time', $booking->end_time) === '16:30' ? 'selected' : '' }}>4:30 PM</option>
                                <option value="17:00" {{ old('end_time', $booking->end_time) === '17:00' ? 'selected' : '' }}>5:00 PM</option>
                                <option value="17:30" {{ old('end_time', $booking->end_time) === '17:30' ? 'selected' : '' }}>5:30 PM</option>
                                <option value="18:00" {{ old('end_time', $booking->end_time) === '18:00' ? 'selected' : '' }}>6:00 PM</option>
                                <option value="18:30" {{ old('end_time', $booking->end_time) === '18:30' ? 'selected' : '' }}>6:30 PM</option>
                                <option value="19:00" {{ old('end_time', $booking->end_time) === '19:00' ? 'selected' : '' }}>7:00 PM</option>
                                <option value="19:30" {{ old('end_time', $booking->end_time) === '19:30' ? 'selected' : '' }}>7:30 PM</option>
                                <option value="20:00" {{ old('end_time', $booking->end_time) === '20:00' ? 'selected' : '' }}>8:00 PM</option>
                                <option value="20:30" {{ old('end_time', $booking->end_time) === '20:30' ? 'selected' : '' }}>8:30 PM</option>
                                <option value="21:00" {{ old('end_time', $booking->end_time) === '21:00' ? 'selected' : '' }}>9:00 PM</option>
                                <option value="21:30" {{ old('end_time', $booking->end_time) === '21:30' ? 'selected' : '' }}>9:30 PM</option>
                                <option value="22:00" {{ old('end_time', $booking->end_time) === '22:00' ? 'selected' : '' }}>10:00 PM</option>
                                <option value="22:30" {{ old('end_time', $booking->end_time) === '22:30' ? 'selected' : '' }}>10:30 PM</option>
                            </select>
                        </div>
                    </div>

                    <!-- Venue (will be filled after facility selection) -->
                    <div>
                        <label for="venue" class="block text-sm font-medium text-gray-700 mb-2">Venue</label>
                        <input type="text" id="venue" name="venue" readonly
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50"
                            placeholder="Will be set after facility selection" value="{{ $booking->facility->name ?? '' }}">
                    </div>

                    <!-- Overall In-Charge -->
                    <div>
                        <label for="overall_in_charge" class="block text-sm font-medium text-gray-700 mb-2">Overall In-Charge</label>
                        <input type="text" id="overall_in_charge" name="overall_in_charge" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Person responsible for the event" value="{{ old('overall_in_charge', $booking->overall_in_charge) }}">
                    </div>
                </div>

                <!-- Event Committee Assignments -->
                <div class="mt-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">EVENT COMMITTEE ASSIGNMENTS</h3>
                    @php
                        $committees = $booking->committees ?? [];
                    @endphp
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="invitation_committee" class="block text-sm font-medium text-gray-700 mb-1">1. Invitation Committee:</label>
                            <input type="text" id="invitation_committee" name="invitation_committee" 
                                class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500"
                                value="{{ old('invitation_committee', $committees['invitation'] ?? '') }}">
                        </div>
                        <div>
                            <label for="program_committee" class="block text-sm font-medium text-gray-700 mb-1">2. Program Committee:</label>
                            <input type="text" id="program_committee" name="program_committee" 
                                class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500"
                                value="{{ old('program_committee', $committees['program'] ?? '') }}">
                        </div>
                        <div>
                            <label for="sound_system_committee" class="block text-sm font-medium text-gray-700 mb-1">3. Sound System Committee:</label>
                            <input type="text" id="sound_system_committee" name="sound_system_committee" 
                                class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500"
                                value="{{ old('sound_system_committee', $committees['sound_system'] ?? '') }}">
                        </div>
                        <div>
                            <label for="stage_decoration_committee" class="block text-sm font-medium text-gray-700 mb-1">4. Stage Decoration Committee:</label>
                            <input type="text" id="stage_decoration_committee" name="stage_decoration_committee" 
                                class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500"
                                value="{{ old('stage_decoration_committee', $committees['stage_decoration'] ?? '') }}">
                        </div>
                        <div>
                            <label for="demolition_cleanup_committee" class="block text-sm font-medium text-gray-700 mb-1">5. Demolition / Clean-Up Committee:</label>
                            <input type="text" id="demolition_cleanup_committee" name="demolition_cleanup_committee" 
                                class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500"
                                value="{{ old('demolition_cleanup_committee', $committees['demolition_cleanup'] ?? '') }}">
                        </div>
                        <div>
                            <label for="food_refreshments_committee" class="block text-sm font-medium text-gray-700 mb-1">6. Food / Refreshments Committee:</label>
                            <input type="text" id="food_refreshments_committee" name="food_refreshments_committee" 
                                class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500"
                                value="{{ old('food_refreshments_committee', $committees['food_refreshments'] ?? '') }}">
                        </div>
                        <div>
                            <label for="safety_security_committee" class="block text-sm font-medium text-gray-700 mb-1">7. Safety & Security Committee:</label>
                            <input type="text" id="safety_security_committee" name="safety_security_committee" 
                                class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500"
                                value="{{ old('safety_security_committee', $committees['safety_security'] ?? '') }}">
                        </div>
                        <div>
                            <label for="documentation_committee" class="block text-sm font-medium text-gray-700 mb-1">8. Documentation Committee:</label>
                            <input type="text" id="documentation_committee" name="documentation_committee" 
                                class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500"
                                value="{{ old('documentation_committee', $committees['documentation'] ?? '') }}">
                        </div>
                        <div>
                            <label for="registration_committee" class="block text-sm font-medium text-gray-700 mb-1">9. Registration Committee </label>
                            <input type="text" id="registration_committee" name="registration_committee" 
                                class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500"
                                value="{{ old('registration_committee', $committees['registration'] ?? '') }}">
                        </div>
                        <div>
                            <label for="evaluation_committee" class="block text-sm font-medium text-gray-700 mb-1">10. Evaluation Committee:</label>
                            <input type="text" id="evaluation_committee" name="evaluation_committee" 
                                class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500"
                                value="{{ old('evaluation_committee', $committees['evaluation'] ?? '') }}">
                        </div>
                    </div>
                </div>

                <!-- Navigation Buttons - Moved to the bottom after all content -->
                <div class="flex justify-between items-center mt-8">
                    <button type="button" onclick="previousStep()" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">
                        Previous
                    </button>
                    <button type="button" onclick="nextStep()" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                        Next: Select Facility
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
                            <option value="BCP Millionaire Campus">BCP Millionaire Campus</option>
                            <option value="Bestlink College of the Philippines, Quirino Hwy, Novaliches, Quezon City, Metro Manila">Quirino Highway Campus</option>
                            <option value="P2FQ+C2P Millionaires Village, Emerland Street, Novaliches, Quezon City, 1117 Kalakhang Maynila">Millionaires Village</option>
                            <option value="BCP Annex, Palma St. Greenfields Quezon City, Metro Manila">BCP Annex</option>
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
                <h3 class="text-lg font-medium text-blue-900 mb-3">Classroom Number Selection</h3>
                <p class="text-sm text-blue-700 mb-4">Since you selected a classroom, please specify which classroom number you'd like to book:</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="classroom_number" class="block text-sm font-medium text-blue-700 mb-2">Classroom Number *</label>
                        <select id="classroom_number" name="classroom_number" class="w-full px-4 py-3 border border-blue-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Select a classroom number...</option>
                            <option value="101" {{ old('classroom_number', $booking->classroom_number) === '101' ? 'selected' : '' }}>Classroom 101</option>
                            <option value="102" {{ old('classroom_number', $booking->classroom_number) === '102' ? 'selected' : '' }}>Classroom 102</option>
                            <option value="103" {{ old('classroom_number', $booking->classroom_number) === '103' ? 'selected' : '' }}>Classroom 103</option>
                            <option value="104" {{ old('classroom_number', $booking->classroom_number) === '104' ? 'selected' : '' }}>Classroom 104</option>
                            <option value="105" {{ old('classroom_number', $booking->classroom_number) === '105' ? 'selected' : '' }}>Classroom 105</option>
                            <option value="201" {{ old('classroom_number', $booking->classroom_number) === '201' ? 'selected' : '' }}>Classroom 201</option>
                            <option value="202" {{ old('classroom_number', $booking->classroom_number) === '202' ? 'selected' : '' }}>Classroom 202</option>
                            <option value="203" {{ old('classroom_number', $booking->classroom_number) === '203' ? 'selected' : '' }}>Classroom 203</option>
                            <option value="204" {{ old('classroom_number', $booking->classroom_number) === '204' ? 'selected' : '' }}>Classroom 204</option>
                            <option value="205" {{ old('classroom_number', $booking->classroom_number) === '205' ? 'selected' : '' }}>Classroom 205</option>
                            <option value="301" {{ old('classroom_number', $booking->classroom_number) === '301' ? 'selected' : '' }}>Classroom 301</option>
                            <option value="302" {{ old('classroom_number', $booking->classroom_number) === '302' ? 'selected' : '' }}>Classroom 302</option>
                            <option value="303" {{ old('classroom_number', $booking->classroom_number) === '303' ? 'selected' : '' }}>Classroom 303</option>
                            <option value="304" {{ old('classroom_number', $booking->classroom_number) === '304' ? 'selected' : '' }}>Classroom 304</option>
                            <option value="305" {{ old('classroom_number', $booking->classroom_number) === '305' ? 'selected' : '' }}>Classroom 305</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="custom_classroom_number" class="block text-sm font-medium text-blue-700 mb-2">Or Enter Custom Number</label>
                        <input type="text" id="custom_classroom_number" name="custom_classroom_number" 
                            class="w-full px-4 py-3 border border-blue-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="e.g., 401, A-105, Lab-1" value="{{ old('custom_classroom_number', $booking->custom_classroom_number) }}">
                        <p class="text-xs text-blue-600 mt-1">Leave blank if using dropdown selection</p>
                    </div>
                </div>
            </div>

            <!-- Available Facilities -->
            <div id="facilities-container" class="mb-8">
                <!-- Facilities will be populated here with collapsible locations -->
            </div>

            <!-- Equipment Needed - Updated for Dynamic Functionality -->
            <div class="mb-8" id="equipment-section">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Equipment Available</h3>
                <p class="text-sm text-gray-600 mb-4">Select a facility first to see available equipment.</p>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3" id="equipment-grid">
                    <!-- Equipment options will be populated dynamically based on selected facility -->
                    @php
                        $currentEquipment = old('equipment', $booking->equipment ?? []);
                    @endphp
                    <label class="flex items-center">
                        <input type="checkbox" name="equipment[]" value="Microphone" {{ in_array('Microphone', $currentEquipment) ? 'checked' : '' }} class="mr-2 rounded border-gray-300 focus:ring-2 focus:ring-blue-500">
                        <span class="text-sm">Microphone</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="equipment[]" value="Projector" {{ in_array('Projector', $currentEquipment) ? 'checked' : '' }} class="mr-2 rounded border-gray-300 focus:ring-2 focus:ring-blue-500">
                        <span class="text-sm">Projector</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="equipment[]" value="Sound System" {{ in_array('Sound System', $currentEquipment) ? 'checked' : '' }} class="mr-2 rounded border-gray-300 focus:ring-2 focus:ring-blue-500">
                        <span class="text-sm">Sound System</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="equipment[]" value="Tables" {{ in_array('Tables', $currentEquipment) ? 'checked' : '' }} class="mr-2 rounded border-gray-300 focus:ring-2 focus:ring-blue-500">
                        <span class="text-sm">Tables</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="equipment[]" value="Chairs" {{ in_array('Chairs', $currentEquipment) ? 'checked' : '' }} class="mr-2 rounded border-gray-300 focus:ring-2 focus:ring-blue-500">
                        <span class="text-sm">Chairs</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="equipment[]" value="Stage Lights" {{ in_array('Stage Lights', $currentEquipment) ? 'checked' : '' }} class="mr-2 rounded border-gray-300 focus:ring-2 focus:ring-blue-500">
                        <span class="text-sm">Stage Lights</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="equipment[]" value="Whiteboard" {{ in_array('Whiteboard', $currentEquipment) ? 'checked' : '' }} class="mr-2 rounded border-gray-300 focus:ring-2 focus:ring-blue-500">
                        <span class="text-sm">Whiteboard</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="equipment[]" value="TV Screen" {{ in_array('TV Screen', $currentEquipment) ? 'checked' : '' }} class="mr-2 rounded border-gray-300 focus:ring-2 focus:ring-blue-500">
                        <span class="text-sm">TV Screen</span>
                    </label>
                </div>
                <!-- Location note and facility details will be added dynamically here -->
            </div>

            <!-- File Attachments -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Pre-Event Requirements (File Attachments)</h3>
                <p class="text-sm text-gray-600 mb-4">Upload new files to replace existing ones. Files are optional for updates unless Letter of Request was never uploaded.</p>
                
                <div class="space-y-4">
                    <!-- Letter of Request -->
                    <div class="border border-gray-200 rounded-lg p-4 file-input-hover">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            1. Letter of Request (signed by Program Head or Dean)
                            @if(!$booking->letter_of_request_path)<span class="text-red-500">*</span>@endif
                        </label>
                        @if($booking->letter_of_request_path)
                            <div class="mb-3 p-2 bg-green-50 border border-green-200 rounded">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-green-700">✓ {{ $booking->letter_of_request_name ?? 'Letter of Request uploaded' }}</span>
                                    <a href="{{ route('users.bookings.download-file', [$booking, 'letter_of_request']) }}" 
                                    class="text-xs text-blue-600 hover:text-blue-800">Download</a>
                                </div>
                            </div>
                        @endif
                        <div class="flex items-center space-x-4">
                            <input type="file" 
                                id="letter_of_request" 
                                name="letter_of_request" 
                                accept=".pdf,.docx,.doc"
                                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            @if(!$booking->letter_of_request_path)
                                <span class="text-xs text-red-500 font-medium">Required</span>
                            @else
                                <span class="text-xs text-gray-500">Upload new to replace</span>
                            @endif
                        </div>
                    </div>

                    <!-- Student Board Resolution -->
                    <div class="border border-gray-200 rounded-lg p-4 file-input-hover">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            2. Student Board Resolution
                        </label>
                        <p class="text-xs text-gray-500 mb-2">Required if the event will be held outside the school or involves a proposal for collections</p>
                        @if($booking->student_board_resolution_path)
                            <div class="mb-3 p-2 bg-green-50 border border-green-200 rounded">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-green-700">✓ {{ $booking->student_board_resolution_name ?? 'Student Board Resolution uploaded' }}</span>
                                    <a href="{{ route('users.bookings.download-file', [$booking, 'student_board_resolution']) }}" 
                                    class="text-xs text-blue-600 hover:text-blue-800">Download</a>
                                </div>
                            </div>
                        @endif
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
                        @if($booking->event_program_path)
                            <div class="mb-3 p-2 bg-green-50 border border-green-200 rounded">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-green-700">✓ {{ $booking->event_program_name ?? 'Event Program uploaded' }}</span>
                                    <a href="{{ route('users.bookings.download-file', [$booking, 'event_program']) }}" 
                                    class="text-xs text-blue-600 hover:text-blue-800">Download</a>
                                </div>
                            </div>
                        @endif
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
                        @if($booking->permits_list_path)
                            <div class="mb-3 p-2 bg-green-50 border border-green-200 rounded">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-green-700">✓ {{ $booking->permits_list_name ?? 'Permits List uploaded' }}</span>
                                    <a href="{{ route('users.bookings.download-file', [$booking, 'permits_list']) }}" 
                                    class="text-xs text-blue-600 hover:text-blue-800">Download</a>
                                </div>
                            </div>
                        @endif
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
                        @if($booking->certificate_copy_path)
                            <div class="mb-3 p-2 bg-green-50 border border-green-200 rounded">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-green-700">✓ {{ $booking->certificate_copy_name ?? 'Certificate uploaded' }}</span>
                                    <a href="{{ route('users.bookings.download-file', [$booking, 'certificate_copy']) }}" 
                                    class="text-xs text-blue-600 hover:text-blue-800">Download</a>
                                </div>
                            </div>
                        @endif
                        <input type="file" 
                            id="certificate_copy" 
                            name="certificate_copy" 
                            accept=".pdf,.docx,.doc"
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>
                </div>
            </div>

            <!-- Additional Notes -->
            <div class="mb-6">
                <label for="additional_notes" class="block text-sm font-medium text-gray-700 mb-2">Additional Notes</label>
                <textarea id="additional_notes" name="additional_notes" rows="3"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Any special requirements or additional information...">{{ old('additional_notes', $booking->additional_notes) }}</textarea>
            </div>

            <div class="flex justify-between mt-8">
                <button type="button" onclick="previousStep()" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">
                    Previous
                </button>
                <button type="button" onclick="nextStep()" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                    Next: Review Request
                </button>
            </div>
        </div>

            <!-- Step 4: Review & Submit -->
            <div id="step-4" class="step-content p-8 hidden">
                <div class="section-header">REVIEW YOUR EVENT REQUEST CHANGES</div>
                
                <div class="bg-gray-50 rounded-lg p-6 mb-6">
                    <div id="booking-summary">
                        <!-- Booking summary will be populated here -->
                    </div>
                </div>

                <!-- Important Reminders -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-semibold text-yellow-800 mb-4">IMPORTANT REMINDERS:</h3>
                    <ul class="list-disc list-inside text-sm text-yellow-700 space-y-2">
                        <li>You can only edit pending requests. Once approved, no changes can be made.</li>
                        <li>Requests must be submitted <strong>8 days or more before the event date</strong> to comply with the VPAA's 7-day requirement.</li>
                        <li>The Office of School Activities is open <strong>Monday to Friday, 8:00 a.m. to 5:00 p.m. only</strong>.</li>
                        <li>Incomplete requirements will not be accepted.</li>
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
                            <span class="font-medium text-gray-900">I confirm the updated information is correct *</span>
                            <p class="text-gray-600 mt-1">By updating this event request, I acknowledge that:</p>
                            <ul class="list-disc list-inside text-gray-600 mt-2 space-y-1">
                                <li>The updated request is subject to re-approval by facility management</li>
                                <li>I am responsible for the proper use of the facility and equipment</li>
                                <li>All pre-event and post-event requirements must be submitted as specified</li>
                                <li>The event must comply with all school policies and regulations</li>
                            </ul>
                        </div>
                    </label>
                </div>

                <div class="flex justify-between">
                    <button type="button" onclick="previousStep()" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">
                        Previous
                    </button>
                    <button type="submit" class="px-8 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium">
                        Update Event Request
                    </button>
                </div>
            </div>
        </form>
    </div>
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
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Event Request Updated!</h3>
                    <p class="text-gray-600 mb-6">Your event request has been updated successfully and is now pending re-approval.</p>
                    <div class="space-y-3">
                        <a href="{{ route('users.my-bookings') }}" class="block w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                            View My Requests
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
// Enhanced Edit Form JavaScript - Consistent with Create Form
let facilities = [];
let currentStep = 1;
let selectedFacility = {!! $booking->facility ? json_encode($booking->facility) : 'null' !!};
let formData = {};

document.addEventListener('DOMContentLoaded', function() {
    const today = new Date();
    const minDate = new Date(today.getTime() + (8 * 24 * 60 * 60 * 1000));
    document.getElementById('event_date').min = minDate.toISOString().split('T')[0];
    
    loadFacilities(); 
    setupEventListeners();
    
    if (selectedFacility) {
        setTimeout(() => {
            preselectCurrentFacility();
        }, 500);
    }
});

function setupEventListeners() {
    document.getElementById('facility-search').addEventListener('input', filterFacilities);
    document.getElementById('capacity-filter').addEventListener('change', filterFacilities);
    document.getElementById('type-filter').addEventListener('change', filterFacilities);
    document.getElementById('location-filter').addEventListener('change', filterFacilities);
    
    // Only basic time validation - NO conflict checking
    document.getElementById('start_time').addEventListener('change', validateTimesOnly);
    document.getElementById('end_time').addEventListener('change', validateTimesOnly);

    document.getElementById('booking-form').addEventListener('submit', handleSubmit);
    document.getElementById('classroom_number').addEventListener('change', handleClassroomNumberChange);
    document.getElementById('custom_classroom_number').addEventListener('input', handleCustomClassroomNumberChange);
    document.getElementById('validation-ok-btn').addEventListener('click', closeValidationModal);
}

function validateEventDate(eventDate) {
    const today = new Date();
    const selectedDate = new Date(eventDate);
    const diffTime = selectedDate.getTime() - today.getTime();
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    
    if (diffDays < 8) {
        return {
            valid: false,
            message: 'Event requests must be submitted at least 8 days before the event date.'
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
        
        const start = new Date(`2000-01-01T${startTime}:00`);
        const end = new Date(`2000-01-01T${endTime}:00`);
        const duration = (end - start) / (1000 * 60 * 60);
        
        if (duration > 12) {
            showValidationModal('error', 'Event Too Long', 'Events cannot be longer than 12 hours.');
            document.getElementById('end_time').value = '';
            return false;
        }
    }
    return true;
}

async function validateCurrentStep() {
    if (currentStep === 1) {
        const required = ['requested_by', 'position_designation', 'department', 'contact_info'];
        for (let field of required) {
            const element = document.getElementById(field);
            if (!element.value.trim()) {
                showValidationModal('error', 'Missing Required Field', 
                    `Please fill in the ${field.replace('_', ' ')} field.`);
                element.focus();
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

        const eventDate = document.getElementById('event_date').value;
        if (eventDate) {
            const dateValidation = validateEventDate(eventDate);
            if (!dateValidation.valid) {
                showValidationModal('error', 'Invalid Event Date', dateValidation.message);
                document.getElementById('event_date').focus();
                return false;
            }
        }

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

        if (selectedFacility.type === 'classroom') {
            const classroomNumber = document.getElementById('classroom_number').value;
            const customClassroomNumber = document.getElementById('custom_classroom_number').value.trim();
            
            if (!classroomNumber && !customClassroomNumber) {
                showValidationModal('error', 'Missing Classroom Number', 'Please specify a classroom number.');
                return false;
            }
        }
        return true;
    }
    return true;
}


// Show validation modal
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
                <p class="font-medium text-gray-900 mb-2">Conflicting Events:</p>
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
    const modal = document.getElementById('validation-modal');
    const okBtn = document.getElementById('validation-ok-btn');
    
    modal.classList.add('hidden');
    
    // Reset the OK button to its default state
    okBtn.textContent = 'OK';
    okBtn.className = 'block w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium';
    
    // Remove any custom event listeners and restore default
    const newBtn = okBtn.cloneNode(true);
    okBtn.parentNode.replaceChild(newBtn, okBtn);
    
    newBtn.addEventListener('click', function() {
        modal.classList.add('hidden');
    });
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

function handleClassroomNumberChange() {
    const classroomSelect = document.getElementById('classroom_number');
    const customInput = document.getElementById('custom_classroom_number');
    
    if (classroomSelect.value) {
        customInput.value = '';
        customInput.disabled = true;
    } else {
        customInput.disabled = false;
    }
}

function handleCustomClassroomNumberChange() {
    const classroomSelect = document.getElementById('classroom_number');
    const customInput = document.getElementById('custom_classroom_number');
    
    if (customInput.value.trim()) {
        classroomSelect.value = '';
        classroomSelect.disabled = true;
    } else {
        classroomSelect.disabled = false;
    }
}

async function nextStep() {
    const isValid = await validateCurrentStep();
    if (!isValid) {
        return;
    }

    
    // Continue with existing nextStep logic...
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

    // Scroll to top
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function saveStepData() {
    if (currentStep === 1) {
        formData.requestDetails = {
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
    const facilitiesByLocation = filteredFacilities.reduce((groups, facility) => {
        const location = facility.location;
        if (!groups[location]) {
            groups[location] = [];
        }
        groups[location].push(facility);
        return groups;
    }, {});

    // Render collapsible location sections
    Object.entries(facilitiesByLocation).forEach(([location, locationFacilities], index) => {
        const locationSection = document.createElement('div');
        locationSection.className = 'location-section';
        
        const sectionId = `location-${index}`;
        
        locationSection.innerHTML = `
            <div class="location-header" onclick="toggleLocationSection('${sectionId}')">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">${location}</h3>
                        <p class="text-sm text-gray-600">${locationFacilities.length} ${locationFacilities.length === 1 ? 'facility' : 'facilities'} available</p>
                    </div>
                </div>
                <svg class="w-5 h-5 text-gray-500 chevron-icon" id="chevron-${sectionId}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
            
            // Check if this is the currently selected facility
            const isSelected = selectedFacility && selectedFacility.id === facility.id;
            if (isSelected) {
                facilityCard.classList.add('ring-2', 'ring-blue-500', 'bg-blue-50');
            }
            
            facilityCard.innerHTML = `
                <div class="relative">
                    <img src="${facility.image}" alt="${facility.name}" class="w-full h-32 object-cover" 
                        onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjEyOCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZGRkIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCwgc2Fucy1zZXJpZiIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPk5vIEltYWdlPC90ZXh0Pjwvc3ZnPg=='">
                    <div class="absolute top-2 right-2">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            ${facility.capacity} capacity
                        </span>
                    </div>
                </div>
                <div class="p-3">
                    <h4 class="text-base font-semibold text-gray-900 mb-1">${facility.name}</h4>
                    <p class="text-xs text-gray-600 mb-2">${facility.description}</p>
                    
                    <div class="flex flex-wrap gap-1 mb-3">
                        ${facility.features.slice(0, 2).map(feature => 
                            `<span class="inline-flex items-center px-2 py-0.5 rounded text-xs bg-gray-100 text-gray-700">${feature}</span>`
                        ).join('')}
                        ${facility.features.length > 2 ? `<span class="text-xs text-gray-500">+${facility.features.length - 2} more</span>` : ''}
                    </div>
                    
                    <button class="w-full py-2 px-3 border-2 border-blue-600 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition-colors duration-200 font-medium text-sm">
                        ${isSelected ? 'Currently Selected' : 'Select This Facility'}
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
    const location = document.getElementById('location-filter').value;
    const attendees = parseInt(document.getElementById('expected_attendees').value) || 0;

    return facilities.filter(facility => {
        const matchesSearch = facility.name.toLowerCase().includes(search) || 
                            facility.description.toLowerCase().includes(search) ||
                            facility.location.toLowerCase().includes(search);
        
        const matchesCapacity = !capacity || facility.capacity >= parseInt(capacity);
        const matchesType = !type || facility.type === type;
        const matchesLocation = !location || facility.location === location;
        const hasEnoughCapacity = attendees === 0 || facility.capacity >= attendees;

        return matchesSearch && matchesCapacity && matchesType && matchesLocation && hasEnoughCapacity;
    });
}

function filterFacilities() {
    renderFacilities();
}

function preselectCurrentFacility() {
    if (!selectedFacility) return;
    
    // Find and select the current facility
    setTimeout(() => {
        const facilityCards = document.querySelectorAll('.facility-card');
        facilityCards.forEach(card => {
            const facilityData = {
                id: parseInt(card.onclick.toString().match(/facility\.id/)?.[0] || '0'),
                name: card.querySelector('h4')?.textContent || '',
                type: selectedFacility.type
            };
            
            if (facilityData.name === selectedFacility.name) {
                card.classList.add('ring-2', 'ring-blue-500', 'bg-blue-50');
                
                // Update button text
                const button = card.querySelector('button');
                if (button) {
                    button.textContent = 'Currently Selected';
                }
                
                // Show classroom section if current facility is classroom
                if (selectedFacility.type === 'classroom') {
                    const classroomSection = document.getElementById('classroom-number-section');
                    if (classroomSection) {
                        classroomSection.classList.remove('hidden');
                    }
                }
                
                // Update equipment section
                updateEquipmentSection(selectedFacility);
            }
        });
    }, 100);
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
        const button = card.querySelector('button');
        if (button) {
            button.textContent = 'Select This Facility';
        }
    });

    // Add selection to clicked facility
    if (event && event.currentTarget) {
        event.currentTarget.classList.add('ring-2', 'ring-blue-500', 'bg-blue-50');
        const button = event.currentTarget.querySelector('button');
        if (button) {
            button.textContent = 'Currently Selected';
        }
    }

    selectedFacility = facility;

    // Show/hide classroom number section based on facility type
    const classroomSection = document.getElementById('classroom-number-section');
    if (facility.type === 'classroom') {
        classroomSection.classList.remove('hidden');
        document.getElementById('classroom_number').value = '';
        document.getElementById('custom_classroom_number').value = '';
        document.getElementById('classroom_number').disabled = false;
        document.getElementById('custom_classroom_number').disabled = false;
    } else {
        classroomSection.classList.add('hidden');
        document.getElementById('classroom_number').value = '';
        document.getElementById('custom_classroom_number').value = '';
    }

    // Update equipment section
    updateEquipmentSection(facility);

    console.log('Selected facility:', facility.name);
}

function updateEquipmentSection(facility) {
    // Find the equipment section by its ID which is more reliable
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

    // Store currently selected equipment before clearing
    const currentlySelected = Array.from(document.querySelectorAll('input[name="equipment[]"]:checked')).map(cb => cb.value);

    // Clear existing equipment checkboxes
    equipmentGrid.innerHTML = '';

    // Add facility-specific equipment
    if (facility.equipment && facility.equipment.length > 0) {
        facility.equipment.forEach(equipment => {
            const equipmentItem = document.createElement('label');
            equipmentItem.className = 'flex items-center';
            
            // Check if this equipment was previously selected
            const wasChecked = currentlySelected.includes(equipment);
            
            equipmentItem.innerHTML = `
                <input type="checkbox" name="equipment[]" value="${equipment}" 
                    ${wasChecked ? 'checked' : ''}
                    class="mr-2 rounded border-gray-300 focus:ring-2 focus:ring-blue-500">
                <span class="text-sm">${equipment}</span>
            `;
            equipmentGrid.appendChild(equipmentItem);
        });

        // Update the header to show facility-specific equipment
        const equipmentHeader = equipmentSection.querySelector('h3');
        if (equipmentHeader) {
            equipmentHeader.textContent = `Equipment Available at ${facility.name}`;
        }

        // Update the description
        const equipmentDescription = equipmentSection.querySelector('p');
        if (equipmentDescription) {
            equipmentDescription.textContent = `Select the equipment you need for your event at ${facility.name}.`;
        }

        // Show the equipment section
        equipmentSection.style.display = 'block';
        equipmentSection.classList.remove('hidden');
    } else {
        // If no equipment available, show a message
        equipmentGrid.innerHTML = `
            <div class="col-span-full text-center py-4">
                <p class="text-gray-500 text-sm">No equipment available for this facility.</p>
            </div>
        `;

        // Update the header
        const equipmentHeader = equipmentSection.querySelector('h3');
        if (equipmentHeader) {
            equipmentHeader.textContent = `Equipment Available at ${facility.name}`;
        }

        // Update the description
        const equipmentDescription = equipmentSection.querySelector('p');
        if (equipmentDescription) {
            equipmentDescription.textContent = `No additional equipment is available for ${facility.name}.`;
        }

        // Still show the section but with the message
        equipmentSection.style.display = 'block';
        equipmentSection.classList.remove('hidden');
    }

    // Add or update the facility location note
    let locationNote = equipmentSection.querySelector('.location-note');
    if (!locationNote) {
        locationNote = document.createElement('div');
        locationNote.className = 'location-note mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg';
        equipmentSection.appendChild(locationNote);
    }
    
    locationNote.innerHTML = `
        <div class="flex items-start">
            <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            <div>
                <p class="text-sm font-medium text-blue-900">Facility Location</p>
                <p class="text-sm text-blue-700 mt-1">${facility.location}</p>
                <p class="text-sm text-blue-600 mt-1">Capacity: ${facility.capacity} people</p>
            </div>
        </div>
    `;

    console.log('Equipment section updated for facility:', facility.name, 'Equipment count:', facility.equipment?.length || 0);
}

function generateBookingSummary() {
    let classroomInfo = '';
    if (selectedFacility && selectedFacility.type === 'classroom') {
        const classroomNumber = document.getElementById('classroom_number').value;
        const customClassroomNumber = document.getElementById('custom_classroom_number').value.trim();
        const finalClassroomNumber = classroomNumber || customClassroomNumber;
        
        if (finalClassroomNumber) {
            classroomInfo = `
                <div class="flex justify-between">
                    <span class="text-gray-600">Room Number:</span>
                    <span class="font-medium">${finalClassroomNumber}</span>
                </div>
            `;
        }
    }

    // Generate committee assignments summary
    let committeeAssignments = '';
    const committees = formData.eventInfo?.committees || {};
    const filledCommittees = Object.entries(committees).filter(([key, value]) => value && value.trim() !== '');
    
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
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Event Details</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Event Name:</span>
                        <span class="font-medium">${formData.eventInfo?.event_name || ''}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Date:</span>
                        <span class="font-medium">${formData.eventInfo?.event_date || ''}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Time:</span>
                        <span class="font-medium">${formData.eventInfo?.start_time || ''} - ${formData.eventInfo?.end_time || ''}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Facility:</span>
                        <span class="font-medium">${selectedFacility?.name || ''}</span>
                    </div>
                    ${classroomInfo}
                    <div class="flex justify-between">
                        <span class="text-gray-600">Expected Attendees:</span>
                        <span class="font-medium">${formData.eventInfo?.expected_attendees || ''}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Modality:</span>
                        <span class="font-medium">${formData.eventInfo?.modality || ''}</span>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Request Details</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Requested By:</span>
                        <span class="font-medium">${formData.requestDetails?.requested_by || ''}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Position:</span>
                        <span class="font-medium">${formData.requestDetails?.position_designation || ''}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Department:</span>
                        <span class="font-medium">${formData.requestDetails?.department || ''}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Contact:</span>
                        <span class="font-medium">${formData.requestDetails?.contact_info || ''}</span>
                    </div>
                </div>
            </div>

            ${formData.eventInfo?.overall_in_charge ? `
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
                <p class="text-gray-600 bg-white p-3 rounded border">${formData.eventInfo?.description || ''}</p>
            </div>

            ${formData.facilityInfo?.equipment && formData.facilityInfo.equipment.length > 0 ? `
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

            ${formData.facilityInfo?.additional_notes ? `
            <div class="md:col-span-2">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Additional Notes</h3>
                <p class="text-gray-600 bg-white p-3 rounded border">${formData.facilityInfo.additional_notes}</p>
            </div>
            ` : ''}
        </div>
    `;

    const summaryElement = document.getElementById('booking-summary');
    if (summaryElement) {
        summaryElement.innerHTML = summaryHtml;
    }
}

async function handleSubmit(e) {
    e.preventDefault();

    if (!document.getElementById('terms-checkbox').checked) {
        showValidationModal('error', 'Terms Required', 'Please accept the terms and conditions.');
        return;
    }

    const submitBtn = document.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Updating...';
    submitBtn.disabled = true;

    const form = document.getElementById('booking-form');
    const formDataToSubmit = new FormData(form);
    
    if (selectedFacility && selectedFacility.type === 'classroom') {
        const classroomNumber = document.getElementById('classroom_number').value;
        const customClassroomNumber = document.getElementById('custom_classroom_number').value.trim();
        
        if (classroomNumber || customClassroomNumber) {
            formDataToSubmit.set('classroom_number', classroomNumber);
            formDataToSubmit.set('custom_classroom_number', customClassroomNumber);
        }
    }
    
    if (selectedFacility) {
        formDataToSubmit.set('facility_id', selectedFacility.id);
    }
    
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
    
    const equipmentCheckboxes = document.querySelectorAll('input[name="equipment[]"]:checked');
    formDataToSubmit.delete('equipment[]');
    equipmentCheckboxes.forEach(checkbox => {
        formDataToSubmit.append('equipment[]', checkbox.value);
    });

    fetch(form.action, {
        method: 'POST',
        body: formDataToSubmit,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(async response => {
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;

        const responseText = await response.text();

        if (!response.ok) {
            try {
                const errorData = JSON.parse(responseText);
                
                if (response.status === 422 && errorData.errors) {
                    if (errorData.errors.conflict) {
                        showValidationModal('error', 'Schedule Conflict', errorData.errors.conflict);
                        return;
                    }
                    
                    let errorMessage = 'Please fix the following errors:\n';
                    Object.keys(errorData.errors).forEach(field => {
                        errorMessage += `\n• ${field}: ${errorData.errors[field][0]}`;
                    });
                    throw new Error(errorMessage);
                }
                
                if (errorData.message && errorData.message.includes('conflicts with')) {
                    showValidationModal('error', 'Schedule Conflict', errorData.message);
                    return;
                }
                
                throw new Error(errorData.message || `HTTP error! status: ${response.status}`);
            } catch (parseError) {
                throw new Error(`Server error: ${response.status}`);
            }
        }

        document.getElementById('success-modal').classList.remove('hidden');
    })
    .catch(error => {
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
        
        alert(error.message || 'An error occurred while updating your event request.');
    });
}

</script>
            
</body>
</html>

@endsection