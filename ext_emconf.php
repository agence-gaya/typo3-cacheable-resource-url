<?php

$EM_CONF['cacheable_resource_url'] = [
    'title' => 'Cacheable resource url',
    'description' => 'Insert a hash in the url of all the resources, and refresh this hash when the cache is cleared. This way, clients (and CDN) can cache resources forever, but will get fresh resources if the cache is cleared. Beware: URL rewriting on the webserver must be configured in consequence.',
    'category' => 'fe',
    'author' => 'Rémy DANIEL',
    'author_email' => 'contact@gaya.fr',
    'author_company' => 'GAYA',
    'state' => 'stable',
    'clearCacheOnLoad' => true,
    'version' => '11.0.4',
    'constraints' => [
        'depends' => [
            'typo3' => '12.0.0-12.4.99',
        ],
        'conflicts' => [],
        'suggests' => [],
    ],
    'autoload' => [
        'psr-4' => [
            'GAYA\\CacheableResourceUrl\\' => 'Classes/',
        ],
    ],
];
