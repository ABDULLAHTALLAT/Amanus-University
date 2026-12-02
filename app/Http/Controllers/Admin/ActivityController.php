<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\View\View;

/**
 * Audit log screen.
 *
 * @author abdullah
 */
class ActivityController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.activity', ['logs' => ActivityLog::query()->with('user')->latest('id')->paginate(40)]);
    }
}
