<?php

namespace App\DataProcessor;

use App\Singleton\Singleton;
use App\DataProcessor\DataProcessingInterface;
use App\Person\Person;

class Replacer extends Singleton implements DataProcessingInterface
{
    const SEARCH = 'ar';
    const REPLACE = 'a';

    public function process(array $data): array
    {
        $this->correctArrayObjects($data ,Replacer::SEARCH, Replacer::REPLACE);

        return ['corrected_array' => $data];
    }
    
    private function correctArrayObjects(array $data, string $search, string $replace): void
    {
        foreach ($data as $object) {
            $this->correctObject($object, $search, $replace);
        }
    }

    private function correctObject(Person $object, string $search, string $replace): void
    {
        $countFields = $object->getCountFields();
        for ($i = 0; $i < $countFields; $i++) {
            $correctedValue = $this->getCorrectedValue($object->getField($i), $search, $replace);
            $object->setField($i, $correctedValue);
        }
    }

    private function getCorrectedValue(string $value, string $search, string $replace): string
    {
        if (strpos($value, $search) === 0) {
            return ucfirst(str_replace($search, $replace, $value));
        }

        return str_replace($search, $replace, $value);
    }
}
