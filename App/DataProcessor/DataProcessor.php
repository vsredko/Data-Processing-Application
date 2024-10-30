<?php

namespace App\DataProcessor;

class DataProcessor
{
    const ID_COLUMN = 0;
    const NAME_COLUMN = 1;
    const SURNAME_COLUMN = 2;
    const NATIONALITY_COLUMN = 3;
    const WEIGHT_COLUMN = 4;
    const HEIGHT_COLUMN = 5;

    const ID_FILTER = 7;
    const HEIGHT_FILTER = 190;

    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function getSelectedById(): array
    {
        $selectedById[] = $this->data[0];
        foreach ($this->data as $row) {
            if($this->isIdValid($row)) {
                $selectedById[] = $row;
            }
        }

        return $selectedById;
    }

    public function getSelectedByHeight(): array
    {
        $selectedByHeight[] = $this->data[0];
        foreach ($this->data as $row) {
            if ($this->isHeightValid($row)) {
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
            $correctedArray[] = $this->getCorrectedRow($row, $search, $replace);
        }

        return $correctedArray;
    }

    private function getCorrectedRow(array $row, string $search, string $replace): array
    {
        $correctedRow = [];
        foreach($row as $rowItem) {
            $correctedRow[] = $this->getCorrectedValue($rowItem, $search, $replace);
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

    private function isIdValid (array $value): bool
    {
        if (is_numeric($value[self::ID_COLUMN]) && $value[self::ID_COLUMN] % self::ID_FILTER === 0) {
            return true;
        }

        return false;
    }

    private function isHeightValid (array $value): bool
    {
        if (is_numeric($value[self::HEIGHT_COLUMN]) && $value[self::HEIGHT_COLUMN] > self::HEIGHT_FILTER) {
            return true;
        }

        return false;
    }
}
