# Question 2 — Inheritance

## Running the program

```bash
php index.php
```

## Why SmartPhone can use `$this->name` but not `$this->sku`
`$name` is protected in `Product`. Protected properties are available inside the class and its child classes, so `SmartPhone` can access it through inheritance.

`$sku` is private in `Product`. A private property can only be accessed directly inside `Product`, not inside `ElectronicItem` or `SmartPhone`. Child classes must use the public `getSku()` method instead.

## Why `getSku()` cannot be overridden
`getSku()` is declared `final` in `Product`. PHP therefore prevents a child class from declaring another method with that name. If you add this method inside `FoodItem`:

```php
public function getSku(): string
{
    return 'MY-SKU';
}
```

PHP reports a fatal error similar to:

```text
Fatal error: Cannot override final method Product::getSku()
```

The exact file path and line number depend on your computer.

## Important note about the wording of the question
The question says `getSummary()` must be `final` in `Product`, but it also requires `FoodItem` and `ElectronicItem` to override it, and `SmartPhone` to build on the parent summary. PHP does not allow a final method to be overridden. This solution keeps `getSku()` and `getPrice()` final, but leaves `getSummary()` non-final so all the required subclass summaries work. Confirm this interpretation with your lecturer.

`applyDiscount()` is written once in `Product`; the child classes inherit and use it without rewriting it.
