<?php

namespace App\DataProcessor;

use App\Singleton\Singleton;
use App\DataProcessor\DataProcessingInterface;
use App\Person\Person;

class Sorter extends Singleton implements DataProcessingInterface
{
    const ID_FILTER = 7;
    const HEIGHT_FILTER = 190;

    const KEY_SORTER_1 = 'selected_by_id';
    const KEY_SORTER_2 = 'selected_by_height';
    const KEY_SORTER_3 = 'sorted_by_weight';

    public function process(array $data): array
    {
        return [
            self::KEY_SORTER_1 => $this->getSelectedById($data),
            self::KEY_SORTER_2 => $this->getSelectedByHeight($data),
            self::KEY_SORTER_3 => $this->getSortedByWeight($data),
        ];
    }
    
    private function getSelectedById(array $data): array
    {
        $selectedById = [];
        foreach ($data as $object) {
            if ($this->isIdValid($object)) {
                $selectedById[] = $object;
            }
        }

        return $selectedById;
    }

    private function getSelectedByHeight(array $data): array
    {
        $selectedByHeight = [];
        foreach ($data as $object) {
            if ($this->isHeightValid($object)) {
                $selectedByHeight[] = $object;
            }
        }

        return $selectedByHeight;
    }

    private function getSortedByWeight(array $data): array
    {
        $sortedByWeight = $data;
        usort($sortedByWeight, [$this, 'sortByWeight'] );

        return $sortedByWeight;
    }

    private function isIdValid(Person $object): bool
    {
        $idValue = $object->getField(Person::ID_FIELD);
        if (intval($idValue) % self::ID_FILTER === 0) {
            return true;
        }

        return false;
    }

    private function isHeightValid(Person $object): bool
    {
        $heightValue = $object->getField(Person::HEIGHT_FIELD);
        if (floatval($heightValue) > self::HEIGHT_FILTER) {
            return true;
        }

        return false;
    }

    private function sortByWeight(Person $weight1, Person $weight2): int
    {
        $a = $weight1->getField(Person::WEIGHT_FIELD);
        $b = $weight2->getField(Person::WEIGHT_FIELD);

        return ($b <=> $a);
    }
}
