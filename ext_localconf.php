<?php
if (!defined ('TYPO3_MODE')) 	die ('Access denied.');

define('CACHEABLE_RESOURCE_URL_FILEPATH', PATH_site . 'typo3temp/cacheable_resource_url_hash.txt');

$GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['t3lib/class.t3lib_tcemain.php']['clearCachePostProc'][$_EXTKEY] = 'Tx_CacheableResourceUrl_Hooks_Tcemain->clearCachePostProc';

if (TYPO3_MODE === 'FE') {
	$GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['tslib/class.tslib_fe.php']['contentPostProc-output'][] = 'Tx_CacheableResourceUrl_Hooks_Tsfe->contentPostProcOutput';
}
