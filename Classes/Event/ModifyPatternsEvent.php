<?php

declare(strict_types=1);

namespace GAYA\CacheableResourceUrl\Event;

class ModifyPatternsEvent
{
    public function __construct(private array $patterns)
    {
    }

    public function getPatterns(): array
    {
        return $this->patterns;
    }

    public function setPatterns(array $patterns): void
    {
        $this->patterns = $patterns;
    }
}
