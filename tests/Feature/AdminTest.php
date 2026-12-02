<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Post;
use App\Models\Program;
use App\Models\User;
use App\Support\AdminResources;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * AdminTest.
 *
 * @author abdullah
 */
class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = $this->makeUser(User::ADMIN);
        $this->actingAs($this->admin);
    }

    public function test_every_admin_screen_renders(): void
    {
        $this->makeUser();
        $home = Page::query()->where('is_home', true)->firstOrFail();

        foreach (['/admin', '/admin/pages', '/admin/media', '/admin/settings', '/admin/activity', '/account', "/admin/pages/{$home->id}/builder", "/admin/pages/{$home->id}/canvas"] as $path) {
            $this->get($path)->assertOk();
        }
        foreach (AdminResources::keys() as $key) {
            $this->get("/admin/r/$key")->assertOk();
            $this->get("/admin/r/$key?q=a")->assertOk();
            $this->get("/admin/r/$key/create")->assertOk();
            $config = AdminResources::get($key);
            $query = $config['model']::query();
            foreach ($config['scope'] as $column => $value) {
                $query->whereIn($column, (array) $value);
            }
            if ($record = $query->first()) {
                $this->get("/admin/r/$key/{$record->id}/edit")->assertOk();
            }
        }
    }

    public function test_admin_creates_a_student_who_can_use_the_portal(): void
    {
        $this->post('/admin/r/students', [
            'name' => 'Sara', 'email' => 'sara@example.com', 'password' => 'Temp-Pass-123!', 'is_active' => '1',
            'student_number' => 'N-100', 'program_id' => Program::query()->value('id'), 'study_year' => 2,
        ])->assertSessionHasNoErrors()->assertRedirect('/admin/r/students');

        $student = User::query()->where('email', 'sara@example.com')->firstOrFail();
        $this->assertSame(User::STUDENT, $student->role);
        $this->assertTrue($student->must_change_password);

        $student->forceFill(['must_change_password' => false])->save();
        $this->actingAs($student);
        foreach (['/portal', '/portal/grades', '/portal/transcript', '/portal/payments', '/portal/documents', '/account'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_post_html_is_cleaned(): void
    {
        $this->post('/admin/r/posts', [
            'title' => 'خبر جديد', 'category' => 'إعلانات', 'published_at' => '2026-01-01', 'is_published' => '1',
            'body' => '<p onclick="x()">نص</p><script>alert(1)</script><a href="javascript:alert(1)">رابط</a>',
        ])->assertSessionHasNoErrors();

        $post = Post::query()->where('title', 'خبر جديد')->firstOrFail();
        $this->assertSame('خبر-جديد', $post->slug);
        $this->assertStringContainsString('نص', $post->body);
        foreach (['onclick', '<script', 'javascript:'] as $needle) {
            $this->assertStringNotContainsString($needle, $post->body);
        }
    }

    public function test_marks_above_the_limit_and_wrong_programme_are_rejected(): void
    {
        $student = $this->makeUser();
        $own = $student->program->courses()->first();
        $foreign = Program::query()->where('slug', 'institute-optics')->firstOrFail()->courses()->first();
        $data = ['user_id' => $student->id, 'course_id' => $own->id, 'academic_year' => '2025-2026', 'semester' => 1];

        $this->post('/admin/r/enrollments', $data + ['theory_mark' => 75])->assertSessionHasErrors('theory_mark');
        $this->post('/admin/r/enrollments', ['course_id' => $foreign->id] + $data)->assertSessionHasErrors('course_id');
        $this->post('/admin/r/enrollments', $data + ['theory_mark' => 50, 'practical_mark' => 30])->assertSessionHasNoErrors();
        $this->post('/admin/r/enrollments', $data)->assertSessionHasErrors('course_id');
    }

    public function test_admin_cannot_delete_or_demote_themselves(): void
    {
        $this->delete("/admin/r/staff/{$this->admin->id}");
        $this->assertModelExists($this->admin);

        $this->put("/admin/r/staff/{$this->admin->id}", [
            'name' => 'x', 'email' => $this->admin->email, 'is_active' => '1', 'role' => User::EDITOR,
        ])->assertSessionHasErrors('is_active');
        $this->assertSame(User::ADMIN, $this->admin->fresh()->role);
    }

    public function test_builder_saves_drafts_publishes_and_restores(): void
    {
        $page = Page::query()->where('is_home', true)->firstOrFail();
        $blocks = [['columns' => [[
            ['type' => 'heading', 'props' => ['text' => 'عنوان من المحرر']],
            ['type' => 'text', 'props' => ['html' => '<p>ok</p><img src=x onerror=alert(1)>']],
            ['type' => 'button', 'props' => ['label' => 'go', 'url' => 'javascript:alert(1)']],
        ]]]];

        $render = $this->postJson("/admin/pages/{$page->id}/render", ['blocks' => $blocks])->assertOk();
        $this->assertStringContainsString('data-widget', $render->json('html'));
        $this->assertStringNotContainsString('onerror', $render->json('html'));
        $this->assertStringNotContainsString('javascript:', $render->json('html'));

        $this->putJson("/admin/pages/{$page->id}/draft", ['blocks' => $blocks])->assertOk();
        $this->get('/')->assertDontSee('عنوان من المحرر');

        $this->postJson("/admin/pages/{$page->id}/publish", ['blocks' => $blocks])->assertOk();
        $this->get('/')->assertSee('عنوان من المحرر');

        $revision = $page->revisions()->firstOrFail();
        $this->post("/admin/pages/{$page->id}/revisions/{$revision->id}")->assertRedirect();
    }

    public function test_every_widget_renders_with_its_defaults(): void
    {
        $page = Page::query()->firstOrFail();
        $widgets = array_map(fn ($type) => ['type' => $type, 'props' => []], array_keys(\App\Support\Blocks\WidgetRegistry::widgets()));

        $this->postJson("/admin/pages/{$page->id}/publish", ['blocks' => [['columns' => [$widgets]]]])->assertOk();
        $this->get($page->fresh()->url())->assertOk();
    }

    public function test_settings_change_the_theme_and_reject_css_injection(): void
    {
        $values = array_map(fn ($field) => (string) $field[2], \App\Support\SettingsSchema::fields());

        $this->put('/admin/settings', ['color_primary' => '#123456', 'site_name' => 'اسم جديد'] + $values)->assertSessionHasNoErrors();
        $this->app->forgetScopedInstances();
        $this->get('/')->assertSee('--primary:#123456', false)->assertSee('اسم جديد');

        $this->put('/admin/settings', ['color_primary' => 'red;}</style>'] + $values)->assertSessionHasErrors('color_primary');
    }
}
