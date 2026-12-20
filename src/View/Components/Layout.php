<?php

declare(strict_types=1);

namespace App\View\Components;

use App\Support\Asset;
use Illuminate\View\Component;
use TightenCo\Jigsaw\PageVariable;

final class Layout extends Component
{
    public string $title;

    public string $description;

    /** Every page shares a share image drawn at build time, so always the large card. */
    public string $image;

    public string $bodyClass;

    public string $themes;

    public string $stylesheet;

    public string $script;

    /** @param ?string $image The share image's path, from the site root. */
    public function __construct(
        public PageVariable $page,
        ?string $title = null,
        ?string $description = null,
        ?string $image = null,
        string $class = '',
    ) {
        $this->title = $title ?? (string) $page->title;
        $this->description = $description ?? (string) $page->description;
        $this->image = url($image ?? 'og-image.webp');
        $this->bodyClass = trim("projects-layout {$class}");
        $this->themes = Asset::vite('resources/css/project-themes.css');
        $this->stylesheet = Asset::vite('resources/css/projects.css');
        $this->script = Asset::vite('resources/js/theme.js');
    }

    public function render(): string
    {
        return 'components.layout';
    }
}
