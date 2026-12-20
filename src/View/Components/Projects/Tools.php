<?php

declare(strict_types=1);

namespace App\View\Components\Projects;

use App\Support\ProjectText;
use Illuminate\View\Component;
use TightenCo\Jigsaw\PageVariable;

final class Tools extends Component
{
    public string $tools;

    public function __construct(PageVariable $project)
    {
        $this->tools = ProjectText::tools($project->tools);
    }

    public function shouldRender(): bool
    {
        return $this->tools !== '';
    }

    public function render(): string
    {
        return 'components.projects.tools';
    }
}
