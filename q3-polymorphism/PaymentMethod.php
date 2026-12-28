<?php

declare(strict_types=1);

// Name: Anku Jeremiah Dzidzorm
// Student ID: 22480297
// Question 3: Polymorphism

interface PaymentMethod
{

    public function getName(): string;

    public function getFee(float $amount): float;
}

