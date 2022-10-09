<?php

use TYPO3\CMS\Core\Core\Environment;
use GAYA\CacheableResourceUrl\Hooks\TcemainHook;
use GAYA\CacheableResourceUrl\Hooks\TsfeHook;
defined('TYPO3') || die('Access denied.');

if (!defined('CACHEABLE_RESOURCE_URL_FILEPATH')) {
    define('CACHEABLE_RESOURCE_URL_FILEPATH', Environment::getVarPath() . '/cacheable_resource_url/cacheable_resource_url_hash.txt');
}

$GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['t3lib/class.t3lib_tcemain.php']['clearCachePostProc'][] =
    TcemainHook::class . '->clearCachePostProc';

if (TYPO3_MODE === 'FE') {
    $GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['tslib/class.tslib_fe.php']['contentPostProc-output'][] =
        TsfeHook::class . '->contentPostProcOutput';
}
