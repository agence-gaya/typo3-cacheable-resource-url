<?php

namespace GAYA\CacheableResourceUrl\Hooks;

use TYPO3\CMS\Core\Log\LogManager;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Log\LogLevel;
use Psr\Log\LoggerAwareInterface;
use Psr\Log\LoggerAwareTrait;


/**
 * @author Rémy DANIEL <contact@gaya.fr>
 */
class TcemainHook implements LoggerAwareInterface
{
	use LoggerAwareTrait;

	/**
	 * Generate a new hash to be inserted in the url of resources
	 * when the cache is cleared
	 *
	 * @param array $params
	 * @return void
	 */
	public function clearCachePostProc($params) {
		if (!isset($params['cacheCmd']) || $params['cacheCmd'] !== 'all') {
			return;
		}

		$hash = time();

		// ajout d'un namespace en début de hash, cela simplifiera le travail avec les regex.
		$hash = 'cru-' . $hash;
		$this->writeHashFile($hash);
	}

	/**
	 * Write the given hash to the file
	 *
	 * @param  string $hash Hash to be written
	 * @return bool TRUE if the hash has been written in the file, otherwise FALSE
	 */
	private function writeHashFile($hash) {
		if (!is_dir(dirname(CACHEABLE_RESOURCE_URL_FILEPATH))) {
			GeneralUtility::mkdir_deep(dirname(CACHEABLE_RESOURCE_URL_FILEPATH));
		}

		$fd = fopen(CACHEABLE_RESOURCE_URL_FILEPATH . '.tmp', 'w');
		if ($fd === FALSE) {
			$this->sysLog('Unable to open the temp file', 'acheableResourceUrl');
			return FALSE;
		}

		$res = fwrite($fd, $hash);
		fclose($fd);
		if ($res === FALSE) {
			$this->sysLog('Unable to write the hash in the temp file', 'acheableResourceUrl');
			return FALSE;
		}

		$res = rename(CACHEABLE_RESOURCE_URL_FILEPATH . '.tmp', CACHEABLE_RESOURCE_URL_FILEPATH);
		if ($res === FALSE) {
			$this->sysLog('Unable to rename the temp file', 'acheableResourceUrl');
			return FALSE;
		}

		return TRUE;
	}

	private function sysLog($msg, $extKey) {
		$this->logger->error($msg, ['extension' => $extKey]);
	}
}
