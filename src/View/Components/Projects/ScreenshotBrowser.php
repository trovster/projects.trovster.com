<?php

declare(strict_types=1);

namespace App\View\Components\Projects;

use Illuminate\View\Component;

final class ScreenshotBrowser extends Component
{
    /** @param array{image: string, alt: string, caption: string} $screenshot */
    public function __construct(public array $screenshot) {}

    public function render(): string
    {
        return 'components.projects.screenshot-browser';
    }
}
