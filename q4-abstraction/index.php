// Name: [Sey Abel Ngigma Mukando] 
//Student ID: [22439898] 
// Question 4: Abstraction

<?php
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student' => 'Ama Mensah', 'Student ID' => '12345678', 'Score' => 85],
    ['Student' => 'Kojo Asare', 'Student ID' => '23456789', 'Score' => 72],
    ['Student' => 'Abena Owusu', 'Student ID' => '34567890', 'Score' => 91],
];

$date = date('Y-m-d');
$csvExporter = new CsvExporter('Lab Scores', $date);
$markdownExporter = new MarkdownExporter('Lab Scores', $date);

echo "CSV EXPORT\n";
echo $csvExporter->export($rows) . "\n\n";

echo "MARKDOWN EXPORT\n";
echo $markdownExporter->export($rows) . "\n\n";

try {
    $csvPath = saveReport($csvExporter, $rows, 'lab-scores');
    $markdownPath = saveReport($markdownExporter, $rows, 'lab-scores');

    echo "Saved CSV: {$csvPath}\n";
    echo "Saved Markdown: {$markdownPath}\n";
} catch (Throwable $error) {
    echo "Export error: {$error->getMessage()}\n";
}

echo "\nTesting abstract class instantiation:\n";
try {
    $report = new ReportExporter('Test', $date);
} catch (Error $error) {
    echo "Instantiation blocked: {$error->getMessage()}\n";
}
