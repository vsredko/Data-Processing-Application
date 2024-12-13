<?php


namespace App\DataProcessor;

use App\DataProcessor\DataProcessingInterface;
use App\Exception\InvalidInstanceClass;

class Composite implements DataProcessingInterface
{
    protected array $children;

    public function __construct(array $children)
    {
        $this->checkInstances($children);
        $this->children = $children;
    }

    public function process(array $data): array
    {
        $results = [];
        foreach ($this->children as $child) {
            $results += $child->process($data);
        }

        return $results;
    }

    private function checkInstances(array $instances): void
    {
        foreach ($instances as $instance) {
            if (!$instance instanceof DataProcessingInterface) {
                throw new InvalidInstanceClass($instance);
            }
        }
    }
}
