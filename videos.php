<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Video;
use App\WatchedVideoMaxHeap;

$video1 = new Video('Arrays PHP');
$video2 = new Video('Conjuntos em PHP');
$video3 = new Video('Programação Orientada a Objetos em PHP');

$watchedVideos = new SplObjectStorage();

$watchedVideos[$video1] = new DateTimeImmutable('2026-12-15');
$watchedVideos[$video2] = new DateTimeImmutable('2026-12-16');
$watchedVideos[$video3] = new DateTimeImmutable('2026-12-14');

$heap = new WatchedVideoMaxHeap();

foreach ($watchedVideos as $video) {
    $heap->insert([
        'video' => $video,
        'date' => $watchedVideos[$video],
    ]);
}

foreach ($heap as $item) {
    echo $item['video']->title . ' - ' . $item['date']->format('d/m/Y') . PHP_EOL;
}