<?php


declare(strict_types=1);

require_once 'StudentRecord.php';

// Create student record
$student = new StudentRecord("22473284", "Lilian Ampomah Dwamena");

echo "===== STUDENT ACADEMIC RECORD =====\n";
echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n";

// Add valid course scores
echo "\n===== ADDING VALID SCORES =====\n";

var_dump($student->addScore("DCIT 201", 85.0));
var_dump($student->addScore("DCIT 202", 78.0));
var_dump($student->addScore("MATH 123", 92.0));
var_dump($student->addScore("STAT 101", 65.0));

// Test invalid score
echo "\n===== TESTING INVALID SCORE =====\n";
var_dump($student->addScore("DCIT 203", 105.0));

// Test duplicate course
echo "\n===== TESTING DUPLICATE COURSE =====\n";
var_dump($student->addScore("DCIT 201", 90.0));

// Test badly formatted course code
echo "\n===== TESTING INVALID COURSE CODE =====\n";
var_dump($student->addScore("DCIT201", 80.0));

// Display course information
echo "\n===== COURSE INFORMATION =====\n";
echo "Number of Courses: " . $student->getCourseCount() . "\n";
echo "Average Score: " . $student->getAverage() . "\n";

// Display grades
echo "\n===== COURSE GRADES =====\n";

echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 202: " . $student->getGrade("DCIT 202") . "\n";
echo "MATH 123: " . $student->getGrade("MATH 123") . "\n";
echo "STAT 101: " . $student->getGrade("STAT 101") . "\n";
echo "DCIT 204: " . $student->getGrade("DCIT 204") . "\n";

// Test empty name
echo "\n===== TESTING EMPTY NAME =====\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Test private scores
echo "\n===== TESTING PRIVATE SCORES =====\n";

try {
    var_dump($student->scores);
} catch (Error $e) {
    echo "Error: Private scores cannot be accessed externally.\n";
}

// Test readonly student ID
echo "\n===== TESTING READONLY STUDENT ID =====\n";

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Error: Student ID cannot be changed.\n";
}


