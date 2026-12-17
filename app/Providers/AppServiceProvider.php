<?php

namespace App\Providers;

use App\Contracts\WhatsAppNotificationInterface;
use App\Services\DocumentRequirementService;
use App\Services\DummyWhatsAppNotification;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Registration;
use App\Models\User;
use App\Observers\UserObserver;
use App\Policies\RegistrationPolicy;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        require_once app_path('Helpers/helpers.php');

        $this->app->bind(WhatsAppNotificationInterface::class, DummyWhatsAppNotification::class);

        // Satu instance per request agar cache tipe dokumen hanya berlaku
        // selama satu request dan di-reset pada request berikutnya.
        $this->app->scoped(DocumentRequirementService::class, fn () => new DocumentRequirementService());
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production') || (!$this->app->runningInConsole() && request()->header('X-Forwarded-Proto') === 'https')) {
            URL::forceScheme('https');
        }

        Gate::policy(Registration::class, RegistrationPolicy::class);

        // Mirror credential/profile writes into Better Auth's identity tables.
        User::observe(UserObserver::class);
    }
}
