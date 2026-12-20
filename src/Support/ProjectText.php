<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/** Tidies a project's frontmatter for display. */
final class ProjectText
{
    /** @return list<string> */
    public static function tags(mixed $tags): array
    {
        return Collection::make(is_iterable($tags) ? $tags : [])
            ->filter()
            ->map(static fn (mixed $tag): string => (string) $tag)
            ->sort(SORT_NATURAL | SORT_FLAG_CASE)
            ->values()
            ->all();
    }

    public static function tools(mixed $tools): string
    {
        return Collection::make(is_iterable($tools) ? $tools : [])
            ->filter()
            ->map(static fn (mixed $tool): string => (string) $tool)
            ->implode(', ');
    }

    public static function era(mixed $era): string
    {
        return Str::headline(trim((string) $era));
    }

    /** The summary is Markdown, shown as one plain line. */
    public static function summary(mixed $summary): string
    {
        return Summary::fromHtml(Str::markdown((string) $summary));
    }

    /** YAML reads an unquoted date as a timestamp; a quoted one stays a string. */
    public static function year(mixed $date): ?string
    {
        if (is_int($date)) {
            return date('Y', $date);
        }

        $timestamp = is_string($date) ? strtotime($date) : false;

        return $timestamp === false ? null : date('Y', $timestamp);
    }
}
