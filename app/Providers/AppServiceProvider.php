<?php

namespace App\Providers;

use App\Models\Folder;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
        RateLimiter::for('login', function (Request $request): Limit {
            $email = Str::lower($request->string('email')->toString());

            return Limit::perMinute(5)->by($email.'|'.$request->ip());
        });

        View::composer('layouts.app', function ($view): void {
            $view->with('archiveFolders', Folder::query()
                ->whereNull('parent_id')
                ->whereIn('slug', ['surat-masuk', 'surat-keluar'])
                ->with(['childrenRecursive', 'children' => fn ($query) => $query->withCount('documents')])
                ->withCount('documents')
                ->orderBy('name')
                ->get());
        });
    }
}
