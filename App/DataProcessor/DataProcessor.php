<?php

namespace App\DataProcessor;

class DataProcessor
{
    const COLUMN_WITH_ID = 0;
    const COLUMN_WITH_NAME = 1;
    const COLUMN_WITH_SURNAME = 2;
    const COLUMN_WITH_NATIONALITY = 3;
    const COLUMN_WITH_WEIGHT = 4;
    const COLUMN_WITH_HEIGHT = 5;
    const ID_FILTER = 7;
    const HEIGHT_FILTER = 190;

    private $data;

    public function __construct(array $data)
    {
        $this->data = $data;

    }

    public function getSelectedById(): array
    {
        $selectedById[] = $this->data[0];
        foreach ($this->data as $row) {
            if (is_numeric($row[DataProcessor::COLUMN_WITH_ID]) && $row[DataProcessor::COLUMN_WITH_ID] % DataProcessor::ID_FILTER === 0) {
                $selectedById[] = $row;
            }
        }

        return $selectedById;
    }

    public function getSelectedByHeight(): array
    {
        $selectedByHeight[] = $this->data[0];
        foreach ($this->data as $row) {
            if (is_numeric($row[DataProcessor::COLUMN_WITH_HEIGHT]) && $row[DataProcessor::COLUMN_WITH_HEIGHT] > DataProcessor::HEIGHT_FILTER) {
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
}
