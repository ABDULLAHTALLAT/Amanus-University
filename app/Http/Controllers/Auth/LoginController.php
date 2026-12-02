<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Support\Audit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Sign in and sign out.
 *
 * @author abdullah
 */
class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    /** Checks credentials; every failure gives the same message so accounts cannot be enumerated. */

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        // One message for every failure, so accounts cannot be enumerated.
        if (! Auth::attempt($credentials + ['is_active' => true])) {
            Audit::log('auth.failed', $credentials['email']);

            throw ValidationException::withMessages(['email' => 'بيانات الدخول غير صحيحة.']);
        }

        // A fresh session id on login prevents session fixation.
        $request->session()->regenerate();
        $request->session()->forget('two_factor_passed');

        $user = $request->user();
        $user->forceFill(['last_login_at' => now(), 'last_login_ip' => $request->ip()])->save();
        Audit::log('auth.login', $user->email);

        // Users with two-factor must pass the challenge before reaching protected pages.
        return $user->hasTwoFactor()
            ? redirect()->route('two-factor.challenge')
            : redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Audit::log('auth.logout');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
