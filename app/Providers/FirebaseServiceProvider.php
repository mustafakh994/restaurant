<?php

namespace App\Providers;

use App\CentralLogics\Helpers;
use Illuminate\Support\ServiceProvider;
use Kreait\Firebase\Factory;

class FirebaseServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        try {
            $this->app->singleton('firebase.firestore', function ($app) {
                try {
                    $serviceAccountKey = Helpers::get_business_settings('push_notification_service_file_content') ?? [];
                    if (is_array($serviceAccountKey) && count($serviceAccountKey) > 0) {
                        $serviceAccount = $serviceAccountKey;
                        return (new Factory)
                            ->withServiceAccount($serviceAccount)
                            ->createMessaging();
                    }
                } catch (\Exception $e) {
                    // Log error but don't break the application
                    \Log::error('Firebase Firestore initialization failed: ' . $e->getMessage());
                }
                return false;
            });

            $this->app->singleton('firebase.messaging', function ($app) {
                try {
                    $serviceAccountKey = \App\CentralLogics\Helpers::get_business_settings('push_notification_service_file_content') ?? [];
                    if (is_array($serviceAccountKey) && count($serviceAccountKey) > 0) {
                        $serviceAccount = $serviceAccountKey;
                        return (new Factory)
                            ->withServiceAccount($serviceAccount)
                            ->createMessaging();
                    }
                } catch (\Exception $e) {
                    // Log error but don't break the application
                    \Log::error('Firebase Messaging initialization failed: ' . $e->getMessage());
                }
                return false;
            });
        } catch (\Exception $e) {
            // Log error but don't break the application
            \Log::error('Firebase Service Provider registration failed: ' . $e->getMessage());
        }
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
