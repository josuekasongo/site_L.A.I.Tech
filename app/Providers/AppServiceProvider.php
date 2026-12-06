<?php

namespace App\Providers;

use BezhanSalleh\FilamentLanguageSwitch\LanguageSwitch;
use Illuminate\Support\Facades\URL;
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
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        LanguageSwitch::configureUsing(function (LanguageSwitch $switch) {
            $switch
                ->locales(['fr', 'en'])
                ->labels([
                    'fr' => 'Français',
                    'en' => 'English',
                ])
                ->flags([
                    'fr' => asset('assets/images/flags/fr.svg'),
                    'en' => asset('assets/images/flags/en.svg'),
                ])
                ->circular()
                ->displayLocale('fr');
        });
    }
}
