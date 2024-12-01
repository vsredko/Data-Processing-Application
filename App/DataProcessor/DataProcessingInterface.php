<?php

namespace App\DataProcessor\DataProcessingInterface;

interface DataProcessingInterface
{
    public function processing(array $data): array;

    public function isComposite(): bool;
}
