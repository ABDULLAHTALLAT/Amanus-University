<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Picks the display language: Arabic (default) or English, remembered in the session.
 * The dashboards (/admin) stay Arabic because they edit the original Arabic content.
 *
 * @author abdullah
 */
class SetLocale
{
    public const SUPPORTED = ['ar', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale', 'ar');
        app()->setLocale($request->is('admin', 'admin/*') || ! in_array($locale, self::SUPPORTED, true) ? 'ar' : $locale);

        return $next($request);
    }
}
