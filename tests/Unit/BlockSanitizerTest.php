<?php

namespace Tests\Unit;

use App\Support\Blocks\BlockSanitizer;
use App\Support\Blocks\Lines;
use App\Support\SafeUrl;
use PHPUnit\Framework\TestCase;

/**
 * BlockSanitizerTest.
 *
 * @author abdullah
 */
class BlockSanitizerTest extends TestCase
{
    private function sanitize(array $widgets, array $settings = []): array
    {
        $sanitizer = new BlockSanitizer(fn (string $html) => strip_tags($html, '<p>'));

        return $sanitizer->sanitize([['settings' => $settings, 'columns' => [$widgets]]]);
    }

    public function test_unknown_widgets_and_fields_are_dropped(): void
    {
        $result = $this->sanitize([
            ['type' => 'php', 'props' => []],
            ['type' => '../../etc/passwd', 'props' => []],
            ['type' => 'heading', 'props' => ['text' => 'Hi', 'onclick' => 'x()']],
        ]);

        $this->assertCount(1, $result[0]['columns'][0]);
        $this->assertArrayNotHasKey('onclick', $result[0]['columns'][0][0]['props']);
    }

    public function test_values_are_coerced_to_their_declared_type(): void
    {
        $result = $this->sanitize(
            [['id' => '"><script>', 'type' => 'heading', 'props' => ['level' => 'script', 'size' => 9999, 'color' => 'red;}body{display:none', 'text' => ['array']]]],
            ['background' => 'url(x)', 'padding' => -50],
        );
        $widget = $result[0]['columns'][0][0];

        $this->assertSame('h2', $widget['props']['level']);
        $this->assertSame(90, $widget['props']['size']);
        $this->assertSame('', $widget['props']['color']);
        $this->assertSame('عنوان جديد', $widget['props']['text']);
        $this->assertMatchesRegularExpression('/^[a-z0-9]{10}$/', $widget['id']);
        $this->assertSame('', $result[0]['settings']['background']);
        $this->assertSame(0, $result[0]['settings']['padding']);
    }

    public function test_dangerous_urls_are_removed(): void
    {
        foreach (['javascript:alert(1)', 'JaVaScRiPt:alert(1)', "java\nscript:alert(1)", 'data:text/html,x', '//evil.example', '/\\evil.example'] as $url) {
            $this->assertSame('', SafeUrl::link($url), $url);
        }
        foreach (['/programs', '#top', 'https://example.com', 'mailto:a@example.com', 'tel:+963947879558'] as $url) {
            $this->assertSame($url, SafeUrl::link($url));
        }
        $this->assertSame('', SafeUrl::image('http://example.com/a.png'));
        $this->assertSame('', SafeUrl::image('https://example.com/a.png");color:red'));
    }

    public function test_repeater_lines_are_parsed(): void
    {
        $this->assertSame([['a', 'b', ''], ['c', 'd', 'e|f']], Lines::parse("a | b\n\n c|d|e|f ", 3));
    }
}
