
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


## Question 2: Inheritance (Campus Shop Products)


### Program Output

```text
--- PRODUCT SUMMARIES ---
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expiry Date: 2025-10-01
Milk Powder (FD-002) - GHS 85.00 - Expiry Date: 2027-06-30
Laptop (EL-001) - GHS 6,500.00 - Warranty: 24 months
Samsung Galaxy (SP-001) - GHS 8,500.00 - Warranty: 12 months - Storage: 256GB

--- FOOD EXPIRY CHECK ---
Jasmine Rice expired: bool(true)
Milk Powder expired: bool(false)

--- SMARTPHONE DISCOUNT ---
New phone price: GHS 7,650.00
Samsung Galaxy (SP-001) - GHS 7,650.00 - Warranty: 12 months - Storage: 256GB

--- INHERITANCE CHECK ---
Is SmartPhone a Product? bool(true)
Is SmartPhone an ElectronicItem? bool(true)
Direct parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Answers to README Questions

**1. Explain why SmartPhone can use `$this->name` but not `$this->sku`.**

The `$name` property is declared as protected in the Product class. This means that it can be accessed within the Product class and its subclasses.

However, the `$sku` property is declared as private. This means that it can only be accessed directly within the Product class where it was declared.

Therefore, SmartPhone can access `$this->name` directly but cannot access `$this->sku` directly. However, it can obtain the SKU by calling the inherited `getSku()` method.

**2. Attempting to override getSku() in FoodItem**

I tried adding the following method inside the FoodItem class:

```php
public function getSku(): string {
    return "Food SKU";
}
```

The PHP compiler produces an error similar to:

```text
PHP Fatal error: Cannot override final method Product::getSku()
```

**Explanation:**

The error occurs because the `getSku()` method was declared as final in the Product class.

In PHP, a final method cannot be overridden by a child class. This means that FoodItem cannot provide its own implementation of `getSku()`.

The purpose of using final is to prevent subclasses from changing the implementation of certain methods inherited from the parent class.

### Note on getSummary()

The assignment states that Product's `getSummary()` should be final, but it also requires FoodItem, ElectronicItem and SmartPhone to override that method.

Since PHP does not allow a final method to be overridden, I removed the final keyword from `getSummary()` so that the required subclass summaries could work. The `getSku()` and `getPrice()` methods remain final.

