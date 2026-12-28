<?php

declare(strict_types=1);

// Name: Anku Jeremiah Dzidzorm
// Student ID: 22480297
// Question 4: Abstraction

require_once "ReportExporter.php";
require_once "CsvExporter.php";
require_once "MarkdownExporter.php";
require_once "saveReport.php";

// Student scores
$rows = [

    [
        "Name" => "Ama Mensah",
        "Student ID" => "12345678",
        "Course" => "DCIT 201",
        "Score" => 85
    ],

    [
        "Name" => "Kofi Mensah",
        "Student ID" => "23456789",
        "Course" => "MATH 122",
        "Score" => 78
    ],

    [
        "Name" => "Akosua Brown",
        "Student ID" => "34567890",
        "Course" => "STAT 112",
        "Score" => 67
    ]

];

// Create exporters
$csv = new CsvExporter(
    "Student Lab Scores",
    "2026-12-28"
);

$markdown = new MarkdownExporter(
    "Student Lab Scores",
    "2026-12-28"
);

// Export CSV
echo "--- CSV REPORT ---\n";

echo $csv->export($rows);

echo "\n\n--- MARKDOWN REPORT ---\n";

// Export Markdown
echo $markdown->export($rows);

// Save both reports
echo "\n\n--- SAVING REPORTS ---\n";

$csvPath = saveReport(
    $csv,
    $rows,
    "student_scores"
);

$markdownPath = saveReport(
    $markdown,
    $rows,
    "student_scores"
);

echo "CSV saved to: " . $csvPath . PHP_EOL;

echo "Markdown saved to: " . $markdownPath . PHP_EOL;

// Test abstract class
echo "\n--- ABSTRACT CLASS TEST ---\n";

try {

    $report = new ReportExporter(
        "Test Report",
        "2026-12-28"
    );

} catch (Error $e) {

    echo "Cannot create ReportExporter: "
        . $e->getMessage() . PHP_EOL;
}

