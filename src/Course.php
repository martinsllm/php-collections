<?php

declare(strict_types=1);

namespace App;

use SplStack;
use SplQueue;
use SplDoublyLinkedList;

class Course
{
    private SplStack $changes;
    private SplQueue $studentsWaitingList;
    private SplDoublyLinkedList $enrolledStudents;

    public function __construct(public string $name) 
    {
        $this->changes = new SplStack();
        $this->studentsWaitingList = new SplQueue();
        $this->enrolledStudents = new SplDoublyLinkedList();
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
        $this->enrolledStudents->push($student);
    }

    public function getEnrolledStudents(): SplDoublyLinkedList
    {
        return clone $this->enrolledStudents;
    }
}