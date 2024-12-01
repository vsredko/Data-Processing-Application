<?php


namespace App\DataProcessor\DataCompositor;

use App\DataProcessor\DataProcessingInterface;

class DataCompositor implements DataProcessingInterface
{
    protected array $children = [];

    public function __construct(DataProcessingInterface ...$children)
    {
        foreach ($children as $child) {
            $this->addChild($child);
        }
    }

    public function processing(array $data): array
    {
        $results = [];
        foreach ($this->children as $child) {
            $results += $child->processing($data);
        }

        return $results;
    }

    public function isComposite(): bool
    {
        return true;
    }

    public function addChild(DataProcessingInterface $child): void
    {
        $this->children[] = $child;
    }

    public function removeChild(DataProcessingInterface $child): void
    {
        $this->children = array_filter($this->children, function ($component) use ($child) {
            return $component != $child;
        });
    }
}
