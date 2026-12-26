<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\User;
use App\Models\Patient;
use App\Models\Role;
use App\Models\Appointment;
use App\Models\Booking;
use App\Observers\AppointmentObserver;
use App\Observers\BookingObserver;
use App\Observers\PermissionObserver;
use App\Observers\PatientObserver;
use App\Observers\UserObserver;
use Filament\Facades\Filament;
use App\Models\Setting;
use App\Models\Page;
use App\Models\City;
use App\Models\BrandingSetting;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if (!function_exists('format_reporting_time')) {
            require_once app_path('Helpers/helpers.php');
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
       User::observe(PermissionObserver::class);
       User::observe(UserObserver::class);
       Role::observe(PermissionObserver::class);
       Appointment::observe(AppointmentObserver::class);
       Booking::observe(BookingObserver::class);
       Patient::observe(PatientObserver::class);
       Filament::serving(function () {
            Filament::registerRenderHook(
                'body.end',
                fn () => '<script>
                    window.addEventListener("print-booking", event => {
                        const url = event.detail.url;
                        const printWindow = window.open(url, "_blank", "width=800,height=600");
                        printWindow.focus();
                        printWindow.print();
                    });
                </script>'
            );
        });

        view()->composer('*', function ($view) {
            $view->with('appSettings', \Illuminate\Support\Facades\Cache::rememberForever('app_settings', function () {
                return Setting::first();
            }));
        });

        View::composer('*', function ($view) {
            $view->with('footerQuickLinks', \Illuminate\Support\Facades\Cache::rememberForever('footer_quick_links', function () {
                return \App\Models\Page::whereIn('category', [
                    'quick-link', 'quick-links', 'quick_link', 'Quick Links', 'Quick Link', 'website-features'
                ])->get();
            }));
            $view->with('footerWebsiteFeatures', \Illuminate\Support\Facades\Cache::rememberForever('footer_website_features', function () {
                return \App\Models\Page::whereIn('category', [
                    'quick-link', 'quick-links', 'quick_link', 'Quick Links', 'Quick Link', 'website-features'
                ])->get();
            }));
            $view->with('footerHelp', \Illuminate\Support\Facades\Cache::rememberForever('footer_help', function () {
                return \App\Models\Page::whereIn('category', [
                    'help', 'Help', 'help-support', 'Help & Support'
                ])->get();
            }));
            $view->with('footerContact', \Illuminate\Support\Facades\Cache::rememberForever('footer_contact', function () {
                return \App\Models\Page::whereIn('category', [
                    'contact', 'Contact', 'contact-us', 'Contact Us'
                ])->get();
            }));
        });

        View::composer(['patient.layouts.app', 'components.*'], function ($view) {
            $view->with('cities', \Illuminate\Support\Facades\Cache::rememberForever('all_cities', function () {
                return City::all();
            })); 
        });

        View::composer('*', function ($view) {
            $view->with('branding', \Illuminate\Support\Facades\Cache::rememberForever('branding_setting', function () {
                return BrandingSetting::first();
            }));
        });

        view()->composer('*', function ($view) {
            $view->with('announcement', \Illuminate\Support\Facades\Cache::rememberForever('home_announcement', function () {
                return \App\Models\HomeAnnouncement::first();
            }));
        });

        View::composer('*', function ($view) {
            $cart = session()->get('cart', []);
            $cartCount = array_sum(array_map(fn($item) => $item['quantity'], $cart));
            $view->with('cartCount', $cartCount);
        });


    }
}
