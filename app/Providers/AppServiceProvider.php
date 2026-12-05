<?php

namespace App\Providers;

use App\Models\Item;
use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        View::composer('*', function ($view) {
            static $s;
            $s ??= Setting::all_();
            $view->with('s', $s)->with('t', fn ($k, $d) => ($s[$k] ?? null) ?: $d)->with('wa', 'https://wa.me/'.preg_replace('/\D/', '', $s['whatsapp'] ?? ''));
        });
    }
}
