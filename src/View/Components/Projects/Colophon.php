<?php

declare(strict_types=1);

namespace App\View\Components\Projects;

use Illuminate\View\Component;

final class Colophon extends Component
{
    public function render(): string
    {
        return 'components.projects.colophon';
    }
}
