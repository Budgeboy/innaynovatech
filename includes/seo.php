<?php
declare(strict_types=1);

if (!function_exists('siteBaseUrl')) {
    function siteBaseUrl(): string
    {
        $envUrl = getenv('SITE_URL');
        if (is_string($envUrl) && $envUrl !== '') {
            return rtrim($envUrl, '/');
        }

        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);
        $scheme = $https ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

        return $scheme . '://' . $host;
    }
}

if (!function_exists('isProductionHost')) {
    function isProductionHost(): bool
    {
        $host = strtolower($_SERVER['HTTP_HOST'] ?? 'localhost');
        $blockedHosts = ['localhost', '127.0.0.1', '::1'];

        if (in_array($host, $blockedHosts, true)) {
            return false;
        }

        return !preg_match('/(\.local|\.test|\.invalid)$/', $host);
    }
}

if (!function_exists('buildSeoData')) {
    function buildSeoData(array $options = []): array
    {
        $baseUrl = siteBaseUrl();
        $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $path = (string) ($options['path'] ?? $requestPath);
        $path = '/' . ltrim($path, '/');

        // Keep the homepage canonical clean.
        if ($path === '/index.php') {
            $path = '/';
        }

        $canonical = rtrim($baseUrl, '/') . $path;
        $isProduction = (bool) ($options['isProduction'] ?? isProductionHost());

        $imagePath = (string) ($options['imagePath'] ?? '/images/logo/inaynova-logo.jpeg');
        $imageUrl = (strpos($imagePath, 'http') === 0)
            ? $imagePath
            : rtrim($baseUrl, '/') . '/' . ltrim($imagePath, '/');

        $siteName = (string) ($options['siteName'] ?? 'Innaynova Tech Limited');
        $title = (string) ($options['title'] ?? $siteName);
        $description = (string) ($options['description'] ?? 'Premium software development and technology solutions.');
        $type = (string) ($options['type'] ?? 'website');

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    'name' => $siteName,
                    'url' => rtrim($baseUrl, '/') . '/',
                    'logo' => rtrim($baseUrl, '/') . '/images/logo/inaynova-logo.jpeg',
                    'email' => 'info@innaynovatech.com',
                    'telephone' => '+44 739 966 1739',
                    'sameAs' => [],
                ],
                [
                    '@type' => 'WebSite',
                    'name' => $siteName,
                    'url' => rtrim($baseUrl, '/') . '/',
                    'inLanguage' => 'en-GB',
                ],
                [
                    '@type' => 'WebPage',
                    'name' => $title,
                    'description' => $description,
                    'url' => $canonical,
                    'isPartOf' => [
                        '@type' => 'WebSite',
                        'url' => rtrim($baseUrl, '/') . '/',
                    ],
                ],
            ],
        ];

        return [
            'canonical' => $canonical,
            'baseUrl' => $baseUrl,
            'title' => $title,
            'description' => $description,
            'type' => $type,
            'image' => $imageUrl,
            'robots' => $isProduction ? 'index,follow,max-image-preview:large' : 'noindex,nofollow,noarchive',
            'jsonLd' => json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        ];
    }
}