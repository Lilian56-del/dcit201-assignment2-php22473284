
# Question 4: Abstraction – Report Exporters

//Student Name: Lilian Dwamena Ampomah
//Student ID: 22473284
//Question num4: Abstraction

## 1. Introduction

This assignment demonstrates abstraction in PHP through a report exporting system.

The system allows lecturers to export student laboratory scores in two formats: CSV for spreadsheets and Markdown for GitHub.

                                                                                                                      Both exporters follow the same export process but use different formatting methods.

## 2. Components Created

### Exportable Interface
The interface defines two methods:
- `export(array $rows): string`
- `getFileExtension(): string`

It establishes the common requirements for all report exporters.

### Timestampable Trait
The trait provides a reusable `stamp()` method.

It returns a message showing when the report was generated.

### ReportExporter Abstract Class
This abstract class implements the `Exportable` interface and uses the `Timestampable` trait.

It contains:
- A title property.
- A date property.
- Abstract `formatHeader()` method.
- Abstract `formatRow()` method.
- `formatFooter()` method.
- Final `export()` method.

### CsvExporter
This class extends `ReportExporter`.

It formats the report using comma-separated values and returns `csv` as its file extension.

### MarkdownExporter
This class also extends `ReportExporter`.

It formats the report as a Markdown heading and table and returns `md` as its file extension.

## 3. Why export() Is Final While formatHeader() and formatRow() Are Abstract

The `export()` method is declared final because the overall export process must remain consistent for every exporter.

It controls the sequence of operations:
1. Build the header.
2. Format each row.
3. Generate the footer.
4. Return the completed report.

Declaring it final prevents child classes from changing this process.

However, `formatHeader()` and `formatRow()` are abstract because different exporters need different formatting styles.

For example, CsvExporter separates values with commas, while MarkdownExporter uses Markdown table formatting.

The child classes must therefore provide their own implementations of these methods.

## 4. Difference Between the Interface, Abstract Class and Trait

### Interface
The `Exportable` interface defines the methods that implementing classes must provide. It establishes a common contract.

### Abstract Class
The `ReportExporter` abstract class provides shared properties and methods while leaving specific formatting details to its child classes.

It also controls the overall export process.

### Trait
The `Timestampable` trait provides a reusable `stamp()` method that can be shared by different classes without requiring inheritance.

In summary:
- The interface defines what a class must do.
- The abstract class provides a shared structure and partial implementation.
- The trait provides reusable functionality.

## 5. Testing and Results

The `index.php` file was used to test the report exporting system.

Three student score records were created and exported using both exporters.

The tests confirmed that:
- The CSV report was generated successfully.
- The Markdown report was generated successfully.
- Both reports displayed the three student records.
- The footer displayed the record count.
- The timestamp showed the report generation date.
- Both files were saved inside the output folder.
- An attempt to instantiate the abstract `ReportExporter` class was caught using try/catch.

## 6. Generated Files

The program generated two files inside the output folder:

- `output/lab_scores.csv`
- `output/lab_scores.md`

The CSV file can be opened using spreadsheet applications, while the Markdown file can be used on GitHub.

## 7. Conclusion

This assignment demonstrated abstraction, interfaces, traits, inheritance and method overriding in PHP.

It showed how a common export process can be shared by different exporters while allowing each exporter to provide its own formatting style.