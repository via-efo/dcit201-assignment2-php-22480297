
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



## Question 3: Polymorphism (Checkout Payment Methods)

### How to Run

Open the terminal inside the `q3-polymorphism` folder and execute:

```bash
php index.php
```

### Program Output

```text
--- CHECKOUT PAYMENTS ---
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total Fees: GHS 10.50

--- INVALID MOBILE MONEY TEST ---
Payment rejected: Phone number must contain 10 digits starting with 0.
```

### Answers to README Questions

**1. Explain how checkout() gives a different result for each object although its code never changes.**

The checkout() function gives different results because of polymorphism.

All four payment classes implement the PaymentMethod interface, which requires them to provide the getName() and getFee() methods.

Although checkout() accepts the general PaymentMethod type, each payment object has its own implementation of these methods.

When checkout() calls getName() and getFee(), PHP automatically uses the implementation belonging to the actual object passed to the function.

For example, MobileMoney calculates a fee of 1%, CardPayment calculates 2.5%, CashPayment charges nothing, and BankTransfer charges a fixed GHS 3.50.

Therefore, the same checkout() function can process different payment methods without changing its code or checking the type of object it receives.

**2. What would you need to add, and what would you not need to change, to support a new payment type such as a gift voucher?**

To support a new payment method such as a gift voucher, I would create a new GiftVoucher class that implements the PaymentMethod interface.

The class would provide its own implementations of getName() and getFee() according to the gift voucher's requirements.

I would not need to change the existing checkout() function because it already accepts any object that implements PaymentMethod.

I would also not need to change the existing payment classes. I would only add the new class and include its object in the payments array.

This demonstrates that polymorphism makes the program easier to extend without modifying the existing checkout functionality.



## Question 4: Abstraction (Report Exporters)

### Program Output

```text
--- CSV REPORT ---
Name,Student ID,Course,Score
Ama Mensah,12345678,DCIT 201,85
Kofi Mensah,23456789,MATH 122,78
Akosua Brown,34567890,STAT 112,67
Total Records: 3
Generated on 2026-12-28

--- MARKDOWN REPORT ---
# Student Lab Scores
| Name | Student ID | Course | Score |
| --- | --- | --- | --- |
| Ama Mensah | 12345678 | DCIT 201 | 85 |
| Kofi Mensah | 23456789 | MATH 122 | 78 |
| Akosua Brown | 34567890 | STAT 112 | 67 |
Total Records: 3
Generated on 2026-12-28

--- SAVING REPORTS ---
CSV saved to: output/student_scores.csv
Markdown saved to: output/student_scores.md

--- ABSTRACT CLASS TEST ---
Cannot create ReportExporter: Cannot instantiate abstract class ReportExporter
```

### Answers to README Questions

**1. Explain why export() is final while formatHeader() and formatRow() are abstract.**

The `export()` method is declared final because the general exporting process should remain the same for all report exporters. It follows the same steps by generating the header, processing each row and adding the footer. Making it final prevents subclasses from changing this process.

The `formatHeader()` and `formatRow()` methods are abstract because different exporters need different formatting methods. For example, CsvExporter separates values with commas, while MarkdownExporter uses headings and Markdown table formatting.

This allows each subclass to provide its own formatting without changing the general exporting process.

**2. Compare the roles of the interface, abstract class and trait in your solution.**

The **Exportable interface** defines the methods that every exporter must provide. It ensures that each exporter has an `export()` method and a `getFileExtension()` method.

The **ReportExporter abstract class** provides the common structure and exporting process. It implements the Exportable interface, uses the Timestampable trait and contains the shared title, date and footer functionality. It also declares abstract formatting methods that its subclasses must implement.

The **Timestampable trait** provides the reusable `stamp()` method, which adds the generation date to the report. It allows the timestamp functionality to be reused without creating another parent class.

Therefore, the interface defines what an exporter must do, the abstract class provides the common implementation, and the trait provides reusable functionality

