<?php

namespace App\Exception;

class InvalidFileExtension extends \Exception
{
    public function __construct(string $file, int $code = 0, \Throwable $previous = null)
    {
        $message = "Недопустимое расширение файла '$file'";
        parent::__construct($message, $code, $previous);
    }
}
