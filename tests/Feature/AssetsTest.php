<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Collection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/** Guards on the stylesheets and scripts themselves, moved with them from trovster.com. */
final class AssetsTest extends TestCase
{
    private static function source(string $path): string
    {
        $file = dirname(__DIR__, 2) . '/resources/' . $path;

        self::assertFileExists($file);

        return (string) file_get_contents($file);
    }

    /** @return array<string, string> */
    private static function projectThemeTokens(string $css, string $theme): array
    {
        self::assertMatchesRegularExpression("/\\[data-project-theme=\"{$theme}\"\\]\\s*\\{(?P<body>[^}]*)\\}/", $css);

        preg_match("/\\[data-project-theme=\"{$theme}\"\\]\\s*\\{(?P<body>[^}]*)\\}/", $css, $matches);
        preg_match_all(
            '/(?P<name>--project-color-[a-z-]+): (?P<value>#[0-9a-f]{6});/',
            $matches['body'],
            $tokenMatches,
            PREG_SET_ORDER
        );

        return Collection::make($tokenMatches)
            ->mapWithKeys(static fn (array $match): array => [$match['name'] => $match['value']])
            ->all();
    }

    /** @return list<string> */
    private static function projectThemeNames(string $css): array
    {
        preg_match_all('/\\[data-project-theme="(?P<theme>[^"]+)"\\]/', $css, $matches);

        return Collection::make($matches['theme'])->unique()->values()->all();
    }

    private static function assertThemeContrast(
        string $theme,
        string $pair,
        string $foreground,
        string $background
    ): void {
        self::assertGreaterThanOrEqual(
            4.5,
            self::contrastRatio($foreground, $background),
            "{$theme} {$pair} contrast is too low."
        );
    }

    private static function contrastRatio(string $foreground, string $background): float
    {
        $foregroundLuminance = self::relativeLuminance($foreground);
        $backgroundLuminance = self::relativeLuminance($background);

        return (max($foregroundLuminance, $backgroundLuminance) + 0.05)
            / (min($foregroundLuminance, $backgroundLuminance) + 0.05);
    }

    private static function relativeLuminance(string $hex): float
    {
        $red = self::linearRgb(hexdec(substr($hex, 1, 2)) / 255);
        $green = self::linearRgb(hexdec(substr($hex, 3, 2)) / 255);
        $blue = self::linearRgb(hexdec(substr($hex, 5, 2)) / 255);

        return 0.2126 * $red + 0.7152 * $green + 0.0722 * $blue;
    }

    private static function linearRgb(float $channel): float
    {
        if ($channel <= 0.03928) {
            return $channel / 12.92;
        }

        return (($channel + 0.055) / 1.055) ** 2.4;
    }

