<?php

namespace App\Service;

use League\Csv\Reader;

class CsvReader
{
    public static function read(string $filePath): iterable
    {
        if (!file_exists($filePath)) {
            throw new \InvalidArgumentException('CSV file not found');
        }

        $csv = Reader::from($filePath, 'r');
        $csv->setHeaderOffset(0);

        return $csv->getRecords();
    }
}