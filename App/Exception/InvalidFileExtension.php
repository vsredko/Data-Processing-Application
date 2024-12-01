<?php

namespace App\Exception\InvalidFileExtension;

class InvalidFileExtension extends \Exception
{
    public function __construct($file, $code = 0, \Throwable $previous = null)
    {
        $message ="Недопустимое расширение файла '$file'";
        parent::__construct($message, $code, $previous);
    }
}
