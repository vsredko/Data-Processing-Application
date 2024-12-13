<?php

namespace App\Exception;

class InvalidInstanceClass extends \Exception
{
    public function __construct(object $instance, int $code = 0, \Throwable $previous = null)
    {
        $class = get_class($instance);
        $message = "Недопустимый класс '$class' у экземпляра";
        parent::__construct($message, $code, $previous);
    }
}
