<?php

namespace App\Providers;

use App\Models\FormSubmission;
use App\Models\VolunteerApplication;
use App\Policies\FormSubmissionPolicy;
use App\Policies\VolunteerApplicationPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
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
        $this->ensureStorageDirectoriesExist();

        Gate::policy(FormSubmission::class, FormSubmissionPolicy::class);
        Gate::policy(VolunteerApplication::class, VolunteerApplicationPolicy::class);

        RateLimiter::for('auth.login', function ($request) {
            $email = (string) $request->input('email', '');

            return Limit::perMinute(5)->by($request->ip().'|'.$email);
        });

        RateLimiter::for('auth.register', function ($request) {
            return Limit::perMinute(3)->by($request->ip());
        });

        RateLimiter::for('auth.password-email', function ($request) {
            $email = (string) $request->input('email', '');

            return Limit::perMinute(3)->by($request->ip().'|'.$email);
        });

        RateLimiter::for('auth.password-reset', function ($request) {
            return Limit::perMinute(5)->by($request->ip());
        });
    }

    /**
     * Ensure required storage paths exist (fresh clone, composer scripts, etc.).
     */
    private function ensureStorageDirectoriesExist(): void
    {
        $paths = [
            storage_path('framework/views'),
            storage_path('framework/cache'),
            storage_path('framework/sessions'),
            storage_path('logs'),
        ];

        foreach ($paths as $path) {
            if (! File::isDirectory($path)) {
                File::makeDirectory($path, 0777, true);
            }
        }
    }
}
