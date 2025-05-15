<?php

namespace App\Person;

use App\Exception\InvalidNumberFieldInPerson;

class Person
{
    const ID_FIELD = 0;
    const NAME_FIELD = 1;
    const SURNAME_FIELD = 2;
    const NATIONALITY_FIELD = 3;
    const WEIGHT_FIELD = 4;
    const HEIGHT_FIELD = 5;

    private string $id;
    private string $name;
    private string $surname;
    private string $nationality;
    private string $weight;
    private string $height;

    private array $fieldAttributeMap = [
        self::ID_FIELD => 'id',
        self::NAME_FIELD => 'name',
        self::SURNAME_FIELD => 'surname',
        self::NATIONALITY_FIELD => 'nationality',
        self::WEIGHT_FIELD => 'weight',
        self::HEIGHT_FIELD => 'height'
    ];

    public function __construct(array $data)
    {
        $this->id  = $data[self::ID_FIELD];
        $this->name = $data[self::NAME_FIELD];
        $this->surname = $data[self::SURNAME_FIELD];
        $this->nationality = $data[self::NATIONALITY_FIELD];
        $this->weight = $data[self::WEIGHT_FIELD];
        $this->height = $data[self::HEIGHT_FIELD];
    }

    public function getField(int $numberField): string
    {
        $field = $this->fieldAttributeMap[$numberField] ?? null;
        if (!$field) {
            throw new InvalidNumberFieldInPerson();
        }

        if (($this->$field ?? null) === null) {
            throw new InvalidNumberFieldInPerson();
        }

        return $this->$field;
    }

    public function setField(int $numberField, string $value): void
    {
        $field = $this->fieldAttributeMap[$numberField] ?? null;
        if (!$field) {
            throw new InvalidNumberFieldInPerson();
        }

        if (($this->$field ?? null) === null) {
            throw new InvalidNumberFieldInPerson();
        }

        $this->$field = $value;
    }

    public function getCountFields(): int
    {
        return count($this->fieldAttributeMap);
    }

    public function getNameFields(): array
    {
        return $this->fieldAttributeMap;
    }
}
