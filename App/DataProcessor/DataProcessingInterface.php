<?php

namespace App\DataProcessor;

interface DataProcessingInterface
{
    public function process(array $data): array;
}
