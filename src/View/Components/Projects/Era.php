<?php

declare(strict_types=1);

namespace App\View\Components\Projects;

use App\Support\ProjectText;
use Illuminate\View\Component;
use TightenCo\Jigsaw\PageVariable;

final class Era extends Component
{
    public string $era;

    public function __construct(PageVariable $project)
    {
        $this->era = ProjectText::era($project->era);
    }

    public function shouldRender(): bool
    {
        return $this->era !== '';
    }

    public function render(): string
    {
        return 'components.projects.era';
    }
}
