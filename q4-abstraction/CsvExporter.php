<?php

declare(strict_types=1);

// Name: Anku Jeremiah Dzidzorm
// Student ID: 22480297
// Question 4: Abstraction

require_once "ReportExporter.php";

class CsvExporter extends ReportExporter
{

    protected function formatHeader(array $columns): string
    {

        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {

        return implode(",", array_values($row));
    }

    public function getFileExtension(): string
    {

        return "csv";
    }
}

