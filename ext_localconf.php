<?php

use TYPO3\CMS\Core\Core\Environment;
use GAYA\CacheableResourceUrl\Hooks\TcemainHook;

defined('TYPO3') || die();

$GLOBALS['TYPO3_CONF_VARS']['SYS']['caching']['cacheConfigurations']['cacheable_resource_url']
    ??= [];
$GLOBALS['TYPO3_CONF_VARS']['SYS']['caching']['cacheConfigurations']['cacheable_resource_url']['groups'] ??= ['system'];
$GLOBALS['TYPO3_CONF_VARS']['SYS']['caching']['cacheConfigurations']['cacheable_resource_url']['options']['defaultLifetime'] ??= 0;
