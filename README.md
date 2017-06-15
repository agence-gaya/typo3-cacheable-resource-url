Installation
============

Open the site's .htaccess, and place this set of rules right after "RewriteBase /":

### BEGIN EXT:cacheable_resource_url ###
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^cru-\d+/(.*) $1 [L]
RewriteRule ^fileadmin-cru-\d+\/(.*)$ fileadmin/$1
### END EXT:cacheable_resource_url ###

If there is a composer, add in autoload and autoload-dev and play the composer
"classmap": [
    "web/typo3conf/ext/cacheable_resource_url/Classes/"
]

In TYPO3 backend, flush "general caches".