<?php

namespace App\Writers;

interface WritingInterface
{
    public function write(string $path , array $data): void;
}
