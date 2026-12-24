<?php
declare(strict_types=1);

//Student Name: Lilian Dwamena Ampomah
//Student ID: 22473284
//Question num4: Abstraction

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . "\n";

        $header .= "| " . implode(" | ", $columns) . " |";

        $separator = "|";

        foreach ($columns as $column) {
            $separator .= " --- |";
        }

        return $header . "\n" . $separator;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}
