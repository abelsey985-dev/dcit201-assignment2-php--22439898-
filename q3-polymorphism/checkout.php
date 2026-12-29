// Name: [Sey Abel Ngigma Mukando] 
// Student ID: [22439898]
// Question 3: Polymorphism

<?php
declare(strict_types=1);


require_once __DIR__ . '/PaymentMethod.php';

function checkout(PaymentMethod $method, float $amount): string
{
    if ($amount < 0) {
        throw new InvalidArgumentException('Amount cannot be negative.');
    }

    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "%s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f",
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}
