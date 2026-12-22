<?php

namespace App\Providers;

use App\Support\ResumeData;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Vite;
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
        Vite::createAssetPathsUsing(fn (string $path): string => '/'.ltrim($path, '/'));

        $portfolio = config('portfolio');

        View::share('portfolio', $portfolio);

        // Compute resume data when the view renders, so saved edits show at once.
        View::composer(
            ['resume.show', 'partials.resume-content', 'partials.resume-modal'],
            function ($view): void {
                $profile = ResumeData::portfolio();
                $view->with('resumeProfile', $profile);
                $view->with('resumeProjects', ResumeData::resumeProjects($profile));
            }
        );
    }
}
