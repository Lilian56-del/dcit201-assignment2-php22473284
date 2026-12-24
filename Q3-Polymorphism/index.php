<?php


declare(strict_types=1);

//Student Name: Lilian Dwamena Ampomah
//Student ID: 22473284
// Question 3: Polymorphism


require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

// Checkout function
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Payment Method: " . $method->getName() . "\n"
        . "Amount: GHS " . number_format($amount, 2) . "\n"
        . "Fee: GHS " . number_format($fee, 2) . "\n"
        . "Total: GHS " . number_format($total, 2) . "\n";
}

// Create one of each payment method
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

// Process each payment
$totalFees = 0.0;

echo "===== CHECKOUT PAYMENT METHODS =====\n\n";

foreach ($payments as $payment) {
    echo checkout($payment, 200.00);
    echo "-----------------------------\n";

    $totalFees += $payment->getFee(200.00);
}

// Display total fees
echo "\nTotal of all payment fees: GHS "
    . number_format($totalFees, 2) . "\n";

// Test invalid mobile money number
echo "\n===== INVALID MOBILE MONEY TEST =====\n";

try {
    $invalidPayment = new MobileMoney(
        Network::MTN,
        "123456"
    );

    echo "Invalid phone number was accepted.\n";

} catch (InvalidArgumentException $e) {
    echo "Invalid phone number rejected: "
        . $e->getMessage() . "\n";
}


