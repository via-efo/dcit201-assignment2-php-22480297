<?php

declare(strict_types=1);

// Name: Anku Jeremiah Dzidzorm
// Student ID: 22480297
// Question 4: Abstraction

require_once "Exportable.php";

function saveReport(
    Exportable $e,
    array      $rows,
    string     $basename
): string
{

    $folder = __DIR__ . "/output";

    // Create output folder if it does not exist
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $extension = $e->getFileExtension();

    $filePath = $folder . "/" . $basename . "." . $extension;

    // Save the exported report
    $result = file_put_contents($filePath, $e->export($rows));

    if ($result === false) {
        throw new RuntimeException("Could not save the report.");
    }

    return "output/" . $basename . "." . $extension;
}

