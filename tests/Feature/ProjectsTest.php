<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\View\Components\Icon;
use App\View\Components\Projects\Meta;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

final class ProjectsTest extends TestCase
{
    /** @return iterable<array{string, string, string, list<string>}> */
    public static function viewProvider(): iterable
    {
        return [
            ['about', 'About', 'https://about.trovster.com', ['One-Page', 'Profile', 'Tailwind']],
            ['bikes', 'MyBikes', 'https://bikes.trovster.com', ['Illustration', 'Interactive', 'LLM']],
            ['floorplan', 'Floorplan', 'https://floorplan.trovster.com', ['Interactive', 'JavaScript', 'LLM']],
            ['laceby', 'Laceby', 'https://laceby.trovster.com', ['3D', 'Interactive', 'LLM']],
            ['links', 'Links', 'https://links.trovster.com', ['One-Page', 'Social', 'Tailwind']],
            ['movie-marquee', 'Movie Marquee', 'https://movie-marquee.trovster.com', ['Interactive', 'Movies', 'SVG']],
            ['mulberries', 'The Mulberries', 'https://mulberries.trovster.com', ['3D', 'Interactive', 'LLM']],
            ['office', 'Office', 'https://office.trovster.com', ['3D', 'Interactive', 'LLM']],
            ['photos', 'Photos', 'https://photos.trovster.com', ['Photography', 'Tailwind']],
            ['projects', 'Projects', 'https://projects.trovster.com', ['Laravel', 'LLM', 'Themes']],
            ['street-view', 'Street View', 'https://street-view.trovster.com', ['Illustration', 'LLM', 'Weather']],
            ['timeline', 'Timeline', 'https://timeline.trovster.com', ['Content', 'Mastodon', 'Timeline']],
        ];
    }

    /** @return iterable<string, array{string, int, list<string>}> */
    public static function screenshotProvider(): iterable
    {
        yield 'office' => ['office', 5, []];

        yield 'movie marquee' => ['movie-marquee', 4, []];

        yield 'mulberries' => ['mulberries', 9, [
            '/img/projects/mulberries/mulberries-5-night.webp',
            '/img/projects/mulberries/mulberries-2-street.webp',
            '/img/projects/mulberries/mulberries-7-maple-walk.webp',
            '/img/projects/mulberries/mulberries-6-birds-eye.webp',
        ]];

        yield 'bikes' => ['bikes', 6, [
            '/img/projects/bikes/bikes-1.webp',
            '/img/projects/bikes/bikes-2-van-rysel.webp',
            '/img/projects/bikes/bikes-3-blank-ammo.webp',
            '/img/projects/bikes/bikes-4-charge-plug.webp',
            '/img/projects/bikes/bikes-5-collection.webp',
            '/img/projects/bikes/bikes-6-about.webp',
        ]];

        yield 'laceby' => ['laceby', 9, [
            '/img/projects/laceby/laceby-1.webp',
            '/img/projects/laceby/laceby-3-winter.webp',
            '/img/projects/laceby/laceby-7-school-library.webp',
            '/img/projects/laceby/laceby-2-church.webp',
            '/img/projects/laceby/laceby-8-mulberries.webp',
            '/img/projects/laceby/laceby-9-bmw-garage.webp',
            '/img/projects/laceby/laceby-4-sign.webp',
            '/img/projects/laceby/laceby-5-crest.webp',
            '/img/projects/laceby/laceby-6-notes.webp',
        ]];

        yield 'post-credits club' => ['post-credits-club', 12, [
            '/img/projects/post-credits-club/post-credits-club-2-archive.webp',
            '/img/projects/post-credits-club/post-credits-club-4-michael-caine.webp',
            '/img/projects/post-credits-club/post-credits-club-5-rsvp.webp',
            '/img/projects/post-credits-club/post-credits-club-3-calendar.webp',
            '/img/projects/post-credits-club/post-credits-club-6-organiser.webp',
            '/img/projects/post-credits-club/post-credits-club-7-colours.webp',
            '/img/projects/post-credits-club/post-credits-club-8-technicolor-pop.webp',
            '/img/projects/post-credits-club/post-credits-club-9-neon-marquee.webp',
            '/img/projects/post-credits-club/post-credits-club-10-usherette.webp',
            '/img/projects/post-credits-club/post-credits-club-11-mint-ticket.webp',
            '/img/projects/post-credits-club/post-credits-club-12-velvet-curtain.webp',
        ]];
    }

