<?php

declare(strict_types=1);

namespace GAYA\CacheableResourceUrl\Hooks;

use GAYA\CacheableResourceUrl\Service\HashService;
use Psr\Log\LoggerAwareInterface;
use Psr\Log\LoggerAwareTrait;

class TcemainHook implements LoggerAwareInterface
{
    use LoggerAwareTrait;

    public function __construct(private readonly HashService $hashService)
    {
    }

    /**
     * Generate a new hash to be inserted in the url of resources
     * when the cache is cleared
     *
     * @param array $params
     */
    public function clearCachePostProc(array $params): void
    {
        if (!in_array(($params['cacheCmd'] ?? ''), ['all', 'system'])) {
            return;
        }

        $this->hashService->refreshHash();
    }

}
