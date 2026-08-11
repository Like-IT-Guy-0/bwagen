<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Laravel\Telescope\IncomingEntry;
use Laravel\Telescope\Telescope;
use Laravel\Telescope\TelescopeApplicationServiceProvider;
use Illuminate\Support\Facades\Auth;

class TelescopeServiceProvider extends TelescopeApplicationServiceProvider
{
    /**
     * Register any application services.
     */
    public function register()
    {
        // Hide sensitive request details
        $this->hideSensitiveRequestDetails();

        // Define filters for Telescope entries
        Telescope::filter(function (IncomingEntry $entry) {
            if ($this->app->environment('local')) {
                return true;
            }

            return $entry->isReportableException() ||
                   $entry->isFailedRequest() ||
                   $entry->isFailedJob() ||
                   $entry->isScheduledTask() ||
                   $entry->hasMonitoredTag();
        });
    }

    /**
     * Boot the service provider and set up authentication.
     */
    public function boot()
    {
        parent::boot();

        // Ensure authentication is fully loaded before checking permissions
        Telescope::auth(function ($request) {
            $user = Auth::user();
            return $user && $user->hasPermissionTo('monitor-dashboard');
        });
    }

    /**
     * Prevent sensitive request details from being logged by Telescope.
     */
    protected function hideSensitiveRequestDetails()
    {
        if ($this->app->environment('local')) {
            return;
        }

        Telescope::hideRequestParameters(['_token']);
        Telescope::hideRequestHeaders([
            'cookie',
            'x-csrf-token',
            'x-xsrf-token',
        ]);
    }

    /**
     * Register the Telescope gate for non-local environments.
     */
    protected function gate()
    {
        Gate::define('viewTelescope', function ($user) {
            return $user->hasPermissionTo('monitor-dashboard'); // Ensure the correct permission is checked
        });
    }
}
