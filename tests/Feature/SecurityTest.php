<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\Program;
use App\Models\User;
use App\Support\Totp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * SecurityTest.
 *
 * @author abdullah
 */
class SecurityTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_guests_are_sent_to_login(): void
    {
        foreach (['/admin', '/portal', '/account', '/admin/r/students'] as $path) {
            $this->get($path)->assertRedirect('/login');
        }
    }

    public function test_login_works_and_failures_are_logged(): void
    {
        $user = $this->makeUser();

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertDatabaseHas('activity_logs', ['action' => 'auth.failed']);

        $this->post('/login', ['email' => $user->email, 'password' => self::PASSWORD])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_inactive_accounts_cannot_sign_in(): void
    {
        $user = $this->makeUser(User::STUDENT, ['is_active' => false]);

        $this->post('/login', ['email' => $user->email, 'password' => self::PASSWORD])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'someone@example.com', 'password' => 'wrong']);
        }

        $this->post('/login', ['email' => 'someone@example.com', 'password' => 'wrong'])->assertStatus(429);
    }

    public function test_students_cannot_open_the_admin_area(): void
    {
        $this->actingAs($this->makeUser());

        $this->get('/admin')->assertForbidden();
        $this->get('/admin/r/students')->assertForbidden();
        $this->put('/admin/settings', [])->assertForbidden();
    }

    public function test_editors_are_limited_to_content(): void
    {
        $this->actingAs($this->makeUser(User::EDITOR));

        $this->get('/admin/r/posts')->assertOk();
        foreach (['/admin/r/students', '/admin/r/staff', '/admin/r/enrollments', '/admin/r/payments', '/admin/settings', '/admin/activity'] as $path) {
            $this->get($path)->assertForbidden();
        }
    }

    public function test_temporary_password_must_be_changed(): void
    {
        $this->actingAs($this->makeUser(User::STUDENT, ['must_change_password' => true]));

        $this->get('/portal')->assertRedirect('/account');
        $this->put('/account/password', [
            'current_password' => self::PASSWORD, 'password' => 'Brand-New-Pass-7!', 'password_confirmation' => 'Brand-New-Pass-7!',
        ])->assertSessionHasNoErrors();
        $this->get('/portal')->assertOk();
    }

    public function test_two_factor_is_enforced_after_login(): void
    {
        $secret = Totp::generateSecret();
        $user = $this->makeUser(User::ADMIN, ['two_factor_secret' => $secret, 'two_factor_confirmed_at' => now()]);
        $this->actingAs($user);

        $this->get('/admin')->assertRedirect('/two-factor');
        $this->post('/two-factor', ['code' => '000000x'])->assertSessionHasErrors('code');
        $this->post('/two-factor', ['code' => Totp::code($secret, intdiv(time(), 30))])->assertRedirect();
        $this->get('/admin')->assertOk();
    }

    public function test_a_student_only_sees_their_own_published_grades(): void
    {
        $mine = $this->makeUser();
        $other = $this->makeUser();
        $courses = Program::query()->where('slug', 'college-nursing')->firstOrFail()->courses->take(3)->values();
        $row = fn (User $u, int $i, bool $published) => Enrollment::query()->create([
            'user_id' => $u->id, 'course_id' => $courses[$i]->id, 'academic_year' => '2025-2026', 'semester' => 1,
            'practical_mark' => 30, 'theory_mark' => 40, 'is_published' => $published,
        ]);
        $row($mine, 0, true);
        $row($mine, 1, false);
        $row($other, 2, true);

        $this->actingAs($mine)->get('/portal/grades')
            ->assertOk()
            ->assertSee($courses[0]->name)
            ->assertDontSee($courses[1]->name)
            ->assertDontSee($courses[2]->name);
    }

    public function test_dangerous_uploads_are_rejected(): void
    {
        Storage::fake('public');
        $this->actingAs($this->makeUser(User::ADMIN));

        foreach (['shell.php' => 'application/x-php', 'x.svg' => 'image/svg+xml', 'page.html' => 'text/html'] as $name => $mime) {
            $this->post('/admin/media', ['file' => UploadedFile::fake()->create($name, 4, $mime)])->assertSessionHasErrors('file');
        }
        $this->assertDatabaseCount('media', 0);
    }
}
