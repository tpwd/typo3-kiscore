<?php

declare(strict_types=1);

namespace Tpwd\Kiscore\Tracking;

use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Http\NormalizedParams;

/**
 * Builds the body of a tracking request from a frontend request
 */
final class TrackingPayload
{
    /**
     * Byte limits the Ki-Score API accepts per field
     */
    private const USER_AGENT_BYTES = 1024;
    private const URL_BYTES = 2048;

    /**
     * @return array<string, string>
     */
    public static function fromRequest(ServerRequestInterface $request): array
    {
        $payload = [
            'user_agent' => self::truncate($request->getHeaderLine('User-Agent'), self::USER_AGENT_BYTES),
            'referer' => self::refererOrigin($request->getHeaderLine('Referer')),
            'url' => self::truncate(self::trackedUrl($request), self::URL_BYTES),
        ];

        // Without an IP the API would count the TYPO3 server as the visitor
        $ip = self::clientIp($request);
        if ($ip !== '') {
            $payload['ip'] = $ip;
        }

        return $payload;
    }

    private static function refererOrigin(string $referer): string
    {
        // Referrer paths and query strings can contain conversations or tokens.
        $parts = parse_url(trim($referer));
        $scheme = strtolower($parts['scheme'] ?? '');
        $host = strtolower($parts['host'] ?? '');
        if (!in_array($scheme, ['http', 'https'], true) || $host === '') {
            return '';
        }
        if (!filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)
            && !filter_var(trim($host, '[]'), FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
            return '';
        }
        return $scheme . '://' . $host;
    }

    /**
     * Ki-Score recognises AI referrals by utm_source as well. Only the path and
     * utm parameters are sent: other query parameters can hold tokens or email
     * addresses.
     */
    private static function trackedUrl(ServerRequestInterface $request): string
    {
        $uri = $request->getUri();
        $path = $uri->getPath() === '' ? '/' : $uri->getPath();

        $utmPairs = array_filter(
            explode('&', $uri->getQuery()),
            static fn(string $pair): bool => stripos(rawurldecode($pair), 'utm_') === 0
        );

        return $utmPairs === [] ? $path : $path . '?' . implode('&', $utmPairs);
    }

    private static function clientIp(ServerRequestInterface $request): string
    {
        // Only TYPO3 decides which proxies to trust. It returns REMOTE_ADDR
        // when it could not resolve a client behind a configured proxy.
        $peer = self::normalizeIp((string)($request->getServerParams()['REMOTE_ADDR'] ?? ''));
        $normalizedParams = $request->getAttribute('normalizedParams');
        if (!$normalizedParams instanceof NormalizedParams) {
            return $peer;
        }

        $ip = self::normalizeIp($normalizedParams->getRemoteAddress());
        return $normalizedParams->isBehindReverseProxy() && $ip === $peer ? '' : $ip;
    }

    private static function normalizeIp(string $value): string
    {
        $address = trim($value);
        if (!filter_var($address, FILTER_VALIDATE_IP)) {
            return '';
        }
        $packed = inet_pton($address);
        if ($packed === false) {
            return '';
        }
        // Use the same daily visitor hash for IPv4 and IPv4-mapped IPv6.
        if (str_starts_with($packed, str_repeat("\0", 10) . "\xff\xff")) {
            $packed = substr($packed, 12);
        }
        $ip = inet_ntop($packed);
        return $ip === false || $ip === '0.0.0.0' || $ip === '::' ? '' : $ip;
    }

    private static function truncate(string $value, int $maxBytes): string
    {
        return mb_strcut($value, 0, $maxBytes, 'UTF-8');
    }
}
