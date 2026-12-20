<?php

declare(strict_types=1);

use App\Support\ProjectText;
use App\Support\Screenshots;
use TightenCo\Jigsaw\PageVariable;

return [
    'production' => false,
    'baseUrl' => '',
    'language' => 'en',

    'title' => 'Projects by Trevor Morris',
    'description' => 'Projects, packages, and experiments.',

    'author' => 'Trevor Morris',
    'siteName' => 'Trevor Morris',
    'handle' => 'trovster',
    'fediverse' => '@trovster@mastodon.social',
    'mastodon' => 'https://mastodon.social/@trovster',
    'mainUrl' => 'https://www.trovster.com',

    'collections' => [
        'projects' => [
            'path' => '{-filename}',
            'extends' => '_layouts.project',
            'sort' => 'title',
            'filter' => static fn (PageVariable $project): bool => $project->enabled === true,

            'tagList' => static fn (PageVariable $project): array => ProjectText::tags($project->tags),
            'toolList' => static fn (PageVariable $project): string => ProjectText::tools($project->tools),
            'eraName' => static fn (PageVariable $project): string => ProjectText::era($project->era),
            'summaryText' => static fn (PageVariable $project): string => ProjectText::summary($project->summary),
            'notesText' => static fn (PageVariable $project): string => trim((string) $project->notes),
            'year' => static fn (PageVariable $project): ?string => ProjectText::year($project->date),
            'screenshotList' => static fn (PageVariable $project): array => Screenshots::normalise($project->screenshots),
            'link' => static fn (PageVariable $project): string => rtrim($project->getUrl(), '/'),
            'viewTransitionName' => static fn (PageVariable $project): string => "project-{$project->getFilename()}",
            'metaTitle' => static fn (PageVariable $project): string => "“{$project->title}” a project by {$project->author}",
        ],
    ],
];
