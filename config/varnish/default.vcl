vcl 4.0;

import std;

backend default {
    .host = "127.0.0.1";
    .port = "80";
}

sub vcl_recv {
    # Only cache GET and HEAD requests
    if (req.method != "GET" && req.method != "HEAD") {
        return (pass);
    }

    # Don't cache admin pages
    if (req.url ~ "^/admin") {
        return (pass);
    }

    # Remove Google Analytics and other tracking cookies to maximize cache hits
    if (req.http.Cookie) {
        set req.http.Cookie = regsuball(req.http.Cookie, "(^|; ) *__utm.=[^;]+;? *", "\1");
        set req.http.Cookie = regsuball(req.http.Cookie, "(^|; ) *_ga=[^;]+;? *", "\1");
        set req.http.Cookie = regsuball(req.http.Cookie, "(^|; ) *_gid=[^;]+;? *", "\1");
        
        if (req.http.Cookie == "") {
            unset req.http.Cookie;
        }
    }

    # Static assets: always cache
    if (req.url ~ "\.(css|js|png|gif|jp(e)?g|swf|ico|woff|svg)$") {
        unset req.http.Cookie;
        return (hash);
    }

    return (hash);
}

sub vcl_backend_response {
    # Respect Cache-Control headers from PHP
    if (beresp.http.Cache-Control ~ "private" || beresp.http.Cache-Control ~ "no-cache" || beresp.http.Cache-Control ~ "no-store") {
        set beresp.uncacheable = true;
        set beresp.ttl = 120s;
        return (deliver);
    }

    # If backend sends Cache-Control, Varnish respects it automatically.
    # Default TTL for static assets if no header
    if (bereq.url ~ "\.(css|js|png|gif|jp(e)?g|swf|ico|woff|svg)$") {
        set beresp.ttl = 1d;
    }
}

sub vcl_deliver {
    # Add debug header
    if (obj.hits > 0) {
        set resp.http.X-Cache = "HIT";
    } else {
        set resp.http.X-Cache = "MISS";
    }
}
