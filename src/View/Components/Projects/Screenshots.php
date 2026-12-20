<?php

declare(strict_types=1);

namespace App\View\Components\Projects;

use App\Support\Asset;
use App\Support\Screenshots as ScreenshotList;
use Illuminate\View\Component;
use TightenCo\Jigsaw\PageVariable;

final class Screenshots extends Component
{
    /** @var list<array{image: string, alt: string, caption: string}> */
    public array $screenshots;

    /** The lightbox's arrows and keys. */
    public string $script;

    public function __construct(PageVariable $project)
    {
        $this->screenshots = ScreenshotList::normalise($project->screenshots);
        $this->script = Asset::vite('resources/js/screenshots.js');
    }

    public function shouldRender(): bool
    {
        return $this->screenshots !== [];
    }

    public function render(): string
    {
        return 'components.projects.screenshots';
    }
}
