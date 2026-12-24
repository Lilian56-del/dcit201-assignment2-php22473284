<?php


declare(strict_types=1);

//Student Name: Lilian Dwamena Ampomah
//Student ID: 22473284
//Question num4: Abstraction

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(",", array_map(
            fn($value) => '"' . str_replace('"', '""', (string)$value) . '"',
            $row
        ));
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}
