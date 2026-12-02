<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Page;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Program;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Administration overview figures.
 *
 * @author abdullah
 */
class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $isAdmin = $request->user()->isAdmin();

        $stats = ['الأفرع الدراسية' => Program::query()->count(), 'المنشورات' => Post::query()->count(), 'الصفحات' => Page::query()->count()];
        if ($isAdmin) {
            $stats = ['الطلاب' => User::query()->where('role', User::STUDENT)->count()] + $stats
                + ['دفعات غير مسددة' => Payment::query()->whereNull('paid_at')->count()];
        }

        return view('admin.dashboard', [
            'stats' => $stats,
            'byProgram' => $isAdmin ? Program::query()->orderBy('sort_order')->get()->map(fn ($p) => [
                'name' => $p->name, 'count' => User::query()->where('program_id', $p->id)->count(),
            ]) : collect(),
            'logs' => $isAdmin ? ActivityLog::query()->with('user')->latest('id')->limit(8)->get() : collect(),
        ]);
    }
}
