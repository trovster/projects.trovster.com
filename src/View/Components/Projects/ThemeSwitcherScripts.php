<?php

declare(strict_types=1);

namespace App\View\Components\Projects;

use App\Support\Themes;
use Illuminate\View\Component;

final class ThemeSwitcherScripts extends Component
{
    /** @var array{defaultTheme: string, themes: array<string, array{label: string, colorScheme: string, themeColor: string}>} */
    public array $config;

    public function __construct()
    {
        $this->config = Themes::config();
    }

    public function render(): string
    {
        return 'components.projects.theme-switcher-scripts';
    }
}