    #[Test]
    public function stylesheetUsesProjectTokensInsteadOfTailwind(): void
    {
        $css = self::source('css/projects.css');
        $themeCss = self::source('css/project-themes.css');

        self::assertStringContainsString(':root,', $themeCss);
        self::assertStringContainsString('[data-project-theme="neon-icecream"]', $themeCss);
        self::assertStringContainsString('[data-project-theme="minty-fresh"]', $themeCss);
        self::assertStringContainsString('[data-project-theme="sunny-day"]', $themeCss);
        self::assertStringContainsString('[data-project-theme="pastel-dreams"]', $themeCss);
        self::assertStringContainsString('[data-project-theme="dark-sunset"]', $themeCss);
        self::assertStringContainsString('[data-project-theme="dark-cool"]', $themeCss);
        self::assertStringContainsString('[data-project-theme="blue-blast"]', $themeCss);
        self::assertStringContainsString('[data-project-theme="italian-calm"]', $themeCss);
        self::assertStringContainsString('[data-project-theme="sky-blue"]', $themeCss);
        self::assertStringContainsString('[data-project-theme="choco-dessert"]', $themeCss);
        self::assertStringContainsString('[data-project-theme="lush-meadow"]', $themeCss);
        self::assertStringNotContainsString('-rgb', $themeCss);
        self::assertStringNotContainsString('-rgb', $css);
        self::assertStringNotContainsString('rgb(var(', $themeCss);
        self::assertStringNotContainsString('rgb(var(', $css);
        self::assertStringContainsString('--project-color-button: #4fc4cf;', $themeCss);
        self::assertStringContainsString('--project-color-headline: #181818;', $themeCss);
        self::assertStringContainsString('--project-color-paragraph: #2e2e2e;', $themeCss);
        self::assertStringContainsString('--project-color-main: #f2eef5;', $themeCss);
        self::assertStringContainsString('--project-color-highlight: #4fc4cf;', $themeCss);
        self::assertStringContainsString('--project-color-secondary: #994ff3;', $themeCss);
        self::assertStringContainsString('--project-color-tertiary: #fbdd74;', $themeCss);
        self::assertStringContainsString('--project-color-button: #ffd803;', $themeCss);
        self::assertStringContainsString('--project-color-headline: #272343;', $themeCss);
        self::assertStringContainsString('--project-color-background: #fef6e4;', $themeCss);
        self::assertStringContainsString('--project-color-secondary: #994ff3;', $themeCss);
        self::assertStringContainsString('--project-color-background: #0f0e17;', $themeCss);
        self::assertStringContainsString('--project-color-background: #16161a;', $themeCss);
        self::assertStringContainsString('--project-color-button: #00ebc7;', $themeCss);
        self::assertStringContainsString('--project-color-card-background: #1a1924;', $themeCss);
        self::assertStringContainsString('--project-color-card-background: #242629;', $themeCss);
        self::assertStringContainsString('--project-color-card-background: #f2f4f6;', $themeCss);
        self::assertStringContainsString('--project-color-button: #eebbc3;', $themeCss);
        self::assertStringContainsString('--project-color-card-highlight: #d4939d;', $themeCss);
        self::assertStringContainsString('--project-color-button: #ff8ba7;', $themeCss);
        self::assertStringContainsString('--project-color-card-tag-background: #ffc6c7;', $themeCss);
        self::assertStringContainsString('--project-color-button: #3da9fc;', $themeCss);
        self::assertStringContainsString('--project-color-card-headline: #094067;', $themeCss);
        self::assertStringContainsString('--project-color-background: #55423d;', $themeCss);
        self::assertStringContainsString('--project-color-card-highlight: #9656a1;', $themeCss);
        self::assertStringContainsString('--project-color-background: #004643;', $themeCss);
        self::assertStringContainsString('--project-color-card-background: #001e1d;', $themeCss);
        self::assertStringContainsString('color-scheme: dark;', $themeCss);
        self::assertStringNotContainsString('[data-project-theme="minty-fresh"]', $css);
        self::assertStringNotContainsString('--project-color-button: #4fc4cf;', $css);
        self::assertStringNotContainsString('--project-main-color', $themeCss);
        self::assertStringNotContainsString('--project-main-color', $css);
        self::assertStringNotContainsString('--project-color-heading', $themeCss);
        self::assertStringNotContainsString('--project-color-heading', $css);
        self::assertStringNotContainsString('--project-color-text', $themeCss);
        self::assertStringNotContainsString('--project-color-text', $css);
        self::assertStringContainsString('.project-theme-switcher', $css);
        self::assertStringContainsString('.project-theme-switcher-drawer', $css);
        self::assertStringContainsString('grid-template-rows: 0fr;', $css);
        self::assertStringContainsString('grid-template-rows: 1fr;', $css);
        self::assertStringContainsString('border-block-end-width: 0;', $css);
        self::assertStringContainsString('&__clip', $css);
        self::assertStringContainsString('padding-block: 0;', $css);
        self::assertStringContainsString('&--open &__inner', $css);
        self::assertStringContainsString('&--open', $css);
        self::assertStringNotContainsString('&[hidden]', $css);
        self::assertStringNotContainsString('&__drawer', $css);
        self::assertStringContainsString('.projects-layout', $css);
        self::assertMatchesRegularExpression(
            '/\.project--card,\s*\.project__hero\s*\{[^}]*background-color: var\(--project-color-card-background\);/',
            $css
        );

        self::assertMatchesRegularExpression(
            '/&__tags\s*\{[\s\S]*?> li\s*\{[^}]*background-color: var\(--project-color-card-background\);/',
            $css
        );

        self::assertStringContainsString('.project--card {', $css);
        self::assertStringContainsString('.project--card > a,', $css);
        self::assertStringNotContainsString('.project-card', $css);
        self::assertStringNotContainsString('project__meta-icon', $css);
        self::assertStringContainsString('&::before', $css);
        self::assertStringContainsString('&::after', $css);
        self::assertStringContainsString('inset: 0;', $css);
        self::assertStringContainsString('background-image:', $css);
        self::assertStringContainsString('repeating-linear-gradient(', $css);
        self::assertStringContainsString('transform: translate(-1rem, -1rem);', $css);
        self::assertStringContainsString('transform: translate(1rem, 1rem);', $css);
        self::assertStringContainsString('background-color: var(--project-color-tertiary);', $css);
        self::assertMatchesRegularExpression(
            '/&__tag-panel\s*\{[^}]*background-color: var\(--project-color-card-background\);/',
            $css
        );

        self::assertMatchesRegularExpression(
            '/&__tags\s*\{[\s\S]*?> li\s*\{[^}]*background-color: var\(--project-color-card-background\);/',
            $css
        );

        self::assertMatchesRegularExpression(
            '/\.project--card > a,\s*\.project__hero > div:first-child\s*\{[^}]*background-color: var\(--project-color-card-background\);/',
            $css
        );

        self::assertMatchesRegularExpression(
            '/\.project__title\s*\{[^}]*color: var\(--project-color-headline\);/',
            $css
        );

        self::assertMatchesRegularExpression('/&__summary\s*\{[^}]*color: var\(--project-color-paragraph\);/', $css);
        self::assertStringNotContainsString('--project-color-orange', $css);
        self::assertStringNotContainsString('projects-index', $css);
        self::assertStringNotContainsString('.project__featured', $css);
        self::assertStringNotContainsString('@tailwind', $css);
        self::assertStringNotContainsString('@apply', $css);
        self::assertStringNotContainsString('theme(', $css);
        self::assertDoesNotMatchRegularExpression('/\.project__body\s*\{\s*grid-template-columns:/', $css);
        self::assertMatchesRegularExpression(
            '/&__screenshots\s*\{[\s\S]*?> div\s*\{\s*display: grid;\s*grid-template-columns: repeat\(2, minmax\(0, 1fr\)\);/',
            $css
        );

        self::assertMatchesRegularExpression(
            '/@media \(min-width: 1024px\)\s*\{[\s\S]*?\.project__screenshots > div\s*\{\s*grid-template-columns: repeat\(3, minmax\(0, 1fr\)\);/',
            $css
        );

        self::assertStringContainsString('.project__screenshot-trigger', $css);
        self::assertStringContainsString('.project__screenshot-browser', $css);
        self::assertStringContainsString('&__bar', $css);
        self::assertStringContainsString('&__dots', $css);
        self::assertStringContainsString('&__viewport', $css);
        self::assertDoesNotMatchRegularExpression('/> \.project__screenshot-trigger\s*\{[^}]*aspect-ratio:/', $css);
        self::assertMatchesRegularExpression(
            '/\.project__screenshot-browser\s*\{[^}]*grid-template-rows: auto auto;/',
            $css
        );

        self::assertMatchesRegularExpression('/&__viewport\s*\{[^}]*aspect-ratio: 1;/', $css);
        self::assertStringContainsString('.popover::backdrop', $css);
        self::assertStringContainsString('--project-screenshot-browser-controls-size: 1.75rem;', $css);
        self::assertStringContainsString(
            'inline-size: min(90vw, calc(90vh - var(--project-screenshot-browser-controls-size)), 800px);',
            $css
        );

        self::assertStringContainsString('.project-about-popover', $css);
        self::assertStringContainsString('.popover::backdrop', $css);
        self::assertStringContainsString('pointer-events: none;', $css);
        self::assertStringContainsString('pointer-events: auto;', $css);
        self::assertMatchesRegularExpression('/\.project-about-popover\s*\{[\s\S]*?inset: 0;/', $css);
        self::assertMatchesRegularExpression(
            '/&__panel\s*\{[\s\S]*?background-color: var\(--project-color-card-background\);/',
            $css
        );

        self::assertDoesNotMatchRegularExpression('/&__panel\s*\{[^}]*box-shadow: var\(--project-shadow-pop\);/', $css);
        self::assertDoesNotMatchRegularExpression(
            '/\.project__screenshot-popover\s*\{[\s\S]*?border: var\(--project-border\);/',
            $css
        );

        self::assertDoesNotMatchRegularExpression(
            '/\.project__screenshot-popover\s*\{[\s\S]*?box-shadow: var\(--project-shadow-pop\);/',
            $css
        );

        self::assertStringNotContainsString(
            '.project__screenshots figure .project__screenshot-popover .project__screenshot-browser',
            $css
        );

        self::assertStringContainsString('backdrop-filter: blur(16px);', $css);
    }

