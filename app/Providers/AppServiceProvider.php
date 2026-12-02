<?php

namespace App\Providers;

use App\Models\MenuItem;
use App\Models\Post;
use App\Models\Program;
use App\Support\Blocks\BlockSanitizer;
use App\Support\RichText;
use App\Support\Settings;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

/**
 * Application wiring: password policy, rate limiters, shared view data.
 *
 * @author abdullah
 */
class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(Settings::class);
        $this->app->bind(BlockSanitizer::class, fn () => new BlockSanitizer(RichText::clean(...)));
    }

    /** Registers password rules, rate limiters and view composers. */

    public function boot(): void
    {
        Model::preventSilentlyDiscardingAttributes(! $this->app->isProduction());

        Password::defaults(fn () => Password::min(10)->mixedCase()->numbers()->symbols());

        // Per account and address, plus a wider per-address ceiling against spraying.
        // Login: 5 tries per minute per account and address, plus a wider ceiling per address.
        RateLimiter::for('login', fn (Request $request) => [
            Limit::perMinute(5)->by(mb_strtolower((string) $request->input('email')).'|'.$request->ip()),
            Limit::perMinute(30)->by($request->ip()),
        ]);
        RateLimiter::for('two-factor', fn (Request $request) => Limit::perMinute(5)->by($request->user()?->id.'|'.$request->ip()));
        RateLimiter::for('sensitive', fn (Request $request) => Limit::perMinute(10)->by($request->user()?->id ?: $request->ip()));

        if ($this->app->isProduction() && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        Paginator::defaultView('partials.pagination');

        // Every view can read site options.
        View::composer('*', fn ($view) => $view->with('settings', app(Settings::class)));

        // Public header: top-level menu entries with their visible children.
        View::composer('partials.header', fn ($view) => $view->with('menu', MenuItem::query()
            ->whereNull('parent_id')->where('is_active', true)
            ->with('children')->orderBy('sort_order')->get()));

        // Ticker under the header: the latest posts feed the moving strip.
        View::composer('partials.ticker', fn ($view) => $view->with('tickerPosts', Post::query()->published()->limit(5)->get()));

        // Public footer: programme links and the latest posts.
        View::composer('partials.footer', fn ($view) => $view->with([
            'footerPrograms' => Program::query()->active()->get(),
            'footerPosts' => Post::query()->published()->limit(3)->get(),
        ]));
    }
}
