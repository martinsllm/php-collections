<?php

declare(strict_types=1);

namespace App;

use Ds\Stack;
use Ds\Queue;
use Ds\Set;

class Course
{
    private Stack $changes;
    private Queue $studentsWaitingList;
    private Set $enrolledStudents;

    public function __construct(public string $name) 
    {
        $this->changes = new Stack();
        $this->studentsWaitingList = new Queue();
        $this->enrolledStudents = new Set();
    }

    public function addChange(string $change): void
    {
        $this->changes->push($change);
    }

    public function getChanges(): Stack
    {
        return $this->changes->copy();
    }

    public function removeLastChange(): void
    {
        $this->changes->pop();
    }

    public function addStudentToWaitingList(Student $student): void
    {
        $this->studentsWaitingList->push($student);
    }

    public function getStudentsWaitingList(): Queue
    {
        return $this->studentsWaitingList->copy();
    }

    public function enrollStudent(Student $student): void
    {
        $this->enrolledStudents->add($student);
    }

    public function getEnrolledStudents(): Set
    {
        return $this->enrolledStudents->copy();
    }
}