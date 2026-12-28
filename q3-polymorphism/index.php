<?php

declare(strict_types=1);

// Name: Anku Jeremiah Dzidzorm
// Student ID: 22480297
// Question 3: Polymorphism

require_once "Network.php";
require_once "PaymentMethod.php";
require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";
require_once "Checkout.php";

// Create payment objects
$payments = [

    new MobileMoney(Network::MTN, "0241234567"),

    new CardPayment("1234567812345678"),

    new CashPayment(),

    new BankTransfer("GCB Bank")
];

// Payment amount
$amount = 200.00;

$totalFees = 0;

// Process each payment
echo "--- CHECKOUT PAYMENTS ---\n";

foreach ($payments as $payment) {

    echo checkout($payment, $amount) . PHP_EOL;

    $totalFees += $payment->getFee($amount);
}

// Print total fees
echo "\nTotal Fees: GHS " . number_format($totalFees, 2) . PHP_EOL;

// Test invalid mobile money number
echo "\n--- INVALID MOBILE MONEY TEST ---\n";

try {

    $invalidPayment = new MobileMoney(
        Network::MTN,
        "123456"
    );

    echo checkout($invalidPayment, $amount);

} catch (InvalidArgumentException $e) {

    echo "Payment rejected: " . $e->getMessage() . PHP_EOL;
}

