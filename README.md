
# dcit201-assignment2-php22480297

**Student Name:** Anku Jeremiah Dzidzorm

**Student ID:** 22480297

**Repository Link:** https://github.com/via-efo/dcit201-assignment2-php-22480297

## Question 1: Encapsulation (Student Academic Record)

### How to Run

Open the terminal and chand directory into `q1-encapsulation` inside the `q1-encapsulation` folder and execute:

```bash
php index.php
```

### Output

```text
Student Name: Anku Jeremiah Dzidzorm
Student ID: 22480297

--- Adding Scores ---
bool(true)
bool(true)
bool(true)

--- Testing Invalid Scores ---
bool(false)
bool(false)
bool(false)

--- Academic Summary ---
Course Count: 3
Average: 76.67

--- Grades ---
DCIT 201: A
MATH 122: B+
STAT 112: C+
DCIT 202: N/A

--- Testing Encapsulation ---
Empty name rejected: Name cannot be empty.
Private scores protected: Cannot access private property.
Readonly student ID protected: Cannot modify readonly property.
```

### Answers to README Questions

**1. Difference between private and readonly**

The `private` keyword controls access to a property. A private property can only be accessed directly from within the class where it is declared.

The `readonly` keyword prevents a property from being changed after it has been initialized. It allows the property to be read, but it cannot be reassigned.

**2. Why is $studentId public and readonly while $scores is private?**

The `$studentId` property is public and readonly because the student ID needs to be accessible from outside the class, but it must not be changed after the student record has been created.

The `$scores` property is private because academic scores should be protected from direct modification by other classes. Scores can only be added through the `addScore()` method, which checks that the course code and score are valid and that the course has not already been added.

This demonstrates encapsulation because the class controls how its internal data is accessed and modified.


