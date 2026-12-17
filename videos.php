<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Video;
use Ds\Map;

$video1 = new Video('Arrays PHP');
$video2 = new Video('Conjuntos em PHP');
$video3 = new Video('Programação Orientada a Objetos em PHP');

$watchedVideos = new Map();

$watchedVideos[$video1] = new DateTimeImmutable('2026-12-13');
$watchedVideos[$video2] = new DateTimeImmutable('2026-12-16');
$watchedVideos[$video3] = new DateTimeImmutable('2026-12-14');

$sorted = $watchedVideos->sorted(fn($a, $b) => $b <=> $a);

foreach ($sorted as $video => $date) {
    echo $video->title . ' - ' . $date->format('d/m/Y') . PHP_EOL;
}