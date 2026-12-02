<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\Page;
use App\Models\PageRevision;
use App\Support\Audit;
use App\Support\Blocks\BlockSanitizer;
use App\Support\Blocks\WidgetRegistry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Visual builder endpoints: preview, draft, publish and restore.
 *
 * @author abdullah
 */
class BuilderController extends Controller
{
    private const KEPT_REVISIONS = 20;

    public function __construct(private readonly BlockSanitizer $sanitizer) {}

    public function edit(Page $page): View
    {
        return view('admin.builder.edit', [
            'page' => $page,
            'revisions' => $page->revisions()->with('user')->limit(self::KEPT_REVISIONS)->get(),
            'config' => [
                'widgets' => WidgetRegistry::widgets(),
                'section' => WidgetRegistry::sectionFields(),
                'blocks' => $page->draft_blocks ?? [],
                'media' => Media::query()->where('mime', 'like', 'image/%')->latest('id')->limit(60)->get()->map->url(),
                'urls' => [
                    'render' => route('admin.builder.render', $page),
                    'save' => route('admin.builder.save', $page),
                    'publish' => route('admin.builder.publish', $page),
                    'upload' => route('admin.media.store'),
                ],
            ],
        ]);
    }

    /** Empty document that hosts the live preview inside the editor. */
    public function canvas(Page $page): View
    {
        return view('admin.builder.canvas', ['page' => $page]);
    }

    public function render(Request $request, Page $page): JsonResponse
    {
        $sections = $this->input($request);

        return response()->json([
            'blocks' => $sections,
            'html' => view('blocks.sections', ['sections' => $sections, 'editing' => true])->render(),
        ]);
    }

    public function save(Request $request, Page $page): JsonResponse
    {
        $page->forceFill(['draft_blocks' => $this->input($request)])->save();

        return response()->json(['message' => 'تم حفظ المسودة']);
    }

    /** Copies the draft to the live page and stores a revision. */

    public function publish(Request $request, Page $page): JsonResponse
    {
        $blocks = $this->input($request);
        $page->forceFill(['draft_blocks' => $blocks, 'published_blocks' => $blocks, 'published_at' => now()])->save();

        PageRevision::query()->create(['page_id' => $page->id, 'user_id' => $request->user()->id, 'blocks' => $blocks]);
        // Keep only the newest revisions to bound storage.
        $keep = $page->revisions()->limit(self::KEPT_REVISIONS)->pluck('id');
        PageRevision::query()->where('page_id', $page->id)->whereNotIn('id', $keep)->delete();
        Audit::log('pages.published', $page->slug);

        return response()->json(['message' => 'تم النشر']);
    }

    /** Brings an old revision back as a draft; it is not live until published. */

    public function restore(Page $page, PageRevision $revision): RedirectResponse
    {
        abort_unless($revision->page_id === $page->id, 404);
        $page->forceFill(['draft_blocks' => $this->sanitizer->sanitize($revision->blocks)])->save();

        return redirect()->route('admin.builder.edit', $page)->with('status', 'تمت استعادة النسخة كمسودة. اضغط نشر لاعتمادها.');
    }

    /** Reads the raw JSON body so trimming middleware cannot alter content. */

    private function input(Request $request): array
    {
        $request->validate(['blocks' => ['present', 'array', 'max:60']]);

        // Read the raw JSON so that string trimming middleware does not alter content.
        return $this->sanitizer->sanitize(json_decode($request->getContent(), true)['blocks'] ?? []);
    }
}
