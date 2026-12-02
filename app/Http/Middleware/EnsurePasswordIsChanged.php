<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Forces replacing a temporary password before anything else.
 *
 * @author abdullah
 */
class EnsurePasswordIsChanged
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->must_change_password) {
            return redirect()->route('account')->with('warning', 'يجب تغيير كلمة المرور المؤقتة قبل المتابعة.');
        }

        return $next($request);
    }
}
