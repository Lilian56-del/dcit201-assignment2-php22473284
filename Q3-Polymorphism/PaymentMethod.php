<?php


declare(strict_types=1);

//Student Name: Lilian Dwamena Ampomah
//Student ID: 22473284
// Question 3: Polymorphism


interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
