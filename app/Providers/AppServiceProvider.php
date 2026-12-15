<?php

namespace App\Providers;

use App\Models\Finding;
use App\Models\User;
use App\Notifications\FindingCreatedNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Finding::created(function (Finding $finding): void {
            $recipients = User::role(['koordinator_program', 'tim_monitoring', 'super_admin'])->get();

            if ($recipients->isNotEmpty()) {
                Notification::send($recipients, new FindingCreatedNotification($finding));
            }
        });
    }
}
