\# DCIT201 – PHP Object-Oriented Programming Assignment 2



\## Student Information



\- \*\*Full Name:\*\* Lilian Ampomah Dwamena

\- \*\*Student ID:\*\* 22473284

\- \*\*Course:\*\* DCIT201 – Programming II

\- \*\*Programming Language:\*\* PHP

\- \*\*GitHub Repository:\*\* https://github.com/Lilian56-del/dcit201-assignment2-php22473284



\## Project Overview



This repository contains my solutions to the four questions in the DCIT201 PHP Object-Oriented Programming Assignment 2.



The assignment demonstrates the four major principles and features of Object-Oriented Programming:



1\. Encapsulation

2\. Inheritance

3\. Polymorphism

4\. Abstraction



\## Requirements



\- PHP 8.1 or later

\- A terminal or command prompt

\- A code editor such as IntelliJ IDEA or Visual Studio Code



\## How to Run the Programs



Open PowerShell in the root directory of the repository and execute each command separately.



\### Question 1 – Encapsulation



```text

php .\\Q1-Encasulation\\Index.php

```



\### Question 2 – Inheritance



```text

php .\\Q2-Inheritance\\index.php

```



\### Question 3 – Polymorphism



```text

php .\\Q3-Polymorphism\\index.php

```



\### Question 4 – Abstraction



```text

php .\\Q4-Abstraction\\index.php

```



\---



\# QUESTION 1: ENCAPSULATION – STUDENT ACADEMIC RECORD



\## Description



This question implements a Student Academic Record system using encapsulation.



The `StudentRecord` class protects student information and course scores using private and readonly properties. Scores are added through a method that validates the course code, score range and duplicate courses.



\### Key Concepts Demonstrated



\- Private properties

\- Readonly properties

\- Public methods

\- Data validation

\- Exception handling

\- Encapsulation and data protection



\## Program Output



```text

===== STUDENT ACADEMIC RECORD =====

Student ID: 22473284

Student Name: Lilian Ampomah Dwamena



===== ADDING VALID SCORES =====

bool(true)

bool(true)

bool(true)

bool(true)



===== TESTING INVALID SCORE =====

bool(false)



===== TESTING DUPLICATE COURSE =====

bool(false)



===== TESTING INVALID COURSE CODE =====

bool(false)



===== COURSE INFORMATION =====

Number of Courses: 4

Average Score: 80



===== COURSE GRADES =====

DCIT 201: A

DCIT 202: B+

MATH 123: A

STAT 101: C+

DCIT 204: N/A



===== TESTING EMPTY NAME =====

Error: Student name cannot be empty.



===== TESTING PRIVATE SCORES =====

Error: Private scores cannot be accessed externally.



===== TESTING READONLY STUDENT ID =====

Error: Student ID cannot be changed.

```



\## README Questions and Answers



\*\*1. How does encapsulation protect student data?\*\*



Encapsulation protects student data by restricting direct access to sensitive properties. Private properties can only be accessed through methods provided by the class. This prevents unauthorized changes and ensures that data validation is performed before scores are stored.



\*\*2. Why is the student ID readonly?\*\*



The student ID is readonly because it should be initialized once and should not be changed afterward. This protects the identity of the student from accidental or unauthorized modification.



\*\*3. Why are course scores private?\*\*



Course scores are private to protect the integrity of academic records. Users cannot directly manipulate the scores. They must use the `addScore()` method, which validates the course code, checks that the score is between 0 and 100, and prevents duplicate courses.



\*\*4. What tests were performed?\*\*



The program tests valid scores, invalid scores, duplicate courses, invalid course codes, average score calculation, grade assignment, missing course grades, empty student names, private property access and readonly property modification.



\---



\# QUESTION 2: INHERITANCE – CAMPUS SHOP PRODUCTS



\## Description



This question implements a Campus Shop Product Management System using inheritance.



A parent class called `Product` contains common product information. The child classes `FoodItem` and `ElectronicItem` inherit from it. A further subclass, `SmartPhone`, extends `ElectronicItem`.



\### Key Concepts Demonstrated



\- Parent and child classes

