<?php

declare(strict_types=1);

namespace App\View\Components\Projects;

use Illuminate\View\Component;
use TightenCo\Jigsaw\PageVariable;

final class Card extends Component
{
    public function __construct(public PageVariable $project) {}

    public function render(): string
    {
        return 'components.projects.card';
    }
}