    /** @return list<string> The built project pages, by URL path. */
    private static function projects(): array
    {
        return array_map(
            static fn (string $page): string => basename(dirname($page)),
            glob(self::buildPath('*/index.html')) ?: []
        );
    }

    #[Test]
    public function indexListsTheProjectsSortedByTitle(): void
    {
        $html = self::page('/');

        preg_match_all('/<h2 class="project__title">([^<]+)<\/h2>/', $html, $matches);

        $titles = array_map(html_entity_decode(...), $matches[1]);
        $sorted = $titles;
        natcasesort($sorted);

        self::assertCount(27, $titles);
        self::assertSame(array_values($sorted), $titles);
        self::assertSame(27, substr_count($html, '<ul class="project__tags" aria-label="Project Tags">'));

        foreach (['About', 'MyBikes', 'Laceby', 'The Mulberries', 'Movie Marquee', 'Office', 'Post-Credits Club', 'Timeline'] as $title) {
            self::assertContains($title, $titles);
        }

        self::assertStringContainsString('Projects, <span>packages</span>, and experiments by <em>Trevor Morris</em>.', $html);
        self::assertStringContainsString('<title>Projects, packages, and experiments by Trevor Morris</title>', $html);
        self::assertStringContainsString('<meta property="og:title" content="Projects, packages, and experiments by Trevor Morris" />', $html);
        self::assertStringContainsString('<meta name="twitter:title" content="Projects, packages, and experiments by Trevor Morris" />', $html);
        self::assertStringContainsString('<meta property="og:image" content="https://projects.trovster.com/og-image.webp" />', $html);
        self::assertStringContainsString('<meta name="twitter:card" content="summary_large_image" />', $html);
        self::assertStringContainsString('<meta property="og:image:width" content="1200" />', $html);
        self::assertStringContainsString('<meta property="og:image:height" content="630" />', $html);
        self::assertStringContainsString('<link rel="me" href="https://mastodon.social/@trovster" />', $html);
        self::assertStringContainsString('<body id="projects" class="projects-layout">', $html);
        self::assertStringContainsString('class="projects__grid"', $html);
        self::assertStringContainsString('button--cta', $html);
        self::assertStringContainsString('<a href="https://projects.trovster.com/movie-marquee">', $html);
    }

    #[Test]
    public function indexCardsUseIconsWithoutScreenshotMedia(): void
    {
        $html = self::page('/');

        self::assertSame(27, substr_count($html, 'class="project__icon"'));
        self::assertStringNotContainsString('/img/projects/about/about-1.webp', $html);
        self::assertStringNotContainsString('project__screenshot-browser', $html);
    }

    #[Test]
    public function ogImages(): void
    {
        $images = glob(self::buildPath('{,*/}og-image.webp'), GLOB_BRACE) ?: [];

        self::assertCount(28, $images);

        foreach ($images as $image) {
            $size = getimagesize($image);

            self::assertIsArray($size, $image);
            self::assertSame([1200, 630, 'image/webp'], [$size[0], $size[1], $size['mime']], $image);
        }
    }

    #[Test]
    public function detailHeroShowsProjectYearBeforeIcon(): void
    {
        self::assertMatchesRegularExpression(
            '/<div class="project__meta">\s*<div class="project__meta-info">\s*'
                . '<p class="project__year">2024<\/p>\s*'
                . '<\/div>\s*<span class="project__icon">/',
            self::page('/timeline')
        );
    }

