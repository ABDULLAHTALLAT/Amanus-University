<?php

namespace App\Http\Controllers;

use App\Support\Audit;
use App\Support\Totp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Own account page: password change and two-factor status.
 *
 * @author abdullah
 */
class AccountController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();
        $pending = $user->two_factor_secret && ! $user->hasTwoFactor();

        return view('account', [
            'user' => $user,
            'pendingSecret' => $pending ? $user->two_factor_secret : null,
            'otpUri' => $pending ? Totp::uri($user->two_factor_secret, $user->email, $this->issuer()) : null,
        ]);
    }

    /** Changes the password and renews the session. */

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'different:current_password', Password::defaults()],
        ]);

        $user = $request->user();
        $user->password = $data['password'];
        $user->forceFill(['must_change_password' => false])->save();
        $request->session()->regenerate();
        Audit::log('auth.password_changed');

        return redirect()->route('account')->with('status', 'تم تغيير كلمة المرور.');
    }

    private function issuer(): string
    {
        return (string) config('app.name');
    }
}
