# Question 1 — Encapsulation

## Running the program
From this folder, run:

```bash
php index.php
```

Use PHP 8.1 or later because this solution uses a `readonly` promoted property.

## Private versus readonly
- `private` controls **visibility**. A private property can only be accessed by methods inside the class. The `$scores` array is private so outside code cannot directly add, remove or change marks. Scores must go through `addScore()`, which validates them.
- `readonly` controls **modification** after initialization. The public `$studentId` can be read from outside the class, but it cannot be reassigned after the constructor sets it.

The ID is public and readonly because other parts of the program need to identify the student, but the ID must not change. The scores are private because every score must pass the class's validation rules.

## Tests
The test program demonstrates valid scores, invalid scores, duplicate courses, invalid course codes, average and grades. It also catches the errors caused by an empty name, outside access to `$scores`, and an attempt to change `$studentId`.

Replace the name and student ID comments at the top of each PHP file with your own details.
