<?php

declare(strict_types=1);

namespace App\View\Components\Projects;

use App\Support\Themes;
use Illuminate\View\Component;

/** The drawer of themes; the button opens it and the scripts set the saved theme before the page paints. */
final class ThemeSwitcher extends Component
{
    /** @var array<string, array{label: string, colorScheme: string, themeColor: string, background: string, swatches: list<string>}> */
    public array $themes = Themes::ALL;

    public string $selected = Themes::DEFAULT;

    public function render(): string
    {
        return 'components.projects.theme-switcher';
    }
}
