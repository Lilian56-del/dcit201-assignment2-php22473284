<?php


declare(strict_types=1);

require_once 'Product.php';
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

// Create two food items
$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2026-01-15"
);

$food2 = new FoodItem(
    "Milk Powder",
    85.00,
    "FD-002",
    "2027-12-30"
);

// Create an electronic item
$electronic = new ElectronicItem(
    "Laptop",
    4500.00,
    "EL-001",
    24
);

// Create a smartphone
$phone = new SmartPhone(
    "Samsung Galaxy S25",
    8500.00,
    "SP-001",
    24,
    256
);

// Display product summaries
echo "===== CAMPUS SHOP PRODUCTS =====\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Check food expiry dates
echo "\n===== FOOD EXPIRY CHECK =====\n";

echo "Jasmine Rice expired: ";
var_dump($food1->isExpired("2026-12-24"));

echo "Milk Powder expired: ";
var_dump($food2->isExpired("2026-12-24"));

// Apply discount to smartphone
echo "\n===== SMARTPHONE DISCOUNT =====\n";

echo "Before discount:\n";
echo $phone->getSummary() . "\n";

$phone->applyDiscount(10);

echo "After 10% discount:\n";
echo $phone->getSummary() . "\n";

// Demonstrate inheritance
echo "\n===== INHERITANCE CHECK =====\n";

echo "Is SmartPhone a Product? ";
var_dump($phone instanceof Product);

echo "Is SmartPhone an ElectronicItem? ";
var_dump($phone instanceof ElectronicItem);

echo "SmartPhone parent class: ";
echo get_parent_class($phone) . "\n";


