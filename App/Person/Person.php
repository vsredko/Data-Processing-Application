<?php

namespace App\Person;

use App\Exception\InvalidNumberFieldInPerson;

class Person
{
    const COUNT_FIELDS = 6;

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
        switch($numberField)
        {
            case self::ID_FIELD:
                return $this->id;
            case self::NAME_FIELD:
                return $this->name;
            case self::SURNAME_FIELD:
                return $this->surname;
            case self::NATIONALITY_FIELD:
                return $this->nationality;
            case self::WEIGHT_FIELD:
                return $this->weight;
            case self::HEIGHT_FIELD:
                return $this->height;
            default: throw new InvalidNumberFieldInPerson();
        }
    }

    public function setField(int $numberField, string $value): void
    {
        switch($numberField) {
            case self::ID_FIELD:
                $this->id = $value;
                break;
            case self::NAME_FIELD:
                $this->name = $value;
                break;
            case self::SURNAME_FIELD:
                $this->surname = $value;
                break;
            case self::NATIONALITY_FIELD:
                $this->nationality = $value;
                break;
            case self::WEIGHT_FIELD:
                $this->weight = $value;
                break;
            case self::HEIGHT_FIELD:
                $this->height = $value;
                break;
            default: throw new InvalidNumberFieldInPerson();
        }
    }
}
