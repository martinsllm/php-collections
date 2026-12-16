<?php

declare(strict_types=1);

namespace App;

use SplStack;
use SplQueue;
use SplObjectStorage;

class Course
{
    private SplStack $changes;
    private SplQueue $studentsWaitingList;
    private SplObjectStorage $enrolledStudents;

    public function __construct(public string $name) 
    {
        $this->changes = new SplStack();
        $this->studentsWaitingList = new SplQueue();
        $this->enrolledStudents = new SplObjectStorage();
    }

    public function addChange(string $change): void
    {
        $this->changes->push($change);
    }

    public function getChanges(): SplStack
    {
        return clone $this->changes;
    }

    public function addStudentToWaitingList(Student $student): void
    {
        $this->studentsWaitingList->enqueue($student);
    }

    public function getStudentsWaitingList(): SplQueue
    {
        return clone $this->studentsWaitingList;
    }

    public function enrollStudent(Student $student): void
    {
        $this->enrolledStudents->offsetSet($student);
    }

    public function getEnrolledStudents(): SplObjectStorage
    {
        return clone $this->enrolledStudents;
    }
}