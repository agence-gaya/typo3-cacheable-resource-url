<?php declare(strict_types = 1);

return [
    'frontend' => [
        'gaya/cacheable-resource-url' => [
            'target' => \GAYA\CacheableResourceUrl\Middleware\PostProcOutputMiddleware::class,
            'after' => [
                'typo3/cms-frontend/maintenance-mode',
            ],
        ],
    ],
];
