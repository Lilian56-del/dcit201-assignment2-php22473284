
# Question 3: Polymorphism – Checkout Payment Methods

//Student Name: Lilian Dwamena Ampomah
//Student ID: 22473284
// Question 3: Polymorphism

## 1. Introduction

This assignment demonstrates polymorphism in PHP through an online checkout system that supports different payment methods.

The system accepts Mobile Money, Card Payment, Cash Payment and Bank Transfer. Each payment class implements the same `PaymentMethod` interface but provides its own implementation of the required methods.

## 2. Components Created

### Network Enum
A backed enum named `Network` was created with three cases:
- MTN
- Telecel
- AirtelTigo

It represents the available mobile money networks.

### PaymentMethod Interface
The interface defines two methods:
- `getName(): string`
- `getFee(float $amount): float`

Every payment class must implement these methods.

### MobileMoney
- Accepts a network and phone number.
- Validates that the phone number contains exactly 10 digits and starts with 0.
- Charges a 1% transaction fee.

### CardPayment
- Accepts a card number.
- Displays only the last four digits of the card number.
- Charges a 2.5% transaction fee.

### CashPayment
- Implements the payment interface.
- Charges no transaction fee.

### BankTransfer
- Accepts a bank name.
- Charges a fixed fee of GHS 3.50.

## 3. The Checkout Function

The `checkout()` function accepts a `PaymentMethod` object and an amount.

It calculates the payment fee, adds it to the original amount and returns the payment details, including:
- Payment method name.
- Original amount.
- Transaction fee.
- Total amount payable.

The function does not use `if`, `switch` or `instanceof` to identify the payment class.

## 4. How Polymorphism Works

Polymorphism allows objects of different classes to be treated through a common interface.

The `checkout()` function accepts any object that implements the `PaymentMethod` interface.

Although all payment objects are passed to the same function, each object produces a different result because each class provides its own implementation of `getName()` and `getFee()`.

For example:
    - Mobile Money calculates a 1% fee.
- Card Payment calculates a 2.5% fee.
- Cash Payment returns zero fee.
- Bank Transfer returns a fixed fee of GHS 3.50.

The checkout function itself never changes. The different results come from the individual payment objects.

## 5. Supporting a New Payment Type

To support a new payment type such as a Gift Voucher, I would create a new class called `GiftVoucher` that implements the `PaymentMethod` interface.

The new class would implement:
- `getName()` to return the gift voucher's name.
- `getFee()` to calculate the gift voucher's transaction fee.

I would not need to change the existing `checkout()` function or the existing payment classes.

This makes the system flexible and easier to extend.

## 6. Testing and Results

The `index.php` file was used to test the payment system.

One object of each payment type was added to an array and processed using the same checkout function for GHS 200.

                                                                                                         The expected results were:

| Payment Method | Fee | Total |
|---|---:|---:|
| Mobile Money | GHS 2.00 | GHS 202.00 |
| Card Payment | GHS 5.00 | GHS 205.00 |
| Cash Payment | GHS 0.00 | GHS 200.00 |
| Bank Transfer | GHS 3.50 | GHS 203.50 |

The total of all payment fees was GHS 10.50.

A try/catch block was also used to confirm that an invalid mobile money number is rejected with an `InvalidArgumentException`.

## 7. Conclusion

This assignment demonstrated polymorphism, interfaces, backed enums, exception handling and code reusability in PHP.

It showed how different payment classes can implement a common interface and work with one checkout function without requiring the function to know their specific class types.