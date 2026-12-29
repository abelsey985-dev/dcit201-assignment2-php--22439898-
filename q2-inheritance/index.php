// Name: [Sey Abel Ngigma Mukando] |
// Student ID: [22439898]
// Question 2: Inheritance


<?php
declare(strict_types=1);


require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = date('Y-m-d');

$expiredFood = new FoodItem('Yoghurt', 12.50, 'FD-001', '2025-01-01');
$freshFood = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-002', '2027-06-30');
$laptop = new ElectronicItem('Laptop', 4500.00, 'EL-001', 24);
$phone = new SmartPhone('Smartphone', 2800.00, 'EL-002', 12, 256);

echo $expiredFood->getSummary() . "\n";
echo $freshFood->getSummary() . "\n";
echo $laptop->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

echo 'Yoghurt expired? ' . ($expiredFood->isExpired($today) ? 'Yes' : 'No') . "\n";
echo 'Rice expired? ' . ($freshFood->isExpired($today) ? 'Yes' : 'No') . "\n\n";

$phone->applyDiscount(10.0);
echo "Phone after 10% discount:\n";
echo $phone->getSummary() . "\n\n";

echo 'Is SmartPhone a Product? ' . ($phone instanceof Product ? 'Yes' : 'No') . "\n";
echo 'Direct parent of SmartPhone: ' . get_parent_class($phone) . "\n";
