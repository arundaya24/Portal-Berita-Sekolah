<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Setting;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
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
        RateLimiter::for('bm3-ai', function (Request $request) {
            $identifier = $request->user()?->id ?: $request->ip();

            return Limit::perMinute(15)
                ->by('bm3-ai:' . $identifier)
                ->response(function () {
                    return response()->json([
                        'message' => 'Permintaan terlalu cepat. Tunggu sebentar ya sebelum mengirim pertanyaan lagi.',
                    ], 429);
                });
        });

        View::composer('layouts.public', function ($view) {
            $navCategories = Schema::hasTable('categories')
                ? Category::orderBy('name')->get()
                : collect();

            $siteSettings = Schema::hasTable('settings')
                ? [
                    'site_name' => Setting::getValue('site_name', 'BM3 Newsroom'),
                    'site_tagline' => Setting::getValue('site_tagline', 'Portal Berita Resmi SMK Bina Mandiri Multimedia'),
                    'site_description' => Setting::getValue('site_description', 'Sumber informasi dan berita terkini SMK Bina Mandiri Multimedia.'),
                    'school_address' => Setting::getValue('school_address', 'SMK Bina Mandiri Multimedia'),
                    'twitter_url' => Setting::getValue('twitter_url', '#'),
                    'facebook_url' => Setting::getValue('facebook_url', '#'),
                    'instagram_url' => Setting::getValue('instagram_url', '#'),
                ]
                : [];

            $view->with(compact('navCategories', 'siteSettings'));
        });
    }
}
