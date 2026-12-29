// Name: [Sey Abel Ngigma Mukando] 
//Student ID: [22439898] 
// Question 4: Abstraction

<?php
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
