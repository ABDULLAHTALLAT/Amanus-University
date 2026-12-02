<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Support\Audit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Page list, settings, home page choice and publishing state.
 *
 * @author abdullah
 */
class PageController extends Controller
{
    public function index(): View
    {
        return view('admin.pages.index', ['pages' => Page::query()->orderByDesc('is_home')->orderBy('title')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $page = new Page($this->validated($request));
        $page->forceFill(['draft_blocks' => []])->save();
        Audit::log('pages.created', $page->slug);

        return redirect()->route('admin.builder.edit', $page);
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $page->update($this->validated($request, $page));
        Audit::log('pages.updated', $page->slug);

        return back()->with('status', 'تم حفظ إعدادات الصفحة.');
    }

    public function makeHome(Page $page): RedirectResponse
    {
        if ($page->published_at === null) {
            return back()->with('warning', 'انشر الصفحة أولاً.');
        }
        DB::transaction(function () use ($page) {
            Page::query()->where('is_home', true)->update(['is_home' => false]);
            $page->forceFill(['is_home' => true])->save();
        });
        Audit::log('pages.home_changed', $page->slug);

        return back()->with('status', 'تم تعيين الصفحة الرئيسية.');
    }

    public function unpublish(Page $page): RedirectResponse
    {
        if ($page->is_home) {
            return back()->with('warning', 'لا يمكن إلغاء نشر الصفحة الرئيسية.');
        }
        $page->forceFill(['published_at' => null, 'published_blocks' => null])->save();
        Audit::log('pages.unpublished', $page->slug);

        return back()->with('status', 'تم إلغاء النشر.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        if ($page->is_home) {
            return back()->with('warning', 'لا يمكن حذف الصفحة الرئيسية.');
        }
        $page->delete();
        Audit::log('pages.deleted', $page->slug);

        return back()->with('status', 'تم حذف الصفحة.');
    }

    private function validated(Request $request, ?Page $page = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'max:190', 'regex:/^[\p{L}\p{N}-]+$/u', Rule::unique('pages', 'slug')->ignore($page)],
            'meta_description' => ['nullable', 'string', 'max:300'],
        ]);
    }
}
