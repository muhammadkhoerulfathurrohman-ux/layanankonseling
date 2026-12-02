<?php

namespace App\Providers;

use App\Models\Siswa;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        View::composer('layouts.siswa', function ($view): void {
            $siswaHeader = session('role') === 'siswa' && session()->has('user_id')
                ? Siswa::query()->select(['id', 'nama', 'foto_profil'])->find(session('user_id'))
                : null;

            $view->with('siswaHeader', $siswaHeader);
        });
    }
}
