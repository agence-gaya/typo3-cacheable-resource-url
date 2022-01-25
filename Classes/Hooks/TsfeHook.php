<?php

declare(strict_types=1);

namespace GAYA\CacheableResourceUrl\Hooks;

use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Frontend\Controller\TypoScriptFrontendController;

class TsfeHook
{
    /**
     * This hook will insert a hash in all resources' URLs.
     *
     * @param array $params
     * @param TypoScriptFrontendController $pObj
     * @return void
     */
    public function contentPostProcOutput(array &$params, TypoScriptFrontendController $pObj): void
    {
        $hash = $this->getHash();
        if ($hash === '') {
            return;
        }

        $patterns = [
            '#(["\']|,\s*)(/typo3conf)/(ext/[^/]+/Resources/Public)/#',
            '#(["\']|,\s*)(/typo3temp)/(compressor|assets/compressed)/#',
            '#(["\']|,\s*)(/fileadmin)/(?!_temp_|_processed_)([^/]+)/#',
        ];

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
     * Obtains the hash that will be inserted in paths.
     *
     * @return string Hash
     */
    private function getHash(): string
    {
        $hash = @file_get_contents(CACHEABLE_RESOURCE_URL_FILEPATH);
        if ($hash === false) {
            return '';
        }

        return $hash;
    }
}
