<?php

declare(strict_types=1);

$cursos = [
    'Introdução ao PHP',
    'DDD com PHP',
    'Estruturas de dados em PHP',
];

$cursosOO = [
    'Orientação a objetos com PHP',
    'Object Calisthenics',
];

$newArray = array_merge($cursos, $cursosOO);

var_dump($newArray);