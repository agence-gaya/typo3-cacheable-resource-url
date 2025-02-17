<?php

declare(strict_types=1);

namespace GAYA\CacheableResourceUrl\Service;

use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Cache\Frontend\FrontendInterface;

class HashService
{
    public function __construct(private FrontendInterface $cache)
    {
    }

    /**
     * Refresh the hash
     *
     * @return void
     */
    public function refreshHash(): void
    {
        $hash = time();

        // Prefix the hash with a namespace, to facilitate handling in htaccess
        $hash = 'cru-' . $hash;
        $this->writeHash($hash);
    }

    /**
     * Return the hash that should be inserted in resources path
     *
     * @return string Hash
     */
    public function getHash(): string
    {
        $hash = $this->cache->get('hash');
        if ($hash === false) {
            $this->refreshHash();
        }

        return $this->cache->get('hash') ?: '';
    }

    /**
     * Write the given hash to the file
     *
     * @param string $hash Hash to be written
     */
    private function writeHash(string $hash)
    {
        $this->cache->set('hash', $hash);
    }
}
