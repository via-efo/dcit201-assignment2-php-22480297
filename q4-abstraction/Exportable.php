<?php

declare(strict_types=1);

// Name: Anku Jeremiah Dzidzorm
// Student ID: 22480297
// Question 4: Abstraction

interface Exportable
{

    public function export(array $rows): string;

    public function getFileExtension(): string;
}

