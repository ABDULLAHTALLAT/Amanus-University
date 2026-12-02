<?php

namespace Tests\Feature;

use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * PublicSiteTest.
 *
 * @author abdullah
 */
class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_every_public_page_renders(): void
    {
        $paths = ['/', '/p/about', '/programs', '/news', '/news?category=محاضرات', '/news/english-lecture', '/plans', '/schedules', '/calendar', '/login'];
        foreach (Program::query()->pluck('slug') as $slug) {
            $paths[] = '/programs/'.$slug;
        }

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_home_page_shows_seeded_content(): void
    {
        $this->get('/')->assertSee('معاً نحو التميز والنجاح')->assertSee('كلية القبالة')->assertSee('معهد البصريات');
    }

    public function test_security_headers_are_sent_and_there_is_no_inline_script(): void
    {
        $response = $this->get('/');

        $response->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $this->assertStringContainsString("script-src 'self';", $response->headers->get('Content-Security-Policy'));
        $this->assertDoesNotMatchRegularExpression('/<script(?![^>]*\ssrc=)[^>]*>/i', $response->getContent());
    }

    public function test_unknown_pages_return_404(): void
    {
        $this->get('/p/missing')->assertNotFound();
        $this->get('/programs/missing')->assertNotFound();
    }
}
