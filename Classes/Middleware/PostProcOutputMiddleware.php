<?php

declare(strict_types=1);

namespace GAYA\CacheableResourceUrl\Middleware;

use GAYA\CacheableResourceUrl\Event\ModifyPatternsEvent;
use GAYA\CacheableResourceUrl\Service\HashService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use TYPO3\CMS\Core\Http\Stream;
use TYPO3\CMS\Core\EventDispatcher\EventDispatcher;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class PostProcOutputMiddleware implements MiddlewareInterface
{
    public function __construct(
        private readonly HashService $hashService,
        private readonly EventDispatcher $eventDispatcher,
    )
    {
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
            '#(["\']|,\s*)(/_assets)/([a-z0-9]+)/#',
            '#(["\']|,\s*)(/typo3temp)/(compressor|assets/compressed)/#',
            '#(["\']|,\s*)(/fileadmin)/(?!_temp_|_processed_)([^/]+)/#',
        ];

        $event = new ModifyPatternsEvent($patterns);
        $this->eventDispatcher->dispatch($event);
        $patterns = $event->getPatterns();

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
