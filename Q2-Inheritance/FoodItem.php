<?php


declare(strict_types=1);

// Question 2: Inheritance
// Child Class: FoodItem

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(
        string $name,
        float  $price,
        string $sku,
        string $expiryDate
    )
    {
        parent::__construct($name, $price, $sku);

        $date = DateTime::createFromFormat('!Y-m-d', $expiryDate);

        if (!$date || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException(
                "Expiry date must be in Y-m-d format."
            );
        }

        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Expiry Date: " . $this->expiryDate;
    }
}
