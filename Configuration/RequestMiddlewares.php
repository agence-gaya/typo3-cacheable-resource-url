<?php

declare(strict_types=1);

use GAYA\CacheableResourceUrl\Middleware\PostProcOutputMiddleware;

return [
    'frontend' => [
        'gaya/cacheable-resource-url' => [
            'target' => PostProcOutputMiddleware::class,
            'after' => [
                'typo3/cms-frontend/maintenance-mode',
            ],
        ],
    ],
];
