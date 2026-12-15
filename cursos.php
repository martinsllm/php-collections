<?php

declare(strict_types=1);

require_once 'vendor/autoload.php';

use App\Course;

$course = new Course('Introdução ao PHP');
$course->addChange('Adicionado o curso de Introdução ao PHP');
$course->addChange('Adicionado o curso de DDD com PHP');
$course->addChange('Adicionado o curso de Estruturas de dados em PHP');


foreach ($course->getChanges() as $change) {
    echo $change . PHP_EOL;
}

$course->addStudentToWaitingList('João');
$course->addStudentToWaitingList('Maria');
$course->addStudentToWaitingList('Pedro');

foreach ($course->getStudentsWaitingList() as $student) {
    echo $student . PHP_EOL;
}