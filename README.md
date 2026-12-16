# Ki-Score TYPO3 extension

TYPO3 extension to integrate kiscore.ai, AI bot detection and analysis.

## Installation

```bash
composer require tpwd/typo3-kiscore
```

## Configuration

Use extension 2.1.1 or later for deferred delivery. In the KIscore dashboard, copy the
connection key for your website. Edit the site's configuration in TYPO3, paste
it into **KIscore connection key**, and save.

The extension splits the key internally and authenticates tracking requests.
Missing or malformed keys send no data. Existing installations with separate
`kiscore_site_id` and `kiscore_tracking_secret` remain supported; a supplied
connection key takes precedence.

Keep the key out of versioned `config/sites/*/config.yaml` by setting the private
hosting variable `KISCORE_CONNECTION_KEY` and entering
`%env(KISCORE_CONNECTION_KEY)%` in the connection key field:

```yaml
kiscore_connection_key: '%env(KISCORE_CONNECTION_KEY)%'
```

The variable is available to the TYPO3 PHP process and is scoped to this site
by the YAML reference. Multiple sites may reference different variable names.
After changing the environment, restart PHP and flush TYPO3's configuration cache.

## Features

The referrer and proxy checks below describe the unreleased changes after 2.1.1.

- Reports every page a visitor or crawler opens, including pages from the TYPO3 page cache. Form submits, AJAX and page-type requests, prefetches, redirects, error pages and backend previews are not reported
- Sends the user agent, visitor IP, page path with its `utm_*` parameters and
  only the scheme and host of the referring page. Referrer paths and queries
  stay on your server.
- Recognises visits referred by AI assistants via referer or `utm_source`
- Compatible with TYPO3 12, 13 and 14
- The page is delivered first: the report is sent after the response (PHP-FPM and LiteSpeed close the connection before it), with short timeouts, and errors never reach the visitor
- Pages served by a cache in front of TYPO3 (Varnish, nginx, a CDN or EXT:staticfilecache) never reach the extension and are not reported. Exclude AI crawlers from that cache if you need their visits

## Visitor IP behind a reverse proxy or CDN

Set `[SYS][reverseProxyIP]` in the TYPO3 Install Tool to the addresses of your
trusted proxies. Set `[SYS][reverseProxyHeaderMultiValue]` to the position
your proxy controls in `X-Forwarded-For`. For example, use `last` when one
trusted proxy appends the connecting visitor's address. Check the actual chain
when several proxies are involved.

The extension relies on TYPO3's resolved client address. It skips requests with
missing or invalid IPs and requests where a configured proxy's own address is
still returned. An unconfigured proxy can still appear as a single visitor.

## Tests

This extension ships with a minimal PHPUnit setup to help increase software quality.

- Install dev dependencies:
  ```bash
  composer install
  ```
- Run the unit tests:
  ```bash
  composer test
  ```
