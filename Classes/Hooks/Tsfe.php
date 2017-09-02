<?php

/**
 * @author Rémy DANIEL <contact@gaya.fr>
 */
class Tx_CacheableResourceUrl_Hooks_Tsfe {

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

		$params['pObj']->content = preg_replace('#(typo3conf/ext/[^/]+/Resources/Public/)#', $hash . '/$1', $params['pObj']->content);
		$params['pObj']->content = preg_replace('#(typo3temp/compressor/|typo3temp/assets/compressed/)#', $hash . '/$1', $params['pObj']->content);
		$params['pObj']->content = preg_replace('#fileadmin/(?!_temp_|_processed_)([^/]+)/#', 'fileadmin-' . $hash . '/$1/', $params['pObj']->content);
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
