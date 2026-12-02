<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Support\Audit;
use App\Support\Totp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Two-factor setup, challenge and recovery codes.
 *
 * @author abdullah
 */
class TwoFactorController extends Controller
{
    public function challenge(Request $request): View|RedirectResponse
    {
        return $request->user()->hasTwoFactor() ? view('auth.two-factor') : redirect()->route('dashboard');
    }

    /** Accepts an authenticator code or a one-time recovery code. */

    public function verify(Request $request): RedirectResponse
    {
        $request->validate(['code' => ['required', 'string', 'max:40']]);
        $user = $request->user();
        abort_unless($user->hasTwoFactor(), 403);
        $code = trim((string) $request->input('code'));

        // Remember the accepted time step so the same code cannot be used twice.
        $step = Totp::verify($user->two_factor_secret, $code, $user->two_factor_last_step);
        if ($step !== null) {
            $user->forceFill(['two_factor_last_step' => $step])->save();
        } elseif (! $this->useRecoveryCode($user, $code)) {
            Audit::log('auth.two_factor_failed');

            throw ValidationException::withMessages(['code' => 'الرمز غير صحيح.']);
        }

        $request->session()->regenerate();
        $request->session()->put('two_factor_passed', $user->id);

        return redirect()->intended(route('dashboard'));
    }

    public function enable(Request $request): RedirectResponse
    {
        $request->validate(['current_password' => ['required', 'current_password']]);
        abort_if($request->user()->hasTwoFactor(), 409);
        $request->user()->forceFill(['two_factor_secret' => Totp::generateSecret()])->save();

        return redirect()->route('account')->with('status', 'أضف المفتاح إلى تطبيق المصادقة ثم أدخل الرمز للتأكيد.');
    }

    /** Activates two-factor after the user proves the app works, then issues recovery codes. */

    public function confirm(Request $request): RedirectResponse
    {
        $request->validate(['code' => ['required', 'digits:6']]);
        $user = $request->user();
        $step = $user->two_factor_secret ? Totp::verify($user->two_factor_secret, (string) $request->input('code')) : null;

        if ($step === null || $user->hasTwoFactor()) {
            throw ValidationException::withMessages(['code' => 'الرمز غير صحيح.']);
        }

        // Eight single-use recovery codes; only their hashes are stored.
        $codes = array_map(fn () => Str::lower(Str::random(5).'-'.Str::random(5)), range(1, 8));
        $user->forceFill([
            'two_factor_recovery_codes' => array_map(Hash::make(...), $codes),
            'two_factor_confirmed_at' => now(),
            'two_factor_last_step' => $step,
        ])->save();
        $request->session()->put('two_factor_passed', $user->id);
        Audit::log('auth.two_factor_enabled');

        return redirect()->route('account')->with('status', 'تم تفعيل التحقق بخطوتين.')->with('recovery_codes', $codes);
    }

    public function disable(Request $request): RedirectResponse
    {
        $request->validate(['current_password' => ['required', 'current_password']]);
        $user = $request->user();
        abort_if($user->hasTwoFactor() && $request->session()->get('two_factor_passed') !== $user->id, 403);

        $user->forceFill([
            'two_factor_secret' => null, 'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null, 'two_factor_last_step' => null,
        ])->save();
        Audit::log('auth.two_factor_disabled');

        return redirect()->route('account')->with('status', 'تم إيقاف التحقق بخطوتين.');
    }

    private function useRecoveryCode($user, string $code): bool
    {
        $codes = $user->two_factor_recovery_codes ?? [];
        foreach ($codes as $index => $hash) {
            if (Hash::check(Str::lower($code), $hash)) {
                unset($codes[$index]);
                $user->forceFill(['two_factor_recovery_codes' => array_values($codes)])->save();
                Audit::log('auth.recovery_code_used');

                return true;
            }
        }

        return false;
    }
}
