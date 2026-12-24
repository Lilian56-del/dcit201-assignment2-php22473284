Student Name: Lilian Ampomah Dwamena
Student ID: 22473284
Question Num2: Inheritance

## 1. Introduction

This assignment demonstrates inheritance in PHP using a campus shop product management system.

A parent class named `Product` contains common product information and methods. The child classes inherit these properties and methods while adding their own specific features.

## 2. Classes Created

### Product
The parent class contains:
- Protected property `$name`
    - Protected property `$price`
    - Private property `$sku`
- `getSku()` method
- `getPrice()` method
- `getSummary()` method
- `applyDiscount()` method

The `applyDiscount()` method reduces the product price by the specified percentage. Subclasses inherit this method without having to rewrite it.

### FoodItem
This class extends `Product` and introduces an expiry date.

It contains:
- An expiry date property.
- An `isExpired()` method to check whether the food item has expired.
- An overridden `getSummary()` method that includes the expiry date.

### ElectronicItem
This class extends `Product` and introduces a warranty period in months.

It overrides `getSummary()` to include the warranty information.

### SmartPhone
This class extends `ElectronicItem` and introduces storage capacity in gigabytes.

It overrides `getSummary()` to include the smartphone's storage capacity.

## 3. Why SmartPhone Can Access `$this->name` but Not `$this->sku`

The `$name` property is declared as `protected` in the parent class. Protected properties can be accessed within the parent class and its child classes.

Since `SmartPhone` inherits from `ElectronicItem`, which inherits from `Product`, it can access the protected `$name` property.

However, `$sku` is declared as `private` in the `Product` class. Private properties can only be accessed directly within the class where they are declared.

Therefore, `SmartPhone` cannot directly access `$this->sku`. It must use the public `getSku()` method inherited from `Product`.

## 4. Testing the Final Method

The `getSku()` method in `Product` is declared as `final`.

A final method cannot be overridden by a child class.

When an attempt is made to override `getSku()` inside `FoodItem`, PHP produces an error similar to:

```text
Fatal error: Cannot override final method Product::getSku()
```

This demonstrates that the `final` keyword prevents subclasses from changing the implementation of a method.

The attempted override should be removed after testing so that the program can run successfully.

## 5. Note on the getSummary() Method

The assignment describes `getSummary()` as a final method in `Product`, but also requires the child classes to override it.

These two requirements conflict because PHP does not allow a final method to be overridden.

To make the required inheritance and method overriding work, `getSummary()` was left non-final. The `getSku()` and `getPrice()` methods remain final.

## 6. Testing and Results

The `index.php` file was used to test the program.

The tests confirmed that:

- Two food items were created successfully.
- The expiry check correctly identified an expired and an unexpired food item.
- An electronic item and a smartphone were created successfully.
- Product summaries displayed the appropriate information.
- A 10% discount was successfully applied to the smartphone.
- `instanceof` confirmed that a smartphone is both an `ElectronicItem` and a `Product`.
- `get_parent_class()` confirmed that the direct parent class of `SmartPhone` is `ElectronicItem`.

## 7. Conclusion

This assignment demonstrated inheritance, protected and private access modifiers, method overriding, the use of the `final` keyword, and code reuse in PHP.

It also showed how child classes can extend the functionality of a parent class without unnecessarily repeating existing code.