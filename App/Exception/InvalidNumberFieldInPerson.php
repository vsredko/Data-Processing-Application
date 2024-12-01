<?php

namespace App\Exception\InvalidNumberFieldInPerson;

class InvalidNumberFieldInPerson extends \Exception
{
    const MESSAGE =  "Недопустимое значение номера поля для класса 'Person'";

    public function __construct( $code = 0, \Throwable $previous = null)
    {
        parent::__construct(self::MESSAGE, $code, $previous);
    }
}
