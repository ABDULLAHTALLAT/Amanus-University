<?php

namespace Database\Seeders;

use App\Models\Document;
use App\Models\FacultyMember;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Post;
use App\Models\Program;
use App\Support\Blocks\BlockSanitizer;
use Illuminate\Database\Seeder;

/** Safe to run repeatedly: existing records are never overwritten. */
/**
 * Loads university content. Safe to run repeatedly: existing records are never overwritten.
 *
 * @author abdullah
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->programs();
        $this->faculty();
        $this->posts();
        $this->pages();
        $this->menu();
        $this->documents();
        $this->translate();
    }

    /** Programmes and their courses. */

    private function programs(): void
    {
        $body = '<h3>نظام الدراسة</h3><ul><li>فصلان في كل عام، ومدة الفصل 14 أسبوعاً منها أسبوعان للامتحان العملي.</li><li>يلي كل فصل امتحان نظري نهائي.</li><li>الحد الأدنى للحضور 70% وحد النجاح 60%.</li><li>توزيع العلامة: 40 للعملي و60 للنظري.</li></ul>';

        foreach (require __DIR__.'/data/programs.php' as $index => $data) {
            // firstOrCreate keeps edits made in the dashboard when the seeder runs again.
            $program = Program::query()->firstOrCreate(
                ['slug' => $data['slug']],
                collect($data)->except(['slug', 'courses'])->all() + ['body' => $body, 'sort_order' => $index + 1],
            );

            foreach ($data['courses'] as $year => $semesters) {
                foreach ($semesters as $position => $list) {
                    foreach (explode('،', $list) as $name) {
                        $program->courses()->firstOrCreate(
                            ['name' => trim($name)],
                            ['study_year' => $year, 'semester' => $position + 1],
                        );
                    }
                }
            }
        }
    }

    /** Staff members linked to their programmes. */

    private function faculty(): void
    {
        $ids = Program::query()->pluck('id', 'slug');

        foreach (require __DIR__.'/data/faculty.php' as $index => [$name, $qualification, $slugs]) {
            $member = FacultyMember::query()->firstOrCreate(['name' => $name], ['qualification' => $qualification, 'sort_order' => $index + 1]);
            $member->programs()->syncWithoutDetaching($ids->only($slugs)->values()->all());
        }
    }

    private function posts(): void
    {
        foreach (require __DIR__.'/data/posts.php' as [$slug, $title, $category, $date, $excerpt, $image]) {
            Post::query()->firstOrCreate(['slug' => $slug], [
                'title' => $title, 'category' => $category, 'excerpt' => $excerpt,
                'body' => '<p>'.e($excerpt).'</p>', 'image' => $image ?: null,
                'published_at' => $date.' 09:00:00', 'is_published' => true,
            ]);
        }
    }

    private function pages(): void
    {
        $sanitizer = app(BlockSanitizer::class);

        foreach (require __DIR__.'/data/pages.php' as $data) {
            if (Page::query()->where('slug', $data['slug'])->exists()) {
                continue;
            }
            $blocks = $sanitizer->sanitize($data['blocks']);
            $page = new Page(['title' => $data['title'], 'slug' => $data['slug']]);
            $page->forceFill(['is_home' => $data['is_home'], 'draft_blocks' => $blocks, 'published_blocks' => $blocks, 'published_at' => now()])->save();
        }
    }

    /** Default navigation tree. */

    private function menu(): void
    {
        if (MenuItem::query()->exists()) {
            return;
        }
        $add = fn (string $label, string $url, int $order, ?int $parent = null) => MenuItem::query()->create([
            'label' => $label, 'url' => $url, 'sort_order' => $order, 'parent_id' => $parent,
        ]);

        $add('الصفحة الرئيسية', '/', 1);
        foreach (['college' => ['الكليات', 2], 'institute' => ['المعاهد', 3]] as $type => [$label, $order]) {
            $parent = $add($label, '/programs', $order);
            foreach (Program::query()->where('type', $type)->orderBy('sort_order')->get() as $i => $program) {
                $add($program->name, '/programs/'.$program->slug, $i + 1, $parent->id);
            }
        }
        $services = $add('الخدمات الطلابية', '#', 4);
        $add('الخطط الدرسية', '/plans', 1, $services->id);
        $add('الجداول الدراسية', '/schedules', 2, $services->id);
        $add('التقويم الجامعي', '/calendar', 3, $services->id);
        $add('الأخبار', '/news', 5);
        $add('عن الجامعة', '/p/about', 6);
    }

    /** Placeholders without files; the real PDFs are uploaded from the dashboard. */
    private function documents(): void
    {
        foreach (Program::query()->get() as $program) {
            Document::query()->firstOrCreate(['type' => 'plan', 'program_id' => $program->id], ['title' => 'الخطة الدرسية – '.$program->name]);
        }
        foreach (['schedule' => 'الجدول الدراسي', 'calendar' => 'التقويم الجامعي'] as $type => $label) {
            foreach ([1 => 'الفصل الأول', 2 => 'الفصل الثاني'] as $semester => $name) {
                Document::query()->firstOrCreate(
                    ['type' => $type, 'academic_year' => '2025-2026', 'semester' => $semester],
                    ['title' => "$label – $name"],
                );
            }
        }
    }

    /**
     * Fills the English columns from data/english.php. Only empty columns are written, so
     * translations edited in the dashboard survive a re-run.
     */
    private function translate(): void
    {
        $en = require __DIR__.'/data/english.php';
        $fill = function ($model, array $values) {
            foreach ($values as $column => $value) {
                if (blank($model->getRawOriginal($column))) {
                    $model->forceFill([$column => $value]);
                }
            }
            $model->save();
        };

        foreach (Program::query()->get() as $program) {
            [$name, $summary] = $en['programs'][$program->slug] ?? [null, null];
            $name && $fill($program, ['name_en' => $name, 'summary_en' => $summary, 'body_en' => $en['program_body']]);
        }
        foreach (FacultyMember::query()->get() as $member) {
            [$name, $qualification] = $en['faculty'][$member->getRawOriginal('name')] ?? [null, null];
            $name && $fill($member, ['name_en' => $name, 'qualification_en' => $qualification]);
        }
        foreach (Post::query()->get() as $post) {
            [$title, $category, $excerpt] = $en['posts'][$post->slug] ?? [null, null, null];
            $title && $fill($post, ['title_en' => $title, 'category_en' => $category, 'excerpt_en' => $excerpt, 'body_en' => '<p>'.e($excerpt).'</p>']);
        }
        foreach (MenuItem::query()->get() as $item) {
            $label = $en['menu'][$item->getRawOriginal('label')] ?? null;
            $label && $fill($item, ['label_en' => $label]);
        }
        // Programme links in the menu reuse the programme's own English name.
        foreach (MenuItem::query()->whereNotNull('parent_id')->get() as $item) {
            $program = Program::query()->where('slug', basename($item->getRawOriginal('url')))->first();
            $program?->getRawOriginal('name_en') && $fill($item, ['label_en' => $program->getRawOriginal('name_en')]);
        }
        foreach (Document::query()->with('program')->get() as $document) {
            if ($document->program) {
                $fill($document, ['title_en' => 'Study Plan – '.$document->program->getRawOriginal('name_en')]);

                continue;
            }
            // "الجدول الدراسي – الفصل الأول" becomes "Class Schedule – First Semester".
            $fill($document, ['title_en' => strtr($document->getRawOriginal('title'), $en['documents'])]);
        }
        Page::query()->where('slug', 'home')->first()?->forceFill(['title_en' => 'Home'])->save();
        Page::query()->where('slug', 'about')->first()?->forceFill(['title_en' => 'About the university'])->save();
    }
}
