<?php

namespace App\Exception;

class NoSuchFile extends \Exception
{
    public function __construct(string $file, int $code = 0, \Throwable $previous = null)
    {
        $message = "Файл '$file' не найден";
        parent::__construct($message, $code, $previous);
    }
}
