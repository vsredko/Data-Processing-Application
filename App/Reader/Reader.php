<?php

namespace Untitled\App\Reader;

class Reader
{
    private $file;

    public function __construct(string $file)
    {
        $this->file = $file;
        self::checkExistence();
    }

    protected function checkExistence()
    {
        if (!file_exists($this->file)) {
            throw new Error('Файл не найден');
        }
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
}
