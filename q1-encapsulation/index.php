// Name: [Sey Abel Ngigma Mukando] | 
//Student ID: [22439898] | 
//Question 1: Encapsulation

<?php
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('12345678', '  Ama Mensah  ');

echo "Student: {$record->getName()}\n";
echo "ID: {$record->studentId}\n\n";

echo "Adding valid scores:\n";
var_dump($record->addScore('DCIT 201', 85.0));
var_dump($record->addScore('DCIT 202', 76.0));
var_dump($record->addScore('MATH 101', 68.0));

echo "\nRejected cases:\n";
var_dump($record->addScore('DCIT 203', 105.0)); // Score above 100
var_dump($record->addScore('DCIT 201', 90.0));  // Duplicate course
var_dump($record->addScore('dcit201', 70.0));   // Bad course-code format

echo "\nCourse count: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
echo "DCIT 201 grade: {$record->getGrade('DCIT 201')}\n";
echo "DCIT 202 grade: {$record->getGrade('DCIT 202')}\n";
echo "Unknown course grade: {$record->getGrade('DCIT 299')}\n";

echo "\nTesting empty name:\n";
try {
    $record->setName('   ');
} catch (InvalidArgumentException $error) {
    echo "Rejected: {$error->getMessage()}\n";
}

echo "\nTesting access to private scores:\n";
try {
    var_dump($record->scores);
} catch (Error $error) {
    echo "Access blocked: {$error->getMessage()}\n";
}

echo "\nTesting readonly student ID:\n";
try {
    $record->studentId = '87654321';
} catch (Error $error) {
    echo "Change blocked: {$error->getMessage()}\n";
}
