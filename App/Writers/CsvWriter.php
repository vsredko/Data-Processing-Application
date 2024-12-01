<?php

namespace App\Writers\CsvWriter;

use App\Writers\WritingInterface;
use App\Logger\Logger;
use App\Exceptoin\InvalidFileExtension;

class CsvWriter implements WritingInterface
{
    public function write(string $path, array $data): void
    {
        $this->chekExtension($path);

        $csvFile = fopen($path, 'w');

        $headers = $this->getHeaders($data[0]);
        fputcsv($csvFile, $headers);

        $countRow = 1;
        foreach ($data as $object) {
            fputcsv($csvFile, (array)$object);
            $countRow++;
        }

        fclose($csvFile);

        Logger::logAboutWrite(basename($path), $countRow);
    }

    private function getHeaders(object $object): array
    {
        $fieldNames = array_keys((array)$object);
        $className = get_class($object);

        $headers = [];
        foreach ($fieldNames as $item) {
            $headers[] = trim(str_replace($className,'', $item));
        }

        return $headers;
    }

    private function chekExtension($path): void
    {
        if (strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'csv') {
            throw new InvalidFileExtension(basename($path));
        }
    }
}
