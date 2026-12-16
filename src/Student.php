<?php

declare(strict_types=1);

namespace App;

class Student
{
    public function __construct(public string $name)
    {
    }

    public function __toString(): string
    {
        return $this->name;
    }
}