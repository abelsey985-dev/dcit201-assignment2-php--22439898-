// Name: [Sey Abel Ngigma Mukando] 
//Student ID: [22439898] 
// Question 4: Abstraction


<?php
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDirectory = __DIR__ . '/output';

    if (!is_dir($outputDirectory) && !mkdir($outputDirectory, 0777, true) && !is_dir($outputDirectory)) {
        throw new RuntimeException('Could not create the output directory.');
    }

    $safeBasename = basename($basename);
    if ($safeBasename === '' || $safeBasename === '.' || $safeBasename === '..') {
        throw new InvalidArgumentException('A valid file basename is required.');
    }

    $extension = $e->getFileExtension();
    $filePath = $outputDirectory . '/' . $safeBasename . '.' . $extension;

    if (file_put_contents($filePath, $e->export($rows)) === false) {
        throw new RuntimeException('Could not save the report.');
    }

    return $filePath;
}