\- Inheritance

\- Protected and private properties

\- Method overriding

\- Final methods

\- Multilevel inheritance

\- Code reusability



\## Program Output



```text

===== CAMPUS SHOP PRODUCTS =====

Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-01-15

Milk Powder (FD-002) - GHS 85.00 | Expiry Date: 2027-12-30

Laptop (EL-001) - GHS 4,500.00 | Warranty: 24 months

Samsung Galaxy S25 (SP-001) - GHS 8,500.00 | Warranty: 24 months | Storage: 256GB



===== FOOD EXPIRY CHECK =====

Jasmine Rice expired: bool(true)

Milk Powder expired: bool(false)



===== SMARTPHONE DISCOUNT =====

Before discount:

Samsung Galaxy S25 (SP-001) - GHS 8,500.00 | Warranty: 24 months | Storage: 256GB

After 10% discount:

Samsung Galaxy S25 (SP-001) - GHS 7,650.00 | Warranty: 24 months | Storage: 256GB



===== INHERITANCE CHECK =====

Is SmartPhone a Product? bool(true)

Is SmartPhone an ElectronicItem? bool(true)

SmartPhone parent class: ElectronicItem

```



\## README Questions and Answers



\*\*1. What is the purpose of the Product parent class?\*\*



The `Product` class provides common properties and methods shared by all products. It contains product information such as name, price and SKU. This reduces code duplication and allows child classes to reuse common functionality.



\*\*2. What is the difference between private and protected properties?\*\*



Private properties can only be accessed within the class where they are declared. Protected properties can be accessed within the declaring class and its subclasses.



\*\*3. Why can SmartPhone access the product name but not the SKU directly?\*\*



The product name is protected, so subclasses can access it. The SKU is private, so it cannot be accessed directly by child classes. The subclass must use the public getter method `getSku()`.



\*\*4. What is the purpose of a final method?\*\*



A final method prevents subclasses from overriding it. This helps preserve important functionality and ensures that child classes cannot change the method's implementation.



\*\*5. Why is getSummary() not final?\*\*



The `getSummary()` method is not final because the assignment requires child classes to override it to display their additional information.



\*\*6. What tests were performed?\*\*



The program tests food products, expiry dates, electronic products, smartphone inheritance, product discounts, `instanceof` checks and parent-class identification.



\---



\# QUESTION 3: POLYMORPHISM – CHECKOUT PAYMENT METHODS



\## Description



This question implements a Checkout Payment System using polymorphism.



A common `PaymentMethod` interface defines the methods that all payment classes must implement. The different payment methods calculate their transaction fees differently while following the same interface.



\### Payment Classes



\- `MobileMoney`

\- `CardPayment`

\- `CashPayment`

\- `BankTransfer`



\### Key Concepts Demonstrated



\- Interfaces

\- Polymorphism

\- Method implementation

\- Enums

\- Input validation

\- Reusable methods



\## Program Output



```text

===== CHECKOUT PAYMENT METHODS =====



Payment Method: MTN Mobile Money (0241234567)

Amount: GHS 200.00

Fee: GHS 2.00

Total: GHS 202.00

\-----------------------------

Payment Method: Card ending in 3456

Amount: GHS 200.00

Fee: GHS 5.00

Total: GHS 205.00

\-----------------------------

Payment Method: Cash Payment

Amount: GHS 200.00

Fee: GHS 0.00

Total: GHS 200.00

\-----------------------------

Payment Method: GCB Bank Transfer

Amount: GHS 200.00

Fee: GHS 3.50

Total: GHS 203.50

\-----------------------------



Total of all payment fees: GHS 10.50



===== INVALID MOBILE MONEY TEST =====

Invalid phone number rejected: Phone number must be 10 digits starting with 0.

```



\## README Questions and Answers



\*\*1. How does polymorphism work in the checkout system?\*\*



Polymorphism allows different payment objects to be treated through the same `PaymentMethod` interface. Each payment class implements its own version of the required methods, allowing the checkout system to process different payment types consistently.



\*\*2. What is the purpose of the PaymentMethod interface?\*\*



