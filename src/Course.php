<?php

declare(strict_types=1);

namespace App;

use SplStack;
use SplQueue;

class Course
{
    private SplStack $changes;
    private SplQueue $studentsWaitingList;

    public function __construct(public string $name) 
    {
        $this->changes = new SplStack();
        $this->studentsWaitingList = new SplQueue();
    }

    public function addChange(string $change): void
    {
        $this->changes->push($change);
    }

    public function getChanges(): SplStack
    {
        return clone $this->changes;
    }

    public function addStudentToWaitingList(string $student): void
    {
        $this->studentsWaitingList->enqueue($student);
    }

    public function getStudentsWaitingList(): SplQueue
    {
        return clone $this->studentsWaitingList;
    }
}