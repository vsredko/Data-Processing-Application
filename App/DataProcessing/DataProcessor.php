<?php

namespace Untitled\App\DataProcessor;

class DataProcessor
{
    private $reader;
    private $data;

    public function __construct(Reader $reader)
    {
        $this->reader = $reader;
        $this->data = $this->reader->readCsv();
    }

    public function getSelectedById(): array
    {
        $selectedById[] = $this->data[0];
        foreach ($this->data as $row) {
            if (is_numeric($row[0]) && $row[0] % ID_FILTER === 0) {
                $selectedById[] = $row;
            }
        }

        return $selectedById;
    }

    public function getSelectedByHeight(): array
    {
        $selectedByHeight[] = $this->data[0];
        foreach ($this->data as $row) {
            if (is_numeric($row[5]) && $row[5] > HEIGHT_FILTER) {
                $selectedByHeight[] = $row;
            }
        }

        return $selectedByHeight;
    }

    public function getSortedArrayByColumn(int $columnNumber, int $sortOrder = SORT_ASC): array
    {
        $weight = array_column($this->data, $columnNumber);
        array_multisort($weight, $sortOrder, $this->data);
        return $this->data;
    }

    public function getCorrectedArray(string $search, string $replace): array
    {
        $correctedArray = [];
        foreach ($this->data as $row) {
            $correctedArray[] = self::getCorrectedRow($row, $search, $replace);

        }

        return $correctedArray;
    }

    private function getCorrectedRow(array $row, string $search, string $replace): array
    {
        $correctedRow = [];
        $num = count($row);
        for ($i=0; $i < $num; $i++) {
            $correctedRow[] = self::getCorrectedValue($row[$i], $search, $replace);
        }

        return $correctedRow;
    }

    private function getCorrectedValue(string $value, string $search, string $replace): string
    {
        if (strpos($value, $search) === 0) {
            return ucfirst(str_replace($search, $replace, $value));
        }

        return str_replace($search, $replace, $value);
    }
}

