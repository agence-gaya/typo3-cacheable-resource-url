<?php

namespace GAYA\CacheableResourceUrl\Hooks;

use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * @author Rémy DANIEL <contact@gaya.fr>
 */
class TsfeHook {

	/**
	 * This hook will insert a hash in all resources' URLs.
	 *
	 * @param array $params
	 * @param object $pObj
	 * @return void
	 */
	public function contentPostProcOutput(&$params, $pObj) {
		$hash = $this->getHash();
		if ($hash === '') {
			return;
		}

		$patterns = array(
			'#(["\']|,\s*)(/typo3conf)/(ext/[^/]+/Resources/Public)/#',
			'#(["\']|,\s*)(/typo3temp)/(compressor|assets/compressed)/#',
			'#(["\']|,\s*)(/fileadmin)/(?!_temp_|_processed_)([^/]+)/#',
		);

		if (is_array($GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['Tx_CacheableResourceUrl_Hooks_Tsfe']['patterns'])) {
			foreach ($GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['Tx_CacheableResourceUrl_Hooks_Tsfe']['patterns'] as $classRef) {
				$patterns = GeneralUtility::callUserFunction($classRef, $patterns, $this);
			}
		}

		$params['pObj']->content = preg_replace(
			$patterns,
			'$1$2/' . $hash . '/$3/',
			$params['pObj']->content
		);
	}

	/**
	 * Obtains the hash that will be inserted in pathes.
	 *
	 * @return string Hash
	 */
	private function getHash() {
		$hash = @file_get_contents(CACHEABLE_RESOURCE_URL_FILEPATH);
		if ($hash === FALSE) {
			return '';
		}

		return $hash;
	}
}
