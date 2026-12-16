# KIscore for TYPO3

See which AI crawlers read your pages and which AI assistants send you visitors.
The extension runs in TYPO3’s frontend middleware and reports requests from
the built-in page cache as well.

**TYPO3 12, 13 and 14 · Composer · One connection key per site**

[Set up tracking](#setup) · [Einrichtung auf Deutsch](#schnellstart) · [Troubleshooting](#troubleshooting)

## Setup

### 1. Install the extension

```bash
composer require "tpwd/typo3-kiscore:^2.1.1"
```

Version 2.1.1 and later send reports after the page response.

### 2. Choose your site

Select the matching project in KIscore. Open [Settings → Traffic tracking](https://toolkit.kiscore.ai/dashboard/integration)
and choose **TYPO3**. Copy its connection key. In the TYPO3 backend, open
**Site Configuration** and edit the site you want to connect.

### 3. Save the connection key

Paste the value into **KIscore connection key** and save. If your site
configuration is in Git, set `KISCORE_CONNECTION_KEY` in the private PHP
environment and enter `%env(KISCORE_CONNECTION_KEY)%` in the field instead.

In `config/sites/<site>/config.yaml`, this looks like

```yaml
kiscore_connection_key: '%env(KISCORE_CONNECTION_KEY)%'
```

Use a separate variable for each site. After changing the environment,
restart PHP and flush the TYPO3 configuration cache.

### 4. Verify tracking

On a staging site connected to a test project, open a page in a browser and
append the following to its URL. If the URL already has a query, start with `&`.

```text
?utm_source=chatgpt.com&utm_campaign=kiscore-integration-test
```

This test counts as a ChatGPT visit in [Analytics → AI referrals](https://toolkit.kiscore.ai/dashboard/ai-referrals).
The same visitor counts once per day and source. Crawler requests appear
separately in [Analytics → AI crawlers](https://toolkit.kiscore.ai/dashboard/crawlers).

## Schnellstart

1. Installiere die Extension mit `composer require "tpwd/typo3-kiscore:^2.1.1"`.
2. Wähle in KIscore das passende Projekt und öffne [Einstellungen → Traffic-Tracking](https://toolkit.kiscore.ai/dashboard/integration) → **TYPO3**. Kopiere den Schlüssel und bearbeite die Website in der TYPO3-Site-Konfiguration.
3. Speichere ihn im Feld **KIscore-Verbindungsschlüssel**. Liegt die Konfiguration in Git, setze den Schlüssel als private Servervariable und trage im Feld `%env(KISCORE_CONNECTION_KEY)%` ein. Starte PHP nach Änderungen an den Umgebungsvariablen neu und leere den Konfigurationscache.
4. Öffne auf einer Testwebsite im Browser eine Seite mit `?utm_source=chatgpt.com&utm_campaign=kiscore-integration-test`.
   Bei vorhandenen Parametern beginne mit `&`. Der Aufruf zählt unter **Analytics → KI-Verweise** als ChatGPT-Besuch, einmal je Besucher, Tag und Quelle. Crawler findest du unter **Analytics → KI-Crawler**.

## Troubleshooting

| Symptom | What to check |
| --- | --- |
| No data for one site | Verify the project, the complete connection key and the PHP environment for that site. |
| Fewer visits than expected | Check whether a CDN, Varnish, nginx or EXT:staticfilecache serves the page before TYPO3 runs. |
| Different visitors counted as one | Check the visitor IP resolved by TYPO3 and the reverse proxy settings below. |

Requests served by TYPO3’s own page cache reach the extension. For caches
in front of TYPO3, consider exclusions for AI crawler requests and URLs
with `utm_source`. Referrals identified only by their referrer can still
bypass TYPO3 on cache hits.

### Reverse proxy or CDN

List only the addresses of trusted proxies in `[SYS][reverseProxyIP]`.
Configure `[SYS][reverseProxyHeaderMultiValue]` to select the position your
proxy controls in `X-Forwarded-For`. Use `last` when a single trusted proxy
appends the visitor’s IP. Check the actual chain if you have multiple proxies.

### Existing installations

The extension still supports `kiscore_site_id` and `kiscore_tracking_secret`.
A connection key takes precedence. A malformed key disables reporting
even if legacy credentials are present.

## What is sent

The extension reports frontend page requests with the user agent, visitor IP,
page path, `utm_*` parameters and referrer. KIscore keeps AI crawler requests
and visits attributed to AI assistants and discards unrelated traffic.
The secret travels in the `X-Kiscore-Tracking-Secret` header.

The extension skips form submissions, AJAX, alternative page types, prefetches,
redirects, error pages and backend previews. PHP-FPM and LiteSpeed can close
the visitor connection before sending the report.

> **Unreleased changes after 2.1.1**
>
> The development version limits the referrer to its scheme and host.
> It skips empty responses (204 and 205), missing or invalid IPs and cases
> where TYPO3 resolves only the address of a configured proxy. An unconfigured
> proxy can still appear as a single visitor.

## Development

```bash
composer install
composer test
```
