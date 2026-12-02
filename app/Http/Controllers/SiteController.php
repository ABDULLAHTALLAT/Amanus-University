<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Page;
use App\Models\Post;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Public website pages.
 *
 * @author abdullah
 */
class SiteController extends Controller
{
    /** Renders the published home page. */
    public function home(): View
    {
        $page = Page::query()->where('is_home', true)->whereNotNull('published_at')->firstOrFail();

        return view('site.page', ['page' => $page, 'sections' => $page->published_blocks ?? []]);
    }

    public function page(string $slug): View
    {
        $page = Page::query()->where('slug', $slug)->whereNotNull('published_at')->firstOrFail();

        return view('site.page', ['page' => $page, 'sections' => $page->published_blocks ?? []]);
    }

    public function programs(): View
    {
        return view('site.programs', ['programs' => Program::query()->active()->get()->groupBy('type')]);
    }

    public function program(string $slug): View
    {
        $program = Program::query()->where('slug', $slug)->where('is_active', true)
            ->with(['courses', 'facultyMembers', 'documents'])->firstOrFail();

        return view('site.program', ['program' => $program]);
    }

    public function news(Request $request): View
    {
        $category = $request->string('category')->limit(60, '')->toString();

        return view('site.news', [
            'category' => $category,
            'categories' => Post::query()->where('is_published', true)->distinct()->pluck('category'),
            'posts' => Post::query()->published()
                ->when($category !== '', fn ($q) => $q->where('category', $category))
                ->paginate(9)->withQueryString(),
        ]);
    }

    public function post(string $slug): View
    {
        return view('site.post', ['post' => Post::query()->published()->where('slug', $slug)->firstOrFail()]);
    }

    /** Lists plans, schedules or calendar files. */

    public function documents(string $type): View
    {
        $titles = ['plan' => 'الخطط الدرسية', 'schedule' => 'الجداول الدراسية', 'calendar' => 'التقويم الجامعي'];

        return view('site.documents', [
            'title' => $titles[$type],
            'documents' => Document::query()->where('type', $type)->with('program')
                ->orderByDesc('academic_year')->orderBy('semester')->orderBy('program_id')->get(),
        ]);
    }
}
