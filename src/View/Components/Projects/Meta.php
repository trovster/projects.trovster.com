<?php

declare(strict_types=1);

namespace App\View\Components\Projects;

use Illuminate\View\Component;

final class Meta extends Component
{
    /** Shown for a project without an icon of its own. */
    public const string DEFAULT_ICON = 'three-d-view';

    public string $icon;

    public function __construct(?string $icon = null, public ?string $year = null)
    {
        $this->icon = $icon ?: self::DEFAULT_ICON;
    }

    public function render(): string
    {
        return 'components.projects.meta';
    }
}
