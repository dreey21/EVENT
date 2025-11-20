<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use App\Services\AI\GeminiClient;
use App\Services\Dashboard\DataAggregatorService;
use App\Services\Dashboard\AISummaryService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(GeminiClient::class);
        $this->app->singleton(DataAggregatorService::class);
        $this->app->singleton(AISummaryService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Check if user has specific role
        Blade::if('role', function ($roles) {
            if (!auth()->check()) {
                return false;
            }
            
            $roles = is_array($roles) ? $roles : func_get_args();
            return in_array(auth()->user()->role, $roles);
        });
        
        // Check if user is admin
        Blade::if('admin', function () {
            return auth()->check() && auth()->user()->isAdmin();
        });
        
        // Check if user is super admin
        Blade::if('superadmin', function () {
            return auth()->check() && auth()->user()->isSuperAdmin();
        });
        
        // Check if user is facility manager
        Blade::if('facilitymanager', function () {
            return auth()->check() && auth()->user()->isFacilityManager();
        });
        
        // Check if user is viewer (read-only)
        Blade::if('viewer', function () {
            return auth()->check() && auth()->user()->isViewer();
        });
        
        // Check if user can manage (not viewer)
        Blade::if('canmanage', function () {
            return auth()->check() && auth()->user()->canManage();
        });
        
        // Check if user can approve booking for specific facility
        Blade::if('canapprove', function ($facilityId = null) {
            return auth()->check() && auth()->user()->canApproveBookings($facilityId);
        });
    }
}