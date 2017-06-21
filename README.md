Installation
============

Open the site's .htaccess, and place this set of rules right after "RewriteBase /":

```
### BEGIN EXT:cacheable_resource_url ###
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^cru-\d+/(.*) $1 [L]
RewriteRule ^fileadmin-cru-\d+\/(.*)$ fileadmin/$1
### END EXT:cacheable_resource_url ###
```

In TYPO3 backend, flush "general caches".
