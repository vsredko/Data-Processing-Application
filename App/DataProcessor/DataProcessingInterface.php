<?php

namespace App\DataProcessor;

interface DataProcessingInterface
{
    public function processing(array $data): array;

    public function isComposite(): bool;
}
