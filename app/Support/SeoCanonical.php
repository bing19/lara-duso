<?php

namespace App\Support;

use App\Http\Middleware\LocaleMiddleware;
use Illuminate\Http\Request;

class SeoCanonical
{
    /**
     * Build the preferred public URL for the current HTML page.
     *
     * Query parameters are deliberately excluded because filters, sorting,
     * pagination controls and tracking parameters are not separate SEO pages.
     */
    public static function url(Request $request): string
    {
        $path = self::localizedPath($request);
        $baseUrl = rtrim(config('seo.canonical_url', 'https://duso.ua'), '/');

        return $baseUrl . '/' . $path;
    }

    /**
     * Return the normalized localized path without a host or query string.
     */
    public static function localizedPath(Request $request, ?string $locale = null): string
    {
        $segments = array_values(array_filter(explode('/', trim($request->path(), '/')), 'strlen'));
        $requestLocale = LocaleMiddleware::$mainLanguage;

        if (!empty($segments) && in_array($segments[0], LocaleMiddleware::$languages, true)) {
            $requestLocale = array_shift($segments);
        }

        $locale = $locale ?: $requestLocale;
        if (!in_array($locale, LocaleMiddleware::$languages, true)) {
            $locale = LocaleMiddleware::$mainLanguage;
        }

        // City URLs currently render the same content as the localized home page.
        if (!empty($segments) && $segments[0] === 'in') {
            $segments = [];
        }

        // The embed route renders a product page through a different URL.
        // Consolidate it with the regular product URL.
        if (!empty($segments) && $segments[0] === 'embed' && !empty($segments[1])) {
            $segments = ['product', $segments[1]];
        }

        return $locale . (!empty($segments) ? '/' . implode('/', $segments) : '');
    }

    public static function alternateUrl(Request $request, string $locale): string
    {
        $baseUrl = rtrim(config('seo.canonical_url', 'https://duso.ua'), '/');

        return $baseUrl . '/' . self::localizedPath($request, $locale);
    }
}
