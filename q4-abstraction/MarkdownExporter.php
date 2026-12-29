// Name: [Sey Abel Ngigma Mukando] 
//Student ID: [22439898] 
// Question 4: Abstraction

<?php
declare(strict_types=1);


require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $heading = '# ' . $this->title;
        $headerRow = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return $heading . "\n\n" . $headerRow . "\n" . $separator;
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            static fn ($value): string => str_replace('|', '\\|', (string) $value),
            array_values($row)
        );

        return '| ' . implode(' | ', $values) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return "\n\n**Records:** {$count}\n\n_" . $this->stamp($this->date) . '_';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
