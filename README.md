# PHP Object-Oriented Programming Assignment

Name: Sey Abel Ngigma Mukando
Student ID: 22439898


Question 1: Encapsulation.
## Private versus readonly
- `private` controls **visibility**. A private property can only be accessed by methods inside the class. The `$scores` array is private so outside code cannot directly add, remove or change marks. Scores must go through `addScore()`, which validates them.
- `readonly` controls **modification** after initialization. The public `$studentId` can be read from outside the class, but it cannot be reassigned after the constructor sets it.

The ID is public and readonly because other parts of the program need to identify the student, but the ID must not change. The scores are private because every score must pass the class's validation rules.

## Tests
The test program demonstrates valid scores, invalid scores, duplicate courses, invalid course codes, average and grades. It also catches the errors caused by an empty name, outside access to `$scores`, and an attempt to change `$studentId`.


Question 2: Inheritance
$name` is protected in `Product`. Protected properties are available inside the class and its child classes, so `SmartPhone` can access it through inheritance.

`$sku` is private in `Product`. A private property can only be accessed directly inside `Product`, not inside `ElectronicItem` or `SmartPhone`. Child classes must use the public `getSku()` method instead.

## Why `getSku()` cannot be overridden
`getSku()` is declared `final` in `Product`. PHP therefore prevents a child class from declaring another method with that name. If you add this method inside `FoodItem`:


Question 3: Polymorphism
## How checkout demonstrates polymorphism
`checkout()` accepts any object that implements `PaymentMethod`. It always calls `getName()` and `getFee()`. Each payment class supplies its own implementation, so the same checkout function produces the correct name and fee for mobile money, card, cash and bank transfer. The function does not need to identify the object's class.

To add a gift voucher, create a `GiftVoucher` class that implements `PaymentMethod` and write its own `getName()` and `getFee()` methods. Add a `GiftVoucher` object to the payments array. The existing `checkout()` function and the existing payment classes do not need to change.


Question 4: Abstraction
## Why `export()` is final
`export()` contains the common steps: obtain the column names, format each row, and add the footer. Making it final prevents child exporters from changing that shared process. Each exporter only supplies the formatting details.

`formatHeader()` and `formatRow()` are abstract because the parent class cannot know how each file format should look. `CsvExporter` uses comma-separated values, while `MarkdownExporter` uses a heading and a Markdown table.

## Interface, abstract class and trait
- **Interface (`Exportable`):** defines the methods every exporter must provide. It describes what an exporter can do.
- **Abstract class (`ReportExporter`):** provides shared properties and the common export process, while requiring child classes to implement format-specific methods.
- **Trait (`Timestampable`):** provides reusable timestamp functionality. It allows classes to share a method without being part of an inheritance hierarchy.
