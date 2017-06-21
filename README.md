Installation
============

Open the site's .htaccess, and place this set of rules right after "RewriteBase /":

```
### BEGIN EXT:cacheable_resource_url ###
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^cru-\d+/(.*)$ $1 [L]
RewriteRule ^fileadmin-cru-\d+\/(.*)$ fileadmin/$1
### END EXT:cacheable_resource_url ###
```

In TYPO3 backend, flush "general caches".

Autoloading
===========
The autoloading is natively managed by TYPO3 since 4.5. 

The only exception is when TYPO3 is in composer mode (TYPO3 7.6), but ext:cacheable_resource_url is not installed through composer.
For this edge case, you need to manualy configure the autoloading by adding the following lines in the root composer.json (adapt the path accordingly to installation):
 
 ```
    "autoload": {
      "classmap": [
        "typo3conf/ext/cacheable_resource_url/Classes"
      ]
    }
 ```
