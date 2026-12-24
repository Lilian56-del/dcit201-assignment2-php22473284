<?php


declare(strict_types=1);
//Student Name: Lilian Dwamena Ampomah
//Student ID: 22473284
//Question num4: Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}
