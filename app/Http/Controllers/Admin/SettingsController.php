<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Audit;
use App\Support\SafeUrl;
use App\Support\Settings;
use App\Support\SettingsSchema;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Site identity, design and contact settings.
 *
 * @author abdullah
 */
class SettingsController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings', ['groups' => SettingsSchema::groups()]);
    }

    public function update(Request $request, Settings $store): RedirectResponse
    {
        $fields = SettingsSchema::fields();
        $rules = [];
        foreach ($fields as $key => $field) {
            $rules[$key] = match ($field[0]) {
                'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
                'select' => ['required', Rule::in(array_keys($field[3]))],
                'number' => ['required', 'integer', 'between:0,32'],
                'url' => ['nullable', 'string', 'max:500', fn ($a, $v, $fail) => SafeUrl::link($v) === '' ? $fail('رابط غير مسموح.') : null],
                'image' => ['nullable', 'string', 'max:500', fn ($a, $v, $fail) => SafeUrl::image($v) === '' ? $fail('رابط الصورة يجب أن يبدأ بـ https:// أو /') : null],
                'textarea' => ['nullable', 'string', 'max:3000'],
                default => ['nullable', 'string', 'max:500'],
            };
        }
        $data = $request->validate($rules, [], array_map(fn ($f) => $f[1], $fields));

        $store->put(array_map(fn ($v) => (string) $v, $data));
        Audit::log('settings.updated');

        return back()->with('status', 'تم حفظ الإعدادات.');
    }
}