    #[Test]
    public function detailAsideComesBeforeMain(): void
    {
        $html = self::page('/about');

        self::assertLessThan(strpos($html, '<div class="project__main">'), strpos($html, '<aside class="project__side">'));
        self::assertStringContainsString('<a href="https://projects.trovster.com/" class="button button--back">', $html);
    }

    #[Test]
    public function headerIncludesThemeSelector(): void
    {
        $html = self::page('/');

        foreach (['sunny-day', 'pastel-dreams', 'minty-fresh', 'dark-sunset', 'dark-cool', 'neon-icecream', 'blue-blast', 'italian-calm', 'sky-blue', 'choco-dessert', 'lush-meadow'] as $theme) {
            self::assertStringContainsString("data-project-theme-option=\"{$theme}\"", $html);
        }

        self::assertStringContainsString('aria-controls="project-theme-drawer"', $html);
        self::assertStringContainsString('aria-labelledby="project-theme-drawer-title"', $html);
        self::assertStringContainsString('data-project-theme-toggle', $html);
        self::assertStringContainsString('data-project-theme-close', $html);
        self::assertStringContainsString('data-project-theme-current>Neon Icecream', $html);
        self::assertSame(1, substr_count($html, 'aria-pressed="true"'));
        self::assertLessThan(strpos($html, '<header>'), strpos($html, 'id="project-theme-drawer"'));
        self::assertLessThan(strpos($html, 'data-project-theme-switcher'), strpos($html, 'id="project-theme-drawer"'));
        self::assertStringNotContainsString('hidden>', $html);
        self::assertMatchesRegularExpression('/<head>[\s\S]*window\.ProjectThemes = JSON\.parse\([\s\S]*<\/head>/', $html);
        self::assertStringContainsString('defaultTheme', $html);
        self::assertStringContainsString('themeColor', $html);
        self::assertStringContainsString('#4fc4cf', $html);

        self::assertLessThan(
            strpos($html, '/assets/build/assets/projects-'),
            strpos($html, '/assets/build/assets/project-themes-')
        );
        self::assertMatchesRegularExpression('/<script type="module" src="https:\/\/projects\.trovster\.com\/assets\/build\/assets\/theme-[^"]+\.js"><\/script>/', $html);
    }

    #[Test]
    public function footerIncludesTheColophon(): void
    {
        $html = self::page('/');

        self::assertStringContainsString('<span class="by">Projects by Trevor Morris</span>', $html);
        self::assertStringContainsString('class="project-about-popover__trigger"', $html);
        self::assertStringContainsString('class="project-about-popover__shadow popover shadow"', $html);
        self::assertStringContainsString('Happy Hues', $html);
        self::assertStringContainsString('Hugeicons', $html);
        self::assertStringContainsString('Jigsaw', $html);
        self::assertStringNotContainsString('Heroicons', $html);
        self::assertStringContainsString('popovertargetaction="hide"', $html);
        self::assertLessThan(strpos($html, 'id="project-about-popover"'), strpos($html, 'popovertarget="project-about-popover"'));
    }

    /** @param list<string> $tags */
    #[Test]
    #[DataProvider('viewProvider')]
    public function viewProject(string $project, string $title, string $url, array $tags): void
    {
        $html = self::page("/{$project}");

        self::assertStringContainsString("<h1 class=\"project__title\">{$title}</h1>", $html);
        self::assertStringContainsString("<title>“{$title}” a project by Trevor Morris</title>", $html);
        self::assertStringContainsString("<a href=\"{$url}\" rel=\"external noopener\" target=\"_blank\" class=\"button button--cta\">", $html);
        self::assertStringContainsString("<meta property=\"og:image\" content=\"https://projects.trovster.com/{$project}/og-image.webp\" />", $html);
        self::assertStringContainsString("<link rel=\"canonical\" href=\"https://projects.trovster.com/{$project}\" />", $html);
        self::assertStringContainsString('<meta name="twitter:card" content="summary_large_image" />', $html);

        foreach ($tags as $tag) {
            self::assertStringContainsString("<li>{$tag}</li>", $html);
        }
    }

