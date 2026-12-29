// Name: [Sey Abel Ngigma Mukando] |
// Student ID: [22439898]
// Question 2: Inheritance

<?php
declare(strict_types=1);


require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGB
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);

        if ($storageGB <= 0) {
            throw new InvalidArgumentException('Storage must be greater than zero.');
        }
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Storage: {$this->storageGB} GB";
    }
}