The interface defines a common contract that all payment classes must follow. Each class must implement the methods declared in the interface.



\*\*3. Why is the checkout method reusable?\*\*



The checkout method accepts any object implementing `PaymentMethod`. This means new payment methods can be introduced without changing the checkout method.



\*\*4. How would you add a new payment method?\*\*



A new class, such as `GiftVoucher`, can implement the `PaymentMethod` interface and provide its own implementations of the required methods. The existing checkout method can process it without modification.



\*\*5. What tests were performed?\*\*



The program tests mobile money, card payment, cash payment and bank transfer using an amount of GHS 200. It also calculates the total payment fees and tests invalid mobile money phone numbers.



\---



\# QUESTION 4: ABSTRACTION – REPORT EXPORTERS



\## Description



This question implements a Report Exporting System using abstraction.



The system uses an `Exportable` interface, a `Timestampable` trait and an abstract class called `ReportExporter`. Two concrete classes, `CsvExporter` and `MarkdownExporter`, provide different report formats.



\### Key Concepts Demonstrated



\- Interfaces

\- Abstract classes

\- Abstract methods

\- Traits

\- Method overriding

\- Final methods

\- File handling



\## Program Output



```text

===== CSV REPORT =====

Student ID,Student Name,Course,Score

"22473284","Lilian Ampomah Dwamena","DCIT 201","85"

"22453344","Student Two","DCIT 201","78"

"22412345","Student Three","DCIT 201","92"

Total records: 3

Generated on 2026-12-24



===== MARKDOWN REPORT =====

\# Lab Scores Report

| Student ID | Student Name | Course | Score |

| --- | --- | --- | --- |

| 22473284 | Lilian Ampomah Dwamena | DCIT 201 | 85 |

| 22453344 | Student Two | DCIT 201 | 78 |

| 22412345 | Student Three | DCIT 201 | 92 |

Total records: 3

Generated on 2026-12-24



===== SAVING REPORTS =====

CSV saved to: Q4-Abstraction/output/lab\_scores.csv

Markdown saved to: Q4-Abstraction/output/lab\_scores.md



===== ABSTRACT CLASS TEST =====

ReportExporter cannot be instantiated: Cannot instantiate abstract class ReportExporter

```



\## README Questions and Answers



\*\*1. What is the purpose of the Exportable interface?\*\*



The `Exportable` interface defines a contract for classes that export reports. It requires implementing classes to provide the necessary export functionality and file extension.



\*\*2. What is the purpose of the Timestampable trait?\*\*



The `Timestampable` trait provides reusable timestamp functionality. It allows classes to include date and time information without duplicating code.



\*\*3. What is the purpose of the ReportExporter abstract class?\*\*



The abstract class provides shared report-exporting functionality. It implements the interface, uses the timestamp trait and defines the structure for exporting reports. It also declares abstract methods that child classes must implement.



\*\*4. Why is the export() method final?\*\*



The `export()` method is final to preserve the overall exporting sequence and prevent subclasses from changing the main export process.



\*\*5. What is the difference between an interface and an abstract class?\*\*



An interface defines a contract that implementing classes must follow. An abstract class can provide shared properties and implemented methods while also declaring abstract methods that subclasses must complete.



\*\*6. What tests were performed?\*\*



The program tests CSV report generation, Markdown report generation, exporting three student records, counting records, adding timestamps, saving reports to files and preventing direct instantiation of the abstract class.



\---



\# AI TOOL USE DECLARATION



I used ChatGPT as a learning and development assistant during this assignment.



It assisted me in understanding Object-Oriented Programming concepts, reviewing code, troubleshooting errors, testing program functionality and preparing documentation.



I worked through the implementation and testing of the programs, made corrections where necessary and verified that the four questions executed successfully.



\## Conclusion



This assignment helped me strengthen my understanding of PHP Object-Oriented Programming. Through the four questions, I gained practical experience with encapsulation, inheritance, polymorphism and abstraction, as well as validation, exception handling, interfaces, traits and file handling.



\*\*GitHub Repository:\*\* https://github.com/Lilian56-del/dcit201-assignment2-php22473284

