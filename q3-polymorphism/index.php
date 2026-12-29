// Name: [Sey Abel Ngigma Mukando] 
// Student ID: [22439898]
// Question 3: Polymorphism

<?php
declare(strict_types=1);


require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$payments = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111 1111 1111 1234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.00;
$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, $amount) . "\n";
    $totalFees += $payment->getFee($amount);
}

echo "\nTotal of all fees: GHS " . number_format($totalFees, 2) . "\n";

echo "\nTesting invalid mobile money number:\n";
try {
    $invalidPayment = new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $error) {
    echo "Rejected: {$error->getMessage()}\n";
}
