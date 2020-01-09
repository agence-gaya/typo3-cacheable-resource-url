<?php

########################################################################
# Extension Manager/Repository config file for ext "cacheable_resource_url".
#
#
# Manual updates:
# Only the data in the array - everything else is removed by next
# writing. "version" and "dependencies" must not be touched!
########################################################################

$EM_CONF['cacheable_resource_url'] = array(
	'title' => 'Cacheable resource url',
	'description' => 'Insert a hash in the url of all the resources, and refresh this hash when the cache is cleared. This way, clients (and CDN) can cache resources forever, but will get fresh resources if the cache is cleared. Beware: URL rewriting on the webserver must be configured in consequence.',
	'category' => 'fe',
	'author' => 'Rémy DANIEL',
	'author_email' => 'contact@gaya.fr',
	'author_company' => 'GAYA',
	'shy' => '',
	'dependencies' => '',
	'conflicts' => '',
	'priority' => '',
	'module' => '',
	'state' => 'stable',
	'internal' => '',
	'uploadfolder' => 0,
	'createDirs' => '',
	'modify_tables' => '',
	'clearCacheOnLoad' => 1,
	'lockType' => '',
	'version' => '9.0.0',
	'constraints' => array(
		'depends' => array(
			'typo3' => '9.5.0-9.5.99'
		),
		'conflicts' => array(),
		'suggests' => array(),
	),
	'autoload' => array(
		'psr-4' => array(
			'GAYA\\CacheableResourceUrl\\' => 'Classes/'
		)
	)
);
