<?php

namespace App\Providers;
use App\Models\Basicsitesetting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        // Share settings globally
        View::composer(['header', 'layouts.admin.header', 'layouts.admin.footer', 'layouts.master'], function ($view) {
            $settings = Basicsitesetting::first(); // Or ->latest()->first()

            $view->with([
                'Website_Name' => $settings->website_name ?? '',
                'Logo'         => $settings->logo ?? '',
                'Contact_No'   => $settings->contact_no ?? '',
                'Email'        => $settings->email ?? '',
                'About_Us'     => $settings->about_us ?? '',
                'Status'       => $settings->status ?? '',
            ]);
        });
    }
}
