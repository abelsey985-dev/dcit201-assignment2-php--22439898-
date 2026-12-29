# Question 4 — Abstraction

## Running the program

```bash
php index.php
```

The program creates the `output` directory if necessary and saves `lab-scores.csv` and `lab-scores.md` inside it. Commit both generated files to your repository.

## Why `export()` is final
`export()` contains the common steps: obtain the column names, format each row, and add the footer. Making it final prevents child exporters from changing that shared process. Each exporter only supplies the formatting details.

`formatHeader()` and `formatRow()` are abstract because the parent class cannot know how each file format should look. `CsvExporter` uses comma-separated values, while `MarkdownExporter` uses a heading and a Markdown table.

## Interface, abstract class and trait
- **Interface (`Exportable`):** defines the methods every exporter must provide. It describes what an exporter can do.
- **Abstract class (`ReportExporter`):** provides shared properties and the common export process, while requiring child classes to implement format-specific methods.
- **Trait (`Timestampable`):** provides reusable timestamp functionality. It allows classes to share a method without being part of an inheritance hierarchy.

`ReportExporter` cannot be instantiated because it is abstract. Create an object of `CsvExporter` or `MarkdownExporter` instead.
