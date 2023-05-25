<?php

declare(strict_types=1);

namespace GAYA\CacheableResourceUrl\EventListener;

use GAYA\CacheableResourceUrl\Service\HashService;
use TYPO3\CMS\Core\Cache\Event\CacheFlushEvent;

class CacheFlushEventListener
{
    private HashService $hashService;

    public function __construct(HashService $hashService)
    {
        $this->hashService = $hashService;
    }

    public function onCacheFlush(CacheFlushEvent $cacheFlushEvent): void
    {
        if (count($cacheFlushEvent->getErrors()) > 0) {
            return;
        }

        if (!in_array('system', $cacheFlushEvent->getGroups(), true)) {
            return;
        }

        $this->hashService->refreshHash();
    }

}
