<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Nama bulan dan hari pada translatedFormat() dalam bahasa Indonesia.
        Carbon::setLocale('id');

        // Batasi percobaan login: 5 kali per menit untuk tiap pasangan identitas + IP.
        RateLimiter::for('login', function (Request $request) {
            $identitas = mb_strtolower((string) $request->input('identitas'));

            return Limit::perMinute(5)->by($identitas . '|' . $request->ip());
        });
    }
}
