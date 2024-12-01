<?php

namespace App\DataProcessor\Sorter;

use App\Singleton\Singleton;
use App\DataProcessor\DataProcessingInterface;
use App\Person\Person;

class Sorter extends Singleton implements DataProcessingInterface
{
    const ID_FILTER = 7;
    const HEIGHT_FILTER = 190;

    public function processing(array $data): array
    {
        return [
            'selectedById' => $this->getSelectedById($data),
            'selectedByHeight' => $this->getSelectedByHeight($data),
            'sortedByWeight' => $this->getSortedByWeight($data),
        ];
    }

    public function isComposite(): bool
    {
        return false;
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