    #[Test]
    public function reportedProjectThemesKeepInteractiveTextReadable(): void
    {
        $themeCss = self::source('css/project-themes.css');

        foreach (['blue-blast', 'sky-blue', 'lush-meadow'] as $theme) {
            $tokens = self::projectThemeTokens($themeCss, $theme);

            self::assertThemeContrast(
                $theme,
                'switcher option label',
                $tokens['--project-color-card-headline'],
                $tokens['--project-color-background']
            );

            self::assertThemeContrast(
                $theme,
                'project card and hero titles',
                $tokens['--project-color-headline'],
                $tokens['--project-color-card-background']
            );

            self::assertThemeContrast(
                $theme,
                'project card and hero summaries',
                $tokens['--project-color-paragraph'],
                $tokens['--project-color-card-background']
            );

            self::assertThemeContrast(
                $theme,
                'project card tags',
                $tokens['--project-color-card-tag-text'],
                $tokens['--project-color-card-background']
            );

            self::assertThemeContrast(
                $theme,
                'non-hover project icon',
                $tokens['--project-color-card-headline'],
                $tokens['--project-color-main']
            );
        }

        $themes = self::projectThemeNames($themeCss);

        foreach ($themes as $theme) {
            $tokens = self::projectThemeTokens($themeCss, $theme);

            self::assertThemeContrast(
                $theme,
                'project era box',
                $tokens['--project-color-card-background'],
                $tokens['--project-color-card-headline']
            );
        }
    }

