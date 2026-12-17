<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Video;

$video1 = new Video('Arrays PHP');
$video2 = new Video('Conjuntos em PHP');

$watchedVideos = new SplObjectStorage();

$watchedVideos[$video1] = new DateTimeImmutable('2026-12-15');
$watchedVideos[$video2] = new DateTimeImmutable('2026-12-16');

foreach ($watchedVideos as $video) {
    echo $video->title . ' - '
        . $watchedVideos[$video]->format('d/m/Y')
        . PHP_EOL;
}