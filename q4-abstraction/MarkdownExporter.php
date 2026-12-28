<?php

declare(strict_types=1);

// Name: Anku Jeremiah Dzidzorm
// Student ID: 22480297
// Question 4: Abstraction

require_once "ReportExporter.php";

class MarkdownExporter extends ReportExporter
{

    protected function formatHeader(array $columns): string
    {

        $header = "# " . $this->title . PHP_EOL;

        $header .= "| " . implode(" | ", $columns) . " |" . PHP_EOL;

        $separator = [];

        foreach ($columns as $column) {
            $separator[] = "---";
        }

        $header .= "| " . implode(" | ", $separator) . " |";

        return $header;
    }

    protected function formatRow(array $row): string
    {

        return "| " . implode(" | ", array_values($row)) . " |";
    }

    public function getFileExtension(): string
    {

        return "md";
    }
}

