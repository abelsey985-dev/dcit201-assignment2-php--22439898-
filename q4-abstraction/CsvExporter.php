// Name: [Sey Abel Ngigma Mukando] 
// Student ID: [22439898] 
// Question 4: Abstraction


<?php
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->csvLine($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->csvLine(array_values($row));
    }

    private function csvLine(array $values): string
    {
        $escaped = array_map(
            static fn ($value): string => '"' . str_replace('"', '""', (string) $value) . '"',
            $values
        );

        return implode(',', $escaped);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
