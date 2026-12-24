<?php


declare(strict_types=1);

// Question 2: Inheritance
// Child Class: ElectronicItem

class ElectronicItem extends Product
{
    protected int $warrantyMonths;

    public function __construct(
        string $name,
        float  $price,
        string $sku,
        int    $warrantyMonths
    )
    {
        parent::__construct($name, $price, $sku);

        $this->warrantyMonths = $warrantyMonths;
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Warranty: " . $this->warrantyMonths . " months";
    }
}
