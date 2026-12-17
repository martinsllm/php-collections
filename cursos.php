<?php

declare(strict_types=1);

require_once 'vendor/autoload.php';

use App\Course;
use App\Student;

$course = new Course('Introdução ao PHP');
$course->addChange('Adicionado o curso de Introdução ao PHP');
$course->addChange('Adicionado o curso de DDD com PHP');
$course->addChange('Adicionado o curso de Estruturas de dados em PHP');

$student1 = new Student('João');
$student2 = new Student('Maria');
$student3 = new Student('Pedro');

$course->removeLastChange();

foreach ($course->getChanges() as $change) {
    echo $change . PHP_EOL;
}

$course->addStudentToWaitingList($student1);
$course->addStudentToWaitingList($student2);
$course->addStudentToWaitingList($student3);

foreach ($course->getStudentsWaitingList() as $student) {
    echo $student . PHP_EOL;
}

$course->enrollStudent($student1);
$course->enrollStudent($student2);
$course->enrollStudent($student1);

echo '--------------------------------' . PHP_EOL;

foreach ($course->getEnrolledStudents() as $student) {
    echo $student . PHP_EOL;
}