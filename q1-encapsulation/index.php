<?php
declare(strict_types=1);

// Name: Anku Jeremiah Dzidzorm
// Student ID: 22480297
// Question 1: Encapsulation

require_once "StudentRecord.php";

try {

    $record = new StudentRecord("22480297", "Anku Jeremiah Dzidzorm");

    echo "Student Name: " . $record->getName() . PHP_EOL;
    echo "Student ID: " . $record->studentId . PHP_EOL;

    echo "\n--- Adding Scores ---\n";

    var_dump($record->addScore("DCIT 201", 85.0));
    var_dump($record->addScore("MATH 122", 78.0));
    var_dump($record->addScore("STAT 112", 67.0));

    echo "\n--- Testing Invalid Scores ---\n";

    var_dump($record->addScore("DCIT 202", 105.0));
    var_dump($record->addScore("DCIT 201", 90.0));
    var_dump($record->addScore("dcit201", 80.0));

    echo "\n--- Academic Summary ---\n";

    echo "Course Count: " . $record->getCourseCount() . PHP_EOL;
    echo "Average: " . $record->getAverage() . PHP_EOL;

    echo "\n--- Grades ---\n";

    echo "DCIT 201: " . $record->getGrade("DCIT 201") . PHP_EOL;
    echo "MATH 122: " . $record->getGrade("MATH 122") . PHP_EOL;
    echo "STAT 112: " . $record->getGrade("STAT 112") . PHP_EOL;
    echo "DCIT 202: " . $record->getGrade("DCIT 202") . PHP_EOL;

    echo "\n--- Testing Encapsulation ---\n";

    try {
        $record->setName("   ");
    } catch (InvalidArgumentException $e) {
        echo "Empty name rejected: " . $e->getMessage() . PHP_EOL;
    }

    try {
        var_dump($record->scores);
    } catch (Error $e) {
        echo "Private scores protected: Cannot access private property." . PHP_EOL;
    }

    try {
        $record->studentId = "87654321";
    } catch (Error $e) {
        echo "Readonly student ID protected: Cannot modify readonly property." . PHP_EOL;
    }

} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}

