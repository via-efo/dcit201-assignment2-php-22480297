<?php

declare(strict_types=1);

// Name: Anku Jeremiah Dzidzorm
// Student ID: 22480297
// Question 4: Abstraction

trait Timestampable
{

    public function stamp(string $date): string
    {

        return "Generated on " . $date;
    }
}

