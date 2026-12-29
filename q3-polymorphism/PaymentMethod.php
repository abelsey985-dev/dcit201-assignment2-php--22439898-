// Name: [Sey Abel Ngigma Mukando] 
// Student ID: [22439898]
// Question 3: Polymorphism

<?php
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
