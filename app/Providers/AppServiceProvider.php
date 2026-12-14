<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Navigasi halaman memakai gaya Bootstrap 5 (sesuai tampilan situs).
        Paginator::useBootstrapFive();

        // Bar kategori di header tampil di semua halaman.
        View::composer('layouts.app', function ($view) {
            try {
                $navCategories = Category::orderBy('id')->get();
            } catch (Throwable $e) {
                $navCategories = collect(); // tabel belum dimigrasi
            }

            $view->with('navCategories', $navCategories);
        });
    }
}
