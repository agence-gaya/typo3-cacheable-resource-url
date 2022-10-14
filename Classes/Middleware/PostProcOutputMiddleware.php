<?php declare(strict_types = 1);

namespace GAYA\CacheableResourceUrl\Middleware;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use TYPO3\CMS\Core\Http\Stream;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class PostProcOutputMiddleware implements MiddlewareInterface
{
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $response = $handler->handle($request);

        return $this->insertCruInResponse($response);
    }

    protected function insertCruInResponse(ResponseInterface $response): ResponseInterface
    {
        $hash = $this->getHash();
        if ($hash === '') {
            return $response;
        }

        $patterns = [
            '#(["\']|,\s*)(/typo3conf)/(ext/[^/]+/Resources/Public)/#',
            '#(["\']|,\s*)(/typo3temp)/(compressor|assets/compressed)/#',
            '#(["\']|,\s*)(/fileadmin)/(?!_temp_|_processed_)([^/]+)/#',
        ];

        foreach ($GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['Tx_CacheableResourceUrl_Hooks_Tsfe']['patterns'] ?? [] as $classRef) {
            $patterns = GeneralUtility::callUserFunction($classRef, $patterns, $this);
        }

        $content = preg_replace(
            $patterns,
            '$1$2/' . $hash . '/$3/',
            (string)$response->getBody()
        );
        $stream = new Stream('php://temp', 'r+');
        $stream->write($content);

        return $response->withBody($stream);
    }

    /**
     * Obtains the hash that will be inserted in paths.
     *
     * @return string Hash
     */
    protected function getHash(): string
    {
        $hash = @file_get_contents(CACHEABLE_RESOURCE_URL_FILEPATH);
        if ($hash === false) {
            return '';
        }

        return $hash;
    }
}
