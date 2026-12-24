<?php


declare(strict_types=1);

// Question 2: Inheritance
// Child Class: SmartPhone

class SmartPhone extends ElectronicItem
{
    private int $storageGB;

    public function __construct(
        string $name,
        float  $price,
        string $sku,
        int    $warrantyMonths,
        int    $storageGB
    )
    {
        parent::__construct(
            $name,
            $price,
            $sku,
            $warrantyMonths
        );

        $this->storageGB = $storageGB;
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Storage: " . $this->storageGB . "GB";
    }
}
