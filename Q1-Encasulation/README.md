//STUDENT NAME: LILIAN AMPOMAH DWAMENA
//STUDENT ID: 22473284
//QUESTION NUM1: Ecapsulation

## 1. Project Description

This project demonstrates the concept of encapsulation in PHP using a StudentRecord class.
The class securely stores a student's academic information and course scores while controlling access to sensitive data.

## 2. Class Implementation

The `StudentRecord` class contains:

- A public readonly student ID.
- A private student name.
- A private array for storing course scores.
- Methods for adding and validating course scores.
- Methods for retrieving scores, counting courses and calculating averages.
- A method for assigning grades using a match expression.

## 3. Difference Between Private and Readonly

**Private:** The private keyword restricts access to a property or method from outside the class. A private property can only be accessed directly within the class where it is declared.

**Readonly:** The readonly keyword allows a property to be initialized once and prevents it from being modified afterward. It can still be accessed from outside the class if it is public.

## 4. Why Student ID Is Public Readonly

The `$studentId` property is declared as public readonly because the student ID should be accessible from outside the class but must not be changed after the student record has been created. This protects the student's identity from accidental modification.

## 5. Why Scores Are Private

The `$scores` property is declared as private because course scores should not be accessed or modified directly from outside the class. Instead, scores are added through the `addScore()` method, which validates the course code, checks that the score is between 0 and 100, and prevents duplicate courses.

This ensures data security and maintains the integrity of the student's academic record.

## 6. Testing

The `index.php` file was used to test the StudentRecord class.

The tests included:

- Creating a student record.
- Successfully adding valid course scores.
- Rejecting scores above 100.
- Rejecting duplicate courses.
- Rejecting incorrectly formatted course codes.
- Calculating the average score.
- Displaying course grades.
- Returning N/A for courses that have not been added.
- Rejecting an empty student name using try/catch.
- Preventing external access to the private scores property.
- Preventing modification of the readonly student ID.

## 7. Conclusion

The project successfully demonstrates encapsulation in PHP.
It shows how private and readonly properties help protect data and how validation methods ensure that only valid academic records are maintained.<?php
