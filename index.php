
<?php

require_once './studentManger.php';

$studentManager = new StudentManger();

echo "Welcome to the Student Management System!\n";


function getStudentName(): string
{
    $name = trim(readline("Enter the student's name: "));

    if ($name === '') {
        throw new Exception("Student name cannot be empty.");
    }

    return $name;
}


function getStudentGrade(): int
{
    $gradeInput = trim(readline("Enter the student's grade: "));

    if ($gradeInput === '' || !ctype_digit($gradeInput)) {
        throw new Exception("Grade must be a valid integer.");
    }

    $grade = (int) $gradeInput;

    if ($grade < 0 || $grade > 100) {
        throw new Exception("Grade must be between 0 and 100.");
    }

    return $grade;
}


while ($studentManager->getStudentCount() === 0) {

    echo "No students found. Please add a student.\n";

    try {
        $name = getStudentName();
        $grade = getStudentGrade();

        $studentManager->addStudent($name, $grade);

        echo "Student added successfully!\n";
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
}


while (true) {

    echo "\n========== Student Management System ==========\n";
    echo "1. Add a student\n";
    echo "2. Get a specific student\n";
    echo "3. Remove a student\n";
    echo "4. Get all students\n";
    echo "5. Update a student's grade\n";
    echo "6. Exit\n";
    echo "===============================================\n";

    $option = trim(readline("Enter your choice (1-6): "));

    switch ($option) {
        case '1':
            try {
                $name = getStudentName();
                $grade = getStudentGrade();

                $studentManager->addStudent($name, $grade);

                echo "Student added successfully!\n";
            } catch (Exception $e) {
                echo "Error: " . $e->getMessage() . "\n";
            }
            break;
        case '2':
            try {
                $name = getStudentName();

                $student = $studentManager->getSpecificStudent($name);

                echo "\nStudent Information:\n";
                echo "Name: " . $student->getName() . "\n";
                echo "Grade: " . $student->getGrade() . "\n";
            } catch (Exception $e) {
                echo "Error: " . $e->getMessage() . "\n";
            }
            break;
        case '3':
            try {
                $name = getStudentName();

                $studentManager->removeStudent($name);

                echo "Student removed successfully!\n";
            } catch (Exception $e) {
                echo "Error: " . $e->getMessage() . "\n";
            }
            break;
        case '4':
            $students = $studentManager->getStudents();

            if (empty($students)) {
                echo "No students found.\n";
                break;
            }

            echo "\n========== Students List ==========\n";

            foreach ($students as $student) {
                echo "Name: " . $student->getName();
                echo " | Grade: " . $student->getGrade() . "\n";
            }

            echo "===================================\n";
            break;


        case '5':
            try {
                $name = getStudentName();

                $student = $studentManager->getSpecificStudent($name);

                echo "Current grade: " . $student->getGrade() . "\n";

                $newGrade = getStudentGrade();

                $studentManager->updateStudentGrade($name, $newGrade);

                echo "Student's grade updated successfully!\n";
            } catch (Exception $e) {
                echo "Error: " . $e->getMessage() . "\n";
            }
            break;


        case '6':
            exit("Exiting the Student Management System. Goodbye!\n");

        default:
            echo "Invalid option. Please choose between 1 and 6.\n";
    }
}
