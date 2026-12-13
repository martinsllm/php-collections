<?php

declare(strict_types=1);

$array = new SplFixedArray(32769);

for($i = 0; $i < $array->getSize(); $i++){
    $array[$i] = $i;
}

var_dump(memory_get_usage() / 1024 / 1024);