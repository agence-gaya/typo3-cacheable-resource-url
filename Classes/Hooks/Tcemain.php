<?php

/**
 * @author Rémy DANIEL <contact@gaya.fr>
 */
class Tx_CacheableResourceUrl_Hooks_Tcemain {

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
		$fd = fopen(CACHEABLE_RESOURCE_URL_FILEPATH . '.tmp', 'w');
		if ($fd === FALSE) {
			$this->sysLog('Unable to open the temp file', 'Tx_CacheableResourceUrl_Hooks_Tcemain', GeneralUtility::SYSLOG_SEVERITY_ERROR);
			return FALSE;
		}

		$res = fwrite($fd, $hash);
		fclose($fd);
		if ($res === FALSE) {
			$this->sysLog('Unable to write the hash in the temp file', 'Tx_CacheableResourceUrl_Hooks_Tcemain', GeneralUtility::SYSLOG_SEVERITY_ERROR);
			return FALSE;
		}

		$res = rename(CACHEABLE_RESOURCE_URL_FILEPATH . '.tmp', CACHEABLE_RESOURCE_URL_FILEPATH);
		if ($res === FALSE) {
			$this->sysLog('Unable to rename the temp file', 'Tx_CacheableResourceUrl_Hooks_Tcemain', GeneralUtility::SYSLOG_SEVERITY_ERROR);
			return FALSE;
		}

		return TRUE;
	}

	private function sysLog($msg, $extKey, $severity) {
		if (version_compare(TYPO3_version, '6.2.0', '>=')) {
			\TYPO3\CMS\Core\Utility\GeneralUtility::sysLog($msg, $extKey, $severity);
		} else {
			t3lib_div::sysLog($msg, $extKey, $severity);
		}
	}
}
