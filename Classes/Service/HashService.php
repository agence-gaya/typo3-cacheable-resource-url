<?php

declare(strict_types=1);

namespace GAYA\CacheableResourceUrl\Service;

use Psr\Log\LoggerAwareInterface;
use Psr\Log\LoggerAwareTrait;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class HashService implements LoggerAwareInterface
{
    use LoggerAwareTrait;

    /**
     * Refresh the hash
     *
     * @return void
     */
    public function refreshHash(): void
    {
        $hash = time();

        // ajout d'un namespace en début de hash, cela simplifiera le travail avec les regex.
        $hash = 'cru-' . $hash;
        $this->writeHashFile($hash);
    }

    /**
     * Write the given hash to the file
     *
     * @param string $hash Hash to be written
     * @return bool TRUE if the hash has been written in the file, otherwise FALSE
     */
    private function writeHashFile(string $hash): bool
    {
        if (!is_dir(dirname(CACHEABLE_RESOURCE_URL_FILEPATH))) {
            GeneralUtility::mkdir_deep(dirname(CACHEABLE_RESOURCE_URL_FILEPATH));
        }

        $tmpFilePath = CACHEABLE_RESOURCE_URL_FILEPATH . '.tmp';
        $fd = fopen($tmpFilePath, 'w');
        if ($fd === false) {
            $this->logger->error(sprintf('Unable to open %s in write mode', $tmpFilePath));

            return false;
        }

        $res = fwrite($fd, $hash);
        fclose($fd);
        if ($res === false) {
            $this->logger->error(sprintf('Unable to write the hash in the temp file %s', $tmpFilePath));

            return false;
        }

        $res = rename($tmpFilePath, CACHEABLE_RESOURCE_URL_FILEPATH);
        if ($res === false) {
            $this->logger->error(sprintf(
                'Unable to rename the temp file %s do %s',
                $tmpFilePath,
                CACHEABLE_RESOURCE_URL_FILEPATH
            ));

            return false;
        }

        return true;
    }

    /**
     * Return the hash that should be inserted in resources path
     *
     * @return string Hash
     */
    public function getHash(): string
    {
        $hash = @file_get_contents(CACHEABLE_RESOURCE_URL_FILEPATH);
        if ($hash === false) {
            return '';
        }

        return $hash;
    }
}