    #[Test]
    public function projectsThemeScriptPersistsSelectedPalette(): void
    {
        $script = dirname(__DIR__, 2) . '/resources/js/theme.js';

        self::assertFileExists($script);

        $js = (string) file_get_contents($script);

        self::assertStringContainsString("const storageKey = 'project-theme'", $js);
        self::assertStringContainsString('window.ProjectThemes', $js);
        self::assertStringContainsString('projectThemeConfig.defaultTheme', $js);
        self::assertStringContainsString('localStorage.getItem(storageKey)', $js);
        self::assertStringContainsString('localStorage.setItem(storageKey', $js);
        self::assertStringContainsString('root.dataset.projectTheme', $js);
        self::assertStringContainsString('data-project-theme-option', $js);
        self::assertStringContainsString('project-theme-drawer', $js);
        self::assertStringContainsString('data-project-theme-close', $js);
        self::assertStringContainsString('project-theme-switcher-drawer--open', $js);
        self::assertStringContainsString('drawer.querySelectorAll', $js);
        self::assertStringContainsString('drawer.contains(event.target)', $js);
        self::assertStringNotContainsString('drawer.hidden', $js);
        self::assertStringNotContainsString('hideDrawer', $js);
        self::assertStringNotContainsString('switcher.querySelectorAll', $js);
        self::assertStringNotContainsString('const fallbackTheme =', $js);
        self::assertStringNotContainsString('const themes = {', $js);
        self::assertStringNotContainsString("'dark-cool'", $js);
        self::assertStringNotContainsString("'neon-icecream'", $js);
    }

    #[Test]
    public function screenshotScriptPaginatesWithArrowsAndKeys(): void
    {
        $css = self::source('css/projects.css');

        self::assertMatchesRegularExpression(
            '/\.project__screenshot-pagination > \.button\s*\{[\s\S]*?&:focus-visible\s*\{\s*outline-color: transparent;'
            . '[\s\S]*?inset-inline-end: calc\(100% \+ 2rem\);[\s\S]*?inset-inline-start: calc\(100% \+ 2rem\);/',
            $css
        );

        $js = self::source('js/screenshots.js');

        self::assertStringContainsString('pagination.hidden = previous.left < gap', $js);
        self::assertStringContainsString("ArrowLeft: 'previous'", $js);
        self::assertStringContainsString("ArrowRight: 'next'", $js);
        self::assertStringContainsString('current.hidePopover()', $js);
        self::assertStringContainsString('target.showPopover()', $js);
    }

    #[Test]
    public function screenshotScriptSwipesBetweenPopovers(): void
    {
        $js = self::source('js/screenshots.js');

        self::assertStringContainsString("document.addEventListener('touchstart'", $js);
        self::assertStringContainsString("x < 0 ? 'next' : 'previous'", $js);
    }

    #[Test]
    public function tapsOutsideAPopoverDoNotReachThePageUnderneath(): void
    {
        self::assertStringContainsString("import './popovers.js'", self::source('js/theme.js'));
        self::assertStringContainsString('!pressedWithPopover.contains(event.target)', self::source('js/popovers.js'));
    }
}
