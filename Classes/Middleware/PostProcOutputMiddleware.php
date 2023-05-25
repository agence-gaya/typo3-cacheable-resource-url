<?php

declare(strict_types=1);

namespace GAYA\CacheableResourceUrl\Middleware;

use GAYA\CacheableResourceUrl\Service\HashService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use TYPO3\CMS\Core\Http\Stream;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class PostProcOutputMiddleware implements MiddlewareInterface
{
    private HashService $hashService;

    public function __construct(HashService $hashService)
    {
        $this->hashService = $hashService;
    }

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $response = $handler->handle($request);

        return $this->insertCruInResponse($response);
    }

    protected function insertCruInResponse(ResponseInterface $response): ResponseInterface
    {
        $hash = $this->hashService->getHash();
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
}
