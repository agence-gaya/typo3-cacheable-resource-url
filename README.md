Installation
============

## Web server configuration ##

### For Apache server 2.4+ ###

Open the site's .htaccess, and place this set of rules right after `RewriteBase /`.

```
    ### BEGIN EXT:cacheable_resource_url ###
	RewriteCond %{REQUEST_FILENAME} !-f
	RewriteCond %{REQUEST_FILENAME} !-d
	RewriteRule ^(.*)/cru-\d+/(.*)$ /$1/$2 [E=IS_CRU_URI,L]
	Header add Link "<https://%{HTTP_HOST}s%{REQUEST_URI}s>; rel=\"canonical\"" env=REDIRECT_IS_CRU_URI
	### END EXT:cacheable_resource_url ###
```

Note: you may have to adjust the protocol (http instead of https) and maybe to replace `%{HTTP_HOST}s` by your custom
canonical domain name.

### For Nginx ###

Place this set of rules into your server configuration, as close as possible to the top of regex location blocks, but after those about security:

```
    ### BEGIN EXT:cacheable_resource_url ###
    location ~* ^/(.*)/cru-\d+/ {
        rewrite ^/(.*)/cru-\d+/(.*)$ /$1/$2 break;
        add_header Link '<$scheme://$http_host$uri>; rel="canonical"';
        expires 1y;
        try_files $uri =404;
    }
    ### END EXT:cacheable_resource_url ###
```

Note: you may have to adjust the `$scheme` or `$http_host` inside the `Link` depending on your needs.

## Install the extension ##

Download and activate the extension in TYPO3.

Flush caches.
