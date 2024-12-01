<?php


namespace App\Readers\CsvReader;

use App\Readers\ReadingInterface;
use App\Logger\Logger;
use App\Exceptoin\NonExistentFile;
use App\Exceptoin\InvalidFileExtension;

class CsvReader implements ReadingInterface
{
    private string $file;

    public function __construct(string $file)
    {
        $this->file = $file;
        $this->checkExistence();
        $this->chekExtension();
    }

    public function read(): array
    {
        $handle = fopen($this->file, 'r');

        $headers = fgetcsv($handle);
        $data = [];
        $countRow = 1;
        while (($row = fgetcsv($handle)) !== false) {
            $data[] = $row;
            $countRow++;
        }

        fclose($handle);

        Logger::logAboutRead($this->file, $countRow);

        return $data;
    }


    private function checkExistence(): void
    {
        if (!file_exists($this->file)) {
            throw new NonExistentFile($this->file);
        }
    }

    private function chekExtension()
    {
        if (strtolower(pathinfo($this->file, PATHINFO_EXTENSION)) !== 'csv') {
            throw new InvalidFileExtension($this->file);
        }
    }
}