<?php

namespace App\Writers;

use App\Writers\WritingInterface;
use App\Logger\Logger;
use App\Exceptoin\InvalidFileExtension;

class CsvWriter implements WritingInterface
{
    public function write(string $path, array $data): void
    {
        $this->chekExtension($path);

        $csvFile = fopen($path, 'w');

        $headers = $data[0]->getNameFields();;
        fputcsv($csvFile, $headers);

        $countRow = 1;
        foreach ($data as $object) {
            fputcsv($csvFile, $this->getArrayFromObject($object));
            $countRow++;
        }

        fclose($csvFile);

        Logger::logAboutWrite(basename($path), $countRow);
    }

    private function getArrayFromObject(object $object): array
    {
        $array = [];
        $countFields = $object->getCountFields();
        for ($i = 0; $i < $countFields; $i++) {
            $array[] = $object->getField($i);
        }

        return $array;
    }

    private function chekExtension($path): void
    {
        if (strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'csv') {
            throw new InvalidFileExtension(basename($path));
        }
    }
}
