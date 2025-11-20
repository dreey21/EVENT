<?php

// config/booking.php - Create this new config file

return [
    
    /*
    |--------------------------------------------------------------------------
    | File Upload Settings
    |--------------------------------------------------------------------------
    */
    
    'file_upload' => [
        'max_size' => 10240, // 10MB in KB
        'allowed_extensions' => ['pdf', 'doc', 'docx'],
        'storage_disk' => 'public',
        'storage_path' => 'bookings',
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Required Files
    |--------------------------------------------------------------------------
    */
    
    'required_files' => [
        'letter_of_request' => [
            'label' => 'Letter of Request (signed by Program Head or Dean)',
            'required' => true,
            'description' => 'Required for all event requests'
        ],
        'student_board_resolution' => [
            'label' => 'Student Board Resolution',
            'required' => false,
            'description' => 'Required if the event will be held outside the school or involves a proposal for collections'
        ],
        'event_program' => [
            'label' => 'Event Program / Invitation',
            'required' => false,
            'description' => 'Program details or invitation for the event'
        ],
        'permits_list' => [
            'label' => 'List of Permits Needed',
            'required' => false,
            'description' => 'If applicable'
        ],
        'certificate_copy' => [
            'label' => 'Copy of Certificate',
            'required' => false,
            'description' => 'If applicable'
        ]
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Event Settings
    |--------------------------------------------------------------------------
    */
    
    'event' => [
        'minimum_days_advance' => 8, // Minimum days before event date
        'modalities' => ['Face-to-Face', 'Online', 'Hybrid'],
        'priorities' => ['low', 'medium', 'high'],
        'equipment_options' => [
            'Microphone',
            'Projector',
            'Sound System',
            'Tables',
            'Chairs',
            'Stage Lights',
            'Whiteboard',
            'TV Screen'
        ]
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Committee Roles
    |--------------------------------------------------------------------------
    */
    
    'committees' => [
        'invitation' => 'Invitation Committee',
        'program' => 'Program Committee',
        'sound_system' => 'Sound System Committee',
        'stage_decoration' => 'Stage Decoration Committee',
        'demolition_cleanup' => 'Demolition / Clean-Up Committee',
        'food_refreshments' => 'Food / Refreshments Committee',
        'safety_security' => 'Safety & Security Committee',
        'documentation' => 'Documentation Committee',
        'registration' => 'Registration Committee',
        'evaluation' => 'Evaluation Committee'
    ]
];

