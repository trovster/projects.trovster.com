<?php

declare(strict_types=1);

namespace App\View\Components\Projects;

use Illuminate\View\Component;
use TightenCo\Jigsaw\PageVariable;

final class Notes extends Component
{
    public string $notes;

    public function __construct(PageVariable $project)
    {
        $this->notes = trim((string) $project->notes);
    }

    public function shouldRender(): bool
    {
        return $this->notes !== '';
    }

    public function render(): string
    {
        return 'components.projects.notes';
    }
}
