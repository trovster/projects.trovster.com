<?php

declare(strict_types=1);

namespace App\View\Components\Projects;

use App\Support\ProjectText;
use Illuminate\View\Component;
use TightenCo\Jigsaw\PageVariable;

final class Tags extends Component
{
    /** @var list<string> */
    public array $tags;

    public function __construct(PageVariable $project)
    {
        $this->tags = ProjectText::tags($project->tags);
    }

    public function shouldRender(): bool
    {
        return $this->tags !== [];
    }

    public function render(): string
    {
        return 'components.projects.tags';
    }
}
