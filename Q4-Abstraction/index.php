<?php


declare(strict_types=1);

//Student Name: Lilian Dwamena Ampomah
//Student ID: 22473284
//Question num4: Abstraction

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

// Function to save reports
function saveReport(
    Exportable $e,
    array      $rows,
    string     $basename
): string
{
    $folder = __DIR__ . '/output';

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $filePath = $folder . '/' . $basename . '.'
        . $e->getFileExtension();

    file_put_contents($filePath, $e->export($rows));

    return $filePath;
}

// Student score records
$rows = [
    [
        "Student ID" => "22473284",
        "Student Name" => "Lilian Ampomah Dwamena",
        "Course" => "DCIT 201",
        "Score" => 85
    ],
    [
        "Student ID" => "22453344",
        "Student Name" => "Student Two",
        "Course" => "DCIT 201",
        "Score" => 78
    ],
    [
        "Student ID" => "22412345",
        "Student Name" => "Student Three",
        "Course" => "DCIT 201",
        "Score" => 92
    ]
];

// Create both exporters
$csvExporter = new CsvExporter(
    "Lab Scores Report",
    "2026-12-24"
);

$markdownExporter = new MarkdownExporter(
    "Lab Scores Report",
    "2026-12-24"
);

// Display CSV report
echo "===== CSV REPORT =====\n";
echo $csvExporter->export($rows) . "\n\n";

// Display Markdown report
echo "===== MARKDOWN REPORT =====\n";
echo $markdownExporter->export($rows) . "\n\n";

// Save both reports
echo "===== SAVING REPORTS =====\n";

$csvFile = saveReport(
    $csvExporter,
    $rows,
    "lab_scores"
);

$markdownFile = saveReport(
    $markdownExporter,
    $rows,
    "lab_scores"
);

echo "CSV saved to: " . $csvFile . "\n";
echo "Markdown saved to: " . $markdownFile . "\n";

// Test abstract class instantiation
echo "\n===== ABSTRACT CLASS TEST =====\n";

try {
    $report = new ReportExporter(
        "Test Report",
        "2026-12-24"
    );
} catch (Error $e) {
    echo "ReportExporter cannot be instantiated: "
        . $e->getMessage() . "\n";
}


