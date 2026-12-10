
<?php

require_once './student.php';

class StudentManger
{
    private array $students = [];

    public function addStudent(string $name, int $grade): void
    {
        $name = trim($name);

        if ($name === '') {
            throw new Exception("Student name cannot be empty.");
        }

        if (in_array($name, array_keys($this->students))) {
            throw new Exception("Student already exists.");
        }

        $student = new Student($name, $grade);

        $this->students[$name] = $student;
    }

    public function getSpecificStudent(string $name): Student
    {
        if (!isset($this->students[$name])) {
            throw new Exception("Student not found.");
        }

        return $this->students[$name];
    }

    public function removeStudent(string $name): void
    {
        if (!isset($this->students[$name])) {
            throw new Exception("Student not found.");
        }

        unset($this->students[$name]);
    }

    public function getStudents(): array
    {
        return array_values($this->students);
    }

    public function updateStudentGrade(
        string $name,
        int $newGrade
    ): void {
        if (!isset($this->students[$name])) {
            throw new Exception("Student not found.");
        }

        $this->students[$name]->setGrade($newGrade);
    }

    public function getStudentCount(): int
    {
        return count($this->students);
    }
}
