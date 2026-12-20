<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Support\Icon;
use App\Support\ProjectText;
use App\Support\Screenshots;
use App\Support\Summary;
use App\Support\Themes;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class SupportTest extends TestCase
{
    #[Test]
    public function tagsAreSortedAndBlanksDropped(): void
    {
        self::assertSame(['Alpine', 'Laravel', 'Tailwind'], ProjectText::tags(['Tailwind', '', 'Alpine', null, 'Laravel']));
        self::assertSame(['3D', 'Canvas', 'three.js'], ProjectText::tags(['three.js', 'Canvas', '3D']));
        self::assertSame([], ProjectText::tags(null));
    }

    #[Test]
    public function toolsKeepTheirOrder(): void
    {
        self::assertSame('Tailwind, Laravel', ProjectText::tools(['Tailwind', '', null, 'Laravel']));
        self::assertSame('', ProjectText::tools(null));
    }

    #[Test]
    public function eraIsAHeadline(): void
    {
        self::assertSame('Agentic', ProjectText::era('  agentic '));
        self::assertSame('', ProjectText::era(null));
    }

    #[Test]
    public function summaryIsMarkdownAsPlainText(): void
    {
        self::assertSame('Short summary with a link.', ProjectText::summary('  Short  *summary* with [a link](https://example.com).  '));
        self::assertSame('Short summary.', ProjectText::summary('  <p>Short  summary.</p>  '));
    }

    #[Test]
    public function yearComesFromATimestampOrADateString(): void
    {
        self::assertSame('2026', ProjectText::year(1796947200));
        self::assertSame('2024', ProjectText::year('2024-03-01'));
        self::assertNull(ProjectText::year(null));
        self::assertNull(ProjectText::year('not a date'));
    }

    #[Test]
    public function screenshotsNeedAnImage(): void
    {
        self::assertSame([
            ['image' => '/img/projects/example/home.webp', 'alt' => 'Home screen', 'caption' => 'Homepage'],
            ['image' => '/img/projects/example/detail.webp', 'alt' => '', 'caption' => ''],
        ], Screenshots::normalise([
            ['image' => '/img/projects/example/home.webp', 'alt' => 'Home screen', 'caption' => 'Homepage'],
            ['image' => '', 'alt' => 'Missing image', 'caption' => 'Skipped'],
            ['image' => '/img/projects/example/detail.webp'],
        ]));
    }

    #[Test]
    public function summaryIsCutToLength(): void
    {
        self::assertSame('abcde…', Summary::fromHtml('<p>abcdefghij</p>', 5));
    }

    #[Test]
    public function themeConfigHasTheDefaultAndEachColourScheme(): void
    {
        $config = Themes::config();

        self::assertSame('neon-icecream', $config['defaultTheme']);
        self::assertArrayHasKey(Themes::DEFAULT, Themes::ALL);
        self::assertSame(array_keys(Themes::ALL), array_keys($config['themes']));
        self::assertSame(['label' => 'Minty Fresh', 'colorScheme' => 'light', 'themeColor' => '#4fc4cf'], $config['themes']['minty-fresh']);
    }

    #[Test]
    public function iconIsInlinedWithTheHugeiconAttributes(): void
    {
        self::assertStringStartsWith('<svg width="26" height="26" class="icon hugeicon" xmlns="http://www.w3.org/2000/svg"', Icon::svg('three-d-view'));
    }

    #[Test]
    public function prefixedIconFails(): void
    {
        $this->expectException(RuntimeException::class);

        Icon::svg('huge-three-d-view');
    }
}