    #[Test]
    public function detailPageShowsNotesEraAndTools(): void
    {
        self::assertMatchesRegularExpression('/<aside class="project__note">\s*<p>Note<\/p>/', self::page('/about'));
        self::assertMatchesRegularExpression('/<aside class="project__era">\s*<p>Era<\/p>\s*<p>Agentic<\/p>/', self::page('/movie-marquee'));
        self::assertMatchesRegularExpression('/<aside class="project__tools">\s*<p>Tools<\/p>\s*<p>Three.js, JavaScript<\/p>/', self::page('/floorplan'));
    }

    /** @param list<string> $images */
    #[Test]
    #[DataProvider('screenshotProvider')]
    public function screenshotsAreShownInOrder(string $project, int $count, array $images): void
    {
        $html = self::page("/{$project}");

        self::assertSame($count, substr_count($html, 'class="project__screenshot-popover popover shadow"'));
        self::assertSame(2 * $count, substr_count($html, 'class="project__screenshot-browser"'));

        $positions = array_map(static fn (string $image): int|false => strpos($html, "src=\"https://projects.trovster.com{$image}\""), $images);

        self::assertNotContains(false, $positions);
        self::assertSame($positions, array_values(array_unique($positions)));

        $sorted = $positions;
        sort($sorted);

        self::assertSame($sorted, $positions);
        self::assertDoesNotMatchRegularExpression('/<img src="[^"]+" alt="" loading="lazy" height="800"/', $html);
    }

    #[Test]
    public function postCreditsClubSkipsSwitchedOffScreenshots(): void
    {
        $html = self::page('/post-credits-club');

        self::assertStringContainsString('href="https://post-credits.club"', $html);
        self::assertStringNotContainsString('/img/projects/post-credits-club/post-credits-club-4-movie.webp', $html);
        self::assertStringNotContainsString('/img/projects/post-credits-club/post-credits-club-5-theme.webp', $html);
    }

    #[Test]
    public function everyProjectHasADescription(): void
    {
        foreach (self::projects() as $project) {
            self::assertStringContainsString('<div class="project__body">', self::page("/{$project}"), "Expected {$project} to have a description.");
        }

        self::assertStringContainsString('A riff on the Mastodon interface', self::page('/timeline'));
        self::assertStringContainsString('Download the finished sign as a PNG', self::page('/movie-marquee'));
        self::assertStringContainsString('href="https://github.com/trovster/movie-marquee"', self::page('/movie-marquee'));
    }

    #[Test]
    public function screenshotPopoversPaginate(): void
    {
        $html = self::page('/links');

        $pagination = static fn (int $current, int $previous, int $next): string => '/<dialog[^>]*id="project-screenshot-'
            . $current . '"[\s\S]*?popovertarget="project-screenshot-' . $previous
            . '"[\s\S]*?data-project-screenshot="previous"[\s\S]*?popovertarget="project-screenshot-' . $next
            . '"[\s\S]*?data-project-screenshot="next"[\s\S]*?<\/dialog>/';

        self::assertSame(4, substr_count($html, 'class="project__screenshot-pagination" aria-label="Screenshots" hidden'));
        self::assertMatchesRegularExpression($pagination(1, 4, 2), $html);
        self::assertMatchesRegularExpression($pagination(2, 1, 3), $html);
        self::assertMatchesRegularExpression($pagination(4, 3, 1), $html);
        self::assertStringContainsString('aria-controls="project-screenshot-1"', $html);
        self::assertStringContainsString('alt="Links profile page with a purple and pink gradient theme."', $html);
        self::assertMatchesRegularExpression('/<script type="module" src="https:\/\/projects\.trovster\.com\/assets\/build\/assets\/screenshots-[^"]+\.js"><\/script>/', $html);
    }

