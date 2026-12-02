<?php

/*
 * Route definitions: web.
 *
 * @author abdullah
 */
use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\Student\PortalController;
use Illuminate\Support\Facades\Route;

// Public website
Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/p/{slug}', 'page')->name('page');
    Route::get('/programs', 'programs')->name('programs');
    Route::get('/programs/{slug}', 'program')->name('program');
    Route::get('/news', 'news')->name('news');
    Route::get('/news/{slug}', 'post')->name('post');
    Route::get('/plans', 'documents')->defaults('type', 'plan')->name('plans');
    Route::get('/schedules', 'documents')->defaults('type', 'schedule')->name('schedules');
    Route::get('/calendar', 'documents')->defaults('type', 'calendar')->name('calendar');
});

// Language switch: remembers the choice in the session, then returns to the previous page.
Route::get('/lang/{locale}', function (string $locale) {
    abort_unless(in_array($locale, \App\Http\Middleware\SetLocale::SUPPORTED, true), 404);
    session(['locale' => $locale]);

    return redirect()->back(fallback: '/');
})->name('lang');

// Authentication. Accounts are created by the administration only (no public sign-up).
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login');
});

Route::middleware(['auth', 'active', 'auth.session'])->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/two-factor', [TwoFactorController::class, 'challenge'])->name('two-factor.challenge');
    Route::post('/two-factor', [TwoFactorController::class, 'verify'])->middleware('throttle:two-factor');

    Route::middleware('two-factor')->group(function () {
        Route::get('/account', [AccountController::class, 'show'])->name('account');
        Route::middleware('throttle:sensitive')->group(function () {
            Route::put('/account/password', [AccountController::class, 'updatePassword'])->name('account.password');
            Route::post('/account/two-factor', [TwoFactorController::class, 'enable'])->name('two-factor.enable');
            Route::post('/account/two-factor/confirm', [TwoFactorController::class, 'confirm'])->name('two-factor.confirm');
            Route::delete('/account/two-factor', [TwoFactorController::class, 'disable'])->name('two-factor.disable');
        });

        Route::middleware('password.changed')->group(function () {
            Route::get('/dashboard', fn () => redirect()->route(auth()->user()->isStaff() ? 'admin.dashboard' : 'portal.dashboard'))->name('dashboard');

            // Student portal
            Route::middleware('role:student')->prefix('portal')->name('portal.')->controller(PortalController::class)->group(function () {
                Route::get('/', 'dashboard')->name('dashboard');
                Route::get('/grades', 'results')->name('grades');
                Route::get('/transcript', 'transcript')->name('transcript');
                Route::get('/payments', 'payments')->name('payments');
                Route::get('/documents', 'documents')->name('documents');
            });

            // Administration (editors are limited to content)
            Route::middleware('role:admin,editor')->prefix('admin')->name('admin.')->group(function () {
                Route::get('/', Admin\DashboardController::class)->name('dashboard');

                Route::get('/pages', [Admin\PageController::class, 'index'])->name('pages.index');
                Route::post('/pages', [Admin\PageController::class, 'store'])->name('pages.store');
                Route::put('/pages/{page}', [Admin\PageController::class, 'update'])->name('pages.update');
                Route::post('/pages/{page}/home', [Admin\PageController::class, 'makeHome'])->name('pages.home');
                Route::post('/pages/{page}/unpublish', [Admin\PageController::class, 'unpublish'])->name('pages.unpublish');
                Route::delete('/pages/{page}', [Admin\PageController::class, 'destroy'])->name('pages.destroy');

                Route::controller(Admin\BuilderController::class)->prefix('pages/{page}')->name('builder.')->group(function () {
                    Route::get('/builder', 'edit')->name('edit');
                    Route::get('/canvas', 'canvas')->name('canvas');
                    Route::post('/render', 'render')->name('render');
                    Route::put('/draft', 'save')->name('save');
                    Route::post('/publish', 'publish')->name('publish');
                    Route::post('/revisions/{revision}', 'restore')->name('restore');
                });

                Route::get('/media', [Admin\MediaController::class, 'index'])->name('media.index');
                Route::post('/media', [Admin\MediaController::class, 'store'])->name('media.store');
                Route::delete('/media/{media}', [Admin\MediaController::class, 'destroy'])->name('media.destroy');

                Route::middleware('role:admin')->group(function () {
                    Route::get('/settings', [Admin\SettingsController::class, 'edit'])->name('settings.edit');
                    Route::put('/settings', [Admin\SettingsController::class, 'update'])->name('settings.update');
                    Route::get('/activity', Admin\ActivityController::class)->name('activity');
                });

                Route::controller(Admin\ResourceController::class)->prefix('r/{resource}')->name('resources.')->whereNumber('id')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/create', 'create')->name('create');
                    Route::post('/', 'store')->name('store');
                    Route::get('/{id}/edit', 'edit')->name('edit');
                    Route::put('/{id}', 'update')->name('update');
                    Route::delete('/{id}', 'destroy')->name('destroy');
                });
            });
        });
    });
});
