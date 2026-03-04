<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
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
        // Password reset link: use APP_URL when set (recommended for production behind proxy),
        // otherwise the current request URL so it works locally without config.
        ResetPassword::createUrlUsing(function (object $notifiable, string $token) {
            $path = route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false);

            $appUrl = config('app.url');
            if (! empty($appUrl) && str_starts_with($appUrl, 'http')) {
                $baseUrl = rtrim($appUrl, '/');
            } else {
                $baseUrl = request()->getSchemeAndHttpHost();
            }

            return $baseUrl . $path;
        });
    }
}
