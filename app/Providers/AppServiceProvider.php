<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Model::preventLazyLoading(! $this->app->isProduction());

        Gate::before(function ($user, string $ability) {
            if (method_exists($user, 'hasRole') && $user->hasRole('superadmin')) {
                return true;
            }

            return null;
        });

        // Inject $pmb (settings) ke semua view camaba.* — dipakai di info pages
        // (alamat sekretariat, kontak panitia, jam layanan, info bayar, dll).
        View::composer(['camaba.*', 'layouts.camaba', 'layouts.auth-camaba'], function ($view) {
            $view->with('pmb', (object) Setting::cached());
        });
    }
}
