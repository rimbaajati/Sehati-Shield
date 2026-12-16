<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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
        $this->configureDefaults();
        $this->configureRateLimiting();
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): Password => Password::min(8));
    }

    protected function configureRateLimiting(): void
    {
        $byUserOrIp = fn (Request $request): string => $request->user()?->id !== null
            ? 'user:'.$request->user()->id
            : 'ip:'.$request->ip();

        RateLimiter::for('assessment-autosave', fn (Request $request): Limit => Limit::perMinute(120)->by($byUserOrIp($request)));

        RateLimiter::for('module-position', fn (Request $request): Limit => Limit::perMinute(120)->by($byUserOrIp($request)));

        RateLimiter::for('module-quiz-submit', fn (Request $request): Limit => Limit::perMinute(20)->by($byUserOrIp($request)));

        RateLimiter::for('tts-fill', fn (Request $request): Limit => Limit::perMinute(120)->by($byUserOrIp($request)));

        RateLimiter::for('tts-action', fn (Request $request): Limit => Limit::perMinute(60)->by($byUserOrIp($request)));
    }
}
