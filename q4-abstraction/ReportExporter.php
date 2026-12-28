<?php

declare(strict_types=1);

// Name: Anku Jeremiah Dzidzorm
// Student ID: 22480297
// Question 4: Abstraction

require_once "Exportable.php";
require_once "Timestampable.php";

abstract class ReportExporter implements Exportable
{

    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date)
    {

        $this->title = $title;
        $this->date = $date;
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    public function formatFooter(int $count): string
    {

        return "Total Records: " . $count . PHP_EOL
            . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {

        $output = "";

        // Get column names from the first row
        $columns = [];

        if (count($rows) > 0) {
            $columns = array_keys($rows[0]);
        }

        // Add the header
        $output .= $this->formatHeader($columns) . PHP_EOL;

        // Add each row
        foreach ($rows as $row) {
            $output .= $this->formatRow($row) . PHP_EOL;
        }

        // Add the footer
        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}

