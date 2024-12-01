<?php

namespace App\Exception\NonExistentFile;

class NonExistentFile extends \Exception
{
    public function __construct($file, $code = 0, \Throwable $previous = null)
    {
        $message ="Файл '$file' не найден";
        parent::__construct($message, $code, $previous);
    }
}
