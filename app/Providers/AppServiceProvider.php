<?php

namespace App\Providers;

use App\Services\SettingsStore;
use Carbon\CarbonImmutable;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Cache pengaturan per-permintaan; otomatis di-reset tiap request/tes.
        $this->app->scoped(SettingsStore::class);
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

        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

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

        // Panel admin: membatasi penyalahgunaan bila sesi admin dibajak.
        RateLimiter::for('admin-export', fn (Request $request): Limit => Limit::perMinute(10)->by($byUserOrIp($request)));

        RateLimiter::for('admin-password-reset', fn (Request $request): Limit => Limit::perMinute(10)->by($byUserOrIp($request)));
    }
}
