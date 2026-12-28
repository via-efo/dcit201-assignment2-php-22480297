<?php

declare(strict_types=1);

// Name: Anku Jeremiah Dzidzorm
// Student ID: 22480297
// Question 2: Inheritance

require_once "Product.php";
require_once "FoodItem.php";
require_once "ElectronicItem.php";
require_once "SmartPhone.php";
//Food Items
$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2025-10-01"
);

$food2 = new FoodItem(
    "Milk Powder",
    85.00,
    "FD-002",
    "2027-06-30"
);

// Electronic Items
$electronic = new ElectronicItem(
    "Laptop",
    6500.00,
    "EL-001",
    24
);

// Smartphone
$phone = new SmartPhone(
    "Samsung Galaxy",
    8500.00,
    "SP-001",
    12,
    256
);

// Print product summaries
echo "--- PRODUCT SUMMARIES ---\n";

echo $food1->getSummary() . PHP_EOL;
echo $food2->getSummary() . PHP_EOL;
echo $electronic->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

// Check food expiry dates
echo "\n--- FOOD EXPIRY CHECK ---\n";

$today = "2026-12-28";

echo "Jasmine Rice expired: ";
var_dump($food1->isExpired($today));

echo "Milk Powder expired: ";
var_dump($food2->isExpired($today));

// Apply discount to smartphone
echo "\n--- SMARTPHONE DISCOUNT ---\n";

$phone->applyDiscount(10);

echo "New phone price: GHS "
    . number_format($phone->getPrice(), 2) . PHP_EOL;

echo $phone->getSummary() . PHP_EOL;

// Check inheritance
echo "\n--- INHERITANCE CHECK ---\n";

echo "Is SmartPhone a Product? ";
var_dump($phone instanceof Product);

echo "Is SmartPhone an ElectronicItem? ";
var_dump($phone instanceof ElectronicItem);

echo "Direct parent of SmartPhone: "
    . get_parent_class($phone) . PHP_EOL;

echo "Parent of ElectronicItem: "
    . get_parent_class(ElectronicItem::class) . PHP_EOL;

