# Question 3 — Polymorphism

## Running the program

```bash
php index.php
```

Use PHP 8.1 or later because the solution uses a backed enum.

## How checkout demonstrates polymorphism
`checkout()` accepts any object that implements `PaymentMethod`. It always calls `getName()` and `getFee()`. Each payment class supplies its own implementation, so the same checkout function produces the correct name and fee for mobile money, card, cash and bank transfer. The function does not need to identify the object's class.

To add a gift voucher, create a `GiftVoucher` class that implements `PaymentMethod` and write its own `getName()` and `getFee()` methods. Add a `GiftVoucher` object to the payments array. The existing `checkout()` function and the existing payment classes do not need to change.
