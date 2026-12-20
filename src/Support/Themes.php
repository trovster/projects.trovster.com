<?php

declare(strict_types=1);

namespace App\Support;

/** The Happy Hues colour themes the theme switcher offers; `project-themes.css` holds their colours. */
final class Themes
{
    public const string DEFAULT = 'neon-icecream';

    /** @var array<string, array{label: string, colorScheme: string, themeColor: string, background: string, swatches: list<string>}> */
    public const array ALL = [
        'neon-icecream' => [
            'label' => 'Neon Icecream',
            'colorScheme' => 'light',
            'themeColor' => '#00ebc7',
            'background' => '#fffffe',
            'swatches' => ['#fffffe', '#1b2d45', '#00ebc7', '#fffffe', '#ff5470', '#fde24f'],
        ],
        'sunny-day' => [
            'label' => 'Sunny Day',
            'colorScheme' => 'light',
            'themeColor' => '#ffd803',
            'background' => '#fffffe',
            'swatches' => ['#fffffe', '#2d334a', '#ffd803', '#fffffe', '#e3f6f5', '#bae8e8'],
        ],
        'minty-fresh' => [
            'label' => 'Minty Fresh',
            'colorScheme' => 'light',
            'themeColor' => '#4fc4cf',
            'background' => '#fffffe',
            'swatches' => ['#fffffe', '#2e2e2e', '#4fc4cf', '#f2eef5', '#994ff3', '#fbdd74'],
        ],
        'lush-meadow' => [
            'label' => 'Lush Meadow',
            'colorScheme' => 'dark',
            'themeColor' => '#004643',
            'background' => '#004643',
            'swatches' => ['#fffffe', '#abd1c6', '#f9bc60', '#e8e4e6', '#abd1c6', '#e16162'],
        ],
        'pastel-dreams' => [
            'label' => 'Pastel Dreams',
            'colorScheme' => 'light',
            'themeColor' => '#f582ae',
            'background' => '#fef6e4',
            'swatches' => ['#fef6e4', '#172c66', '#f582ae', '#f3d2c1', '#8bd3dd', '#f582ae'],
        ],
        'blue-blast' => [
            'label' => 'Blue Blast',
            'colorScheme' => 'dark',
            'themeColor' => '#232946',
            'background' => '#232946',
            'swatches' => ['#fffffe', '#b8c1ec', '#eebbc3', '#b8c1ec', '#fffffe', '#eebbc3'],
        ],
        'italian-calm' => [
            'label' => 'Italian Calm',
            'colorScheme' => 'light',
            'themeColor' => '#ff8ba7',
            'background' => '#faeee7',
            'swatches' => ['#faeee7', '#594a4e', '#ff8ba7', '#fffffe', '#ffc6c7', '#c3f0ca'],
        ],
        'sky-blue' => [
            'label' => 'Sky Blue',
            'colorScheme' => 'light',
            'themeColor' => '#3da9fc',
            'background' => '#fffffe',
            'swatches' => ['#fffffe', '#5f6c7b', '#3da9fc', '#fffffe', '#90b4ce', '#ef4565'],
        ],
        'choco-dessert' => [
            'label' => 'Choco Dessert',
            'colorScheme' => 'dark',
            'themeColor' => '#55423d',
            'background' => '#55423d',
            'swatches' => ['#fffffe', '#fff3ec', '#ffc0ad', '#fff3ec', '#ffc0ad', '#9656a1'],
        ],
        'dark-cool' => [
            'label' => 'Dark Cool',
            'colorScheme' => 'dark',
            'themeColor' => '#16161a',
            'background' => '#16161a',
            'swatches' => ['#fffffe', '#94a1b2', '#7f5af0', '#fffffe', '#72757e', '#2cb67d'],
        ],
        'dark-sunset' => [
            'label' => 'Dark Sunset',
            'colorScheme' => 'dark',
            'themeColor' => '#0f0e17',
            'background' => '#0f0e17',
            'swatches' => ['#fffffe', '#a7a9be', '#ff8906', '#fffffe', '#f25f4c', '#e53170'],
        ],
    ];

    /**
     * What the inline script needs before the page paints: the default theme and each theme's colour scheme.
     *
     * @return array{defaultTheme: string, themes: array<string, array{label: string, colorScheme: string, themeColor: string}>}
     */
    public static function config(): array
    {
        return [
            'defaultTheme' => self::DEFAULT,
            'themes' => array_map(static fn (array $theme): array => [
                'label' => $theme['label'],
                'colorScheme' => $theme['colorScheme'],
                'themeColor' => $theme['themeColor'],
            ], self::ALL),
        ];
    }
}
