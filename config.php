<?php

declare(strict_types=1);

use App\Support\ProjectText;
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

    'build' => [
        'views' => 'resources/views',
    ],

    'collections' => [
        'projects' => [
            'path' => '{-filename}',
            'extends' => 'layouts.project',
            'sort' => 'title',
            'filter' => static fn (PageVariable $project): bool => $project->enabled === true,

            'summaryText' => static fn (PageVariable $project): string => ProjectText::summary($project->summary),
            'year' => static fn (PageVariable $project): ?string => ProjectText::year($project->date),
            'link' => static fn (PageVariable $project): string => rtrim($project->getUrl(), '/'),
            'viewTransitionName' => static fn (PageVariable $project): string => "project-{$project->getFilename()}",
            'metaTitle' => static fn (PageVariable $project): string => "“{$project->title}” a project by {$project->author}",
        ],
    ],
];
