<?php

namespace App\Writers\WritingInterface;

interface WritingInterface
{
    public function write(string $path , array $data): void;
}
