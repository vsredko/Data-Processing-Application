<?php

namespace App\Reader;

use Exception;

class Reader
{
    private $file;

    public function __construct(string $file)
    {
        $this->file = $file;
        $this->checkExistence();
    }

    public function readCsv(): array
    {
        $handle = fopen($this->file, 'r');
        $data = [];
        while (($row = fgetcsv($handle)) !== false) {
            $data[] = $row;
        }

        fclose($handle);
        return $data;
    }

    protected function checkExistence(): void
    {
        if (!file_exists($this->file)) {
            throw new Exception("Файл '$this->file' не найден");
        }
    }
}
