<?php
defined('TYPO3_MODE') || die('Access denied.');

define('CACHEABLE_RESOURCE_URL_FILEPATH', \TYPO3\CMS\Core\Core\Environment::getVarPath() . '/cacheable_resource_url/cacheable_resource_url_hash.txt');

$GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['t3lib/class.t3lib_tcemain.php']['clearCachePostProc'][] =
    \GAYA\CacheableResourceUrl\Hooks\TcemainHook::class . '->clearCachePostProc';

if (TYPO3_MODE === 'FE') {
	$GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['tslib/class.tslib_fe.php']['contentPostProc-output'][] =
        \GAYA\CacheableResourceUrl\Hooks\TsfeHook::class . '->contentPostProcOutput';
}
