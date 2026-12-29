// Name: [Sey Abel Ngigma Mukando] 
//Student ID: [22439898] 
// Question 4: Abstraction

<?php
declare(strict_types=1);


trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}
