<?php

declare(strict_types=1);

namespace App\View\Components\Projects;

use Illuminate\View\Component;

final class Top extends Component
{
    public function render(): string
    {
        return 'components.projects.top';
    }
}
