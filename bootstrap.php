<?php

declare(strict_types=1);

use App\Listeners\GenerateOgImages;
use TightenCo\Jigsaw\Events\EventBus;

/** @var EventBus $events */
$events->afterBuild(GenerateOgImages::class);
