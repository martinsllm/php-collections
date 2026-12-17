<?php

declare(strict_types=1);

namespace App;

use SplHeap;

class WatchedVideoMaxHeap extends SplHeap
{
    protected function compare(mixed $value1, mixed $value2): int
    {
        return $value1['date'] <=> $value2['date'];
    }
}