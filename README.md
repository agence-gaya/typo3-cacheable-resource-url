Installation
============

- If Apache server : open the site's .htaccess, and place this set of rules right after "RewriteBase /".
Note: you have to replace www.example.com by your domaine name.

```
### BEGIN EXT:cacheable_resource_url ###
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)/cru-\d+/(.*)$ /$1/$2 [E=FILEURI:$1/$2,L]
<LocationMatch ^(.*)/cru-\d+/(.*)$>
    <IfModule mod_expires.c>
        ExpiresActive On
        ExpiresDefault "access plus 1 year"
    </IfModule>
    <IfModule mod_headers.c>
        Header add Link "<https://www.example.com%{FILEURI}e>; rel=\"canonical\""
    </IfModule>
</LocationMatch>
### END EXT:cacheable_resource_url ###
```

- If Nginx server : open the file located in "sites-available" folder and place this set of rules :

```
location ~* ^/(.*)/cru-\d+/ {
    rewrite ^/(.*)/cru-\d+/(.*)$ /$1/$2;
    add_header Link '<$scheme://$http_host$uri>; rel="canonical"';
    add_header Pragma public;
    add_header Cache-Control public;
    expires 1y;
    try_files $uri =404;
}
```

- In TYPO3 backend, flush "general caches".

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
