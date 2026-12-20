<?php

declare(strict_types=1);

namespace App\View\Components\Projects;

use App\Support\Themes;
use Illuminate\View\Component;

final class ThemeSwitcherButton extends Component
{
    public string $label = Themes::ALL[Themes::DEFAULT]['label'];

    public function render(): string
    {
        return 'components.projects.theme-switcher-button';
    }
}
