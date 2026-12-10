
<?php

class Student
{
    private string $name;
    private int $grade;

    public function __construct(string $name, int $grade)
    {
        $this->setName($name);
        $this->setGrade($grade);
    }

    public function setName(string $name): void
    {
        $name = trim($name);

        if ($name === '') {
            throw new Exception("Student name cannot be empty.");
        }

        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setGrade(int $grade): void
    {
        if ($grade < 0 || $grade > 100) {
            throw new Exception("Grade must be between 0 and 100.");
        }

        $this->grade = $grade;
    }

    public function getGrade(): int
    {
        return $this->grade;
    }
}
