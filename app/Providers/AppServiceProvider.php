<?php

namespace App\Providers;

use App\Support\SchoolData;
use Carbon\Carbon;
use Illuminate\Support\Facades\View;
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
     *
     * Data profil sekolah dibagikan ke SEMUA view (khususnya partial
     * header & footer) supaya tidak perlu dikirim manual dari setiap
     * controller.
     */
    public function boot(): void
    {
        View::share('profil', SchoolData::profil());

        // Supaya format tanggal berita (translatedFormat) tampil dalam Bahasa Indonesia.
        Carbon::setLocale('id');
    }
}