    #[Test]
    public function everyImageOnEveryPageIsBuilt(): void
    {
        $checked = 0;

        foreach (['', ...self::projects()] as $project) {
            preg_match_all('/src="https:\/\/projects\.trovster\.com(\/img\/projects\/[^"]+)"/', self::page("/{$project}"), $matches);

            foreach ($matches[1] as $image) {
                self::assertFileExists(self::buildPath($image));
                $checked++;
            }
        }

        self::assertGreaterThan(100, $checked);
    }

    #[Test]
    public function everyIconIsAnUnprefixedHugeicon(): void
    {
        $root = dirname(__DIR__, 2);
        $names = [Meta::DEFAULT_ICON];

        foreach (glob("{$root}/source/_projects/*.md") ?: [] as $file) {
            if (preg_match('/^icon: *(\S+)/m', (string) file_get_contents($file), $match) === 1) {
                $names[] = $match[1];
            }
        }

        foreach (glob("{$root}/resources/views/{components,components/projects,layouts}/*.blade.php", GLOB_BRACE) ?: [] as $file) {
            preg_match_all('/<x-icon name="([^"]+)"/', (string) file_get_contents($file), $matches);
            $names = [...$names, ...$matches[1]];
        }

        self::assertNotEmpty($names);

        foreach (array_unique($names) as $name) {
            self::assertDoesNotMatchRegularExpression('/^(o|s|m|huge)-/', $name, "Icon [{$name}] has a prefix.");
            self::assertFileExists(Icon::path($name), "Icon [{$name}] is missing.");
        }
    }

    /** GitHub Pages serves the site from a sub-folder until the custom domain is set, so nothing may point at the root. */
    #[Test]
    public function nothingLinksToTheRootSoTheSiteWorksInASubFolder(): void
    {
        $files = [
            ...glob(self::buildPath('{,*/}index.html'), GLOB_BRACE) ?: [],
            ...glob(self::buildPath('assets/build/assets/*.css')) ?: [],
        ];

        self::assertCount(30, $files);

        foreach ($files as $file) {
            self::assertDoesNotMatchRegularExpression('#(?:href|src|content)="/(?!/)|url\\(["\']?/(?!/)#', (string) file_get_contents($file), $file);
        }

        self::assertStringNotContainsString('": "/', (string) file_get_contents(self::buildPath('site.webmanifest')));
    }

    /** The stylesheets nest BEM selectors such as `&__inner`, which only PostCSS can flatten: browsers drop them. */
    #[Test]
    public function stylesheetsAreBuiltWithoutNesting(): void
    {
        $stylesheets = glob(self::buildPath('assets/build/assets/*.css')) ?: [];

        self::assertCount(2, $stylesheets);

        foreach ($stylesheets as $stylesheet) {
            self::assertStringNotContainsString('&', (string) file_get_contents($stylesheet), $stylesheet);
        }

        self::assertStringContainsString(
            '.project-theme-switcher-drawer--open .project-theme-switcher-drawer__inner',
            (string) file_get_contents(glob(self::buildPath('assets/build/assets/projects-*.css'))[0])
        );
    }

    /** The head describes this site alone: full share URLs, and nothing pointing back to trovster.com. */
    #[Test]
    public function headLinksOnlyToThisSiteWithFullShareUrls(): void
    {
        foreach (['/', '/movie-marquee'] as $path) {
            $head = (string) strstr(self::page($path), '</head>', true);

            self::assertStringNotContainsString('www.trovster.com', $head, $path);
            self::assertStringNotContainsString('webmention', $head, $path);
            self::assertMatchesRegularExpression('/<meta property="og:url" content="https:\\/\\/projects\\.trovster\\.com[^"]*" \\/>/', $head, $path);
            self::assertMatchesRegularExpression('/<meta property="og:image" content="https:\\/\\/projects\\.trovster\\.com\\/[^"]+" \\/>/', $head, $path);
            self::assertMatchesRegularExpression('/<meta name="twitter:image" content="https:\\/\\/projects\\.trovster\\.com\\/[^"]+" \\/>/', $head, $path);
        }
    }
}
