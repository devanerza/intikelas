<?php

namespace App\Providers;

use App\Models\AcademicPeriod;
use App\Models\CourseClass;
use Illuminate\Support\Facades\Gate;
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
     */
    public function boot(): void
    {
        Gate::before(fn ($user) => $user->hasRole('admin') ? true : null);

        View::composer(['layouts._sidebar', 'layouts._mobile-header'], function ($view) {
            $user = auth()->user();

            $classes = match (true) {
                $user?->hasRole('admin') => CourseClass::query(),
                $user?->can('attendance.manage') => CourseClass::where('lecturer_id', $user->id),
                default => $user ? $user->classes() : null,
            };

            $view->with([
                'activePeriod' => AcademicPeriod::where('is_active', true)->first(),
                'sidebarClasses' => $classes?->with('course')->latest()->get() ?? collect(),
            ]);
        });
    }
}
