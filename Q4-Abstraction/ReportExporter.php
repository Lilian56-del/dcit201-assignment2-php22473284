<?php
declare(strict_types=1);

//Student Name: Lilian Dwamena Ampomah
//Student ID: 22473284
//Question num4: Abstraction

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date)
    {
        $this->title = $title;
        $this->date = $date;
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Total records: " . $count . "\n"
            . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $columns = !empty($rows) ? array_keys($rows[0]) : [];

        $output = $this->formatHeader($columns) . "\n";

        foreach ($rows as $row) {
            $output .= $this->formatRow($row) . "\n";
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}
