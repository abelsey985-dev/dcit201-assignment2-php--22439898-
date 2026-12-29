// Name: [Sey Abel Ngigma Mukando] 
// Student ID: [22439898]
// Question 3: Polymorphism


<?php
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
        $digits = preg_replace('/\D/', '', $cardNumber);
        if ($digits === null || strlen($digits) < 4) {
            throw new InvalidArgumentException('Card number must contain at least 4 digits.');
        }
        $this->cardNumber = $digits;
    }

    public function getName(): string
    {
        return 'Card ending ' . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
