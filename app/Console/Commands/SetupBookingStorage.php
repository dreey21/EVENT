<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class SetupBookingStorage extends Command
{
    protected $signature = 'booking:setup-storage';
    protected $description = 'Set up storage directories for booking file uploads';

    public function handle()
    {
        $disk = Storage::disk('public');
        
        // Create bookings directory if it doesn't exist
        if (!$disk->exists('bookings')) {
            $disk->makeDirectory('bookings');
            $this->info('Created bookings directory in storage/app/public/');
        } else {
            $this->info('Bookings directory already exists.');
        }
        
        // Create .gitignore to ignore uploaded files but keep the directory
        $gitignorePath = 'bookings/.gitignore';
        if (!$disk->exists($gitignorePath)) {
            $disk->put($gitignorePath, "*\n!.gitignore\n");
            $this->info('Created .gitignore in bookings directory.');
        }
        
        // Ensure the symbolic link exists
        if (!file_exists(public_path('storage'))) {
            $this->call('storage:link');
        }
        
        $this->info('✅ Storage setup completed successfully!');
        $this->info('📁 Files will be stored in: storage/app/public/bookings/');
        $this->info('🔗 Accessible via: public/storage/bookings/');
        
        return 0;
    }
}