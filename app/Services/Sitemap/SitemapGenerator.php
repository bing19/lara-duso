<?php

namespace App\Services\Sitemap;

use Carbon\Carbon;
use DB;

class SitemapGenerator
{
    private $baseUrl;
    private $locales;
    private $source;

    public function __construct()
    {
        $this->baseUrl = rtrim(
            config('seo.canonical_url', config('sitemap.base_url', 'https://duso.ua')),
            '/'
        );
        $this->locales = config('sitemap.locales', ['ua', 'ru']);
        $this->source = config('sitemap.source', 'duso');
    }

    public function path()
    {
        return public_path(config('sitemap.path', 'sitemap.xml'));
    }

    public function isFresh($days)
    {
        if (!is_file($this->path())) {
            return false;
        }

        $modifiedAt = filemtime($this->path());

        return $modifiedAt !== false && $modifiedAt >= time() - ((int) $days * 86400);
    }

    public function generate()
    {
        $targetPath = $this->path();
        $temporaryPath = tempnam(dirname($targetPath), 'sitemap_');

        if ($temporaryPath === false) {
            throw new \RuntimeException('Unable to create a temporary sitemap file.');
        }

        $handle = fopen($temporaryPath, 'wb');

        if ($handle === false) {
            @unlink($temporaryPath);
            throw new \RuntimeException('Unable to open a temporary sitemap file.');
        }

        $seen = [];
        $count = 0;

        try {
            fwrite($handle, "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n");
            fwrite($handle, '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n");

            $count += $this->writeStaticPages($handle, $seen);
            $count += $this->writeDatabasePages($handle, $seen);
            $count += $this->writeCategories($handle, $seen);
            $count += $this->writeBrands($handle, $seen);
            $count += $this->writeProducts($handle, $seen);
            $count += $this->writeBlogPosts($handle, $seen);
            $count += $this->writeBlogCategories($handle, $seen);
            $count += $this->writePromotions($handle, $seen);

            fwrite($handle, "</urlset>\n");
            fclose($handle);

            if (!chmod($temporaryPath, 0644)) {
                throw new \RuntimeException('Unable to set public permissions on the sitemap file.');
            }

            if (!rename($temporaryPath, $targetPath)) {
                throw new \RuntimeException('Unable to replace the sitemap file.');
            }
        } catch (\Throwable $exception) {
            if (is_resource($handle)) {
                fclose($handle);
            }
            @unlink($temporaryPath);

            throw $exception;
        }

        return $count;
    }

    private function writeStaticPages($handle, &$seen)
    {
        $paths = [
            '',
            'products',
            'brands',
            'blog',
            'contact-us',
            'promo',
            'outlet',
            'consulting',
            'consulting/salon-krasotyi-pod-klyuch',
            'consulting/spa-salon-pod-klyuch',
            'consulting/kosmetologicheskij-czentr-pod-klyuch',
        ];
        $count = 0;

        foreach ($this->locales as $locale) {
            foreach ($paths as $path) {
                if ($this->writeUrl($handle, $seen, $locale, $path)) {
                    $count++;
                }
            }
        }

        return $count;
    }

    private function writeDatabasePages($handle, &$seen)
    {
        $routes = [
            10 => 'about-us',
            12 => 'learning',
            13 => 'service',
            14 => 'work',
        ];
        $rows = DB::table('pages')
            ->join('pages_translations', 'pages.id', '=', 'pages_translations.page_id')
            ->where('pages.source', 'like', '%' . $this->source . '%')
            ->where('pages.is_active', true)
            ->whereIn('pages.id', array_keys($routes))
            ->whereIn('pages_translations.lang', $this->locales)
            ->select(['pages.id', 'pages_translations.lang'])
            ->distinct()
            ->get();
        $count = 0;

        foreach ($rows as $row) {
            if ($this->writeUrl($handle, $seen, $row->lang, $routes[$row->id])) {
                $count++;
            }
        }

        return $count;
    }

    private function writeCategories($handle, &$seen)
    {
        $rows = DB::table('categories')
            ->join('categories_translations', 'categories.id', '=', 'categories_translations.category_id')
            ->where('categories.source', 'like', '%"' . $this->source . '"%')
            ->where('categories.is_active', true)
            ->whereIn('categories_translations.lang', $this->locales)
            ->whereNotNull('categories.link')
            ->select([
                'categories.id',
                'categories.parent_id',
                'categories.link',
                'categories_translations.lang',
            ])
            ->distinct()
            ->get();

        $nodes = [];
        $translations = [];

        foreach ($rows as $row) {
            $nodes[$row->id] = [
                'parent_id' => (int) $row->parent_id,
                'link' => trim($row->link),
            ];
            $translations[$row->id][$row->lang] = true;
        }

        $cache = [];
        $count = 0;

        foreach ($this->locales as $locale) {
            foreach ($nodes as $id => $node) {
                $path = $this->categoryPath($id, $nodes, $translations, $locale, $cache);

                if ($path !== null && $this->writeUrl($handle, $seen, $locale, 'products/' . $path)) {
                    $count++;
                }
            }
        }

        return $count;
    }

    private function categoryPath($id, $nodes, $translations, $locale, &$cache, $stack = [])
    {
        if (isset($cache[$locale][$id])) {
            return $cache[$locale][$id];
        }

        if (!isset($nodes[$id]) || !isset($translations[$id][$locale]) || isset($stack[$id])) {
            return null;
        }

        $stack[$id] = true;
        $node = $nodes[$id];
        $parts = [];

        if ($node['parent_id'] !== 0) {
            $parentPath = $this->categoryPath(
                $node['parent_id'],
                $nodes,
                $translations,
                $locale,
                $cache,
                $stack
            );

            if ($parentPath === null) {
                return null;
            }

            $parts = explode('/', $parentPath);
        }

        if ($node['link'] === '') {
            return null;
        }

        $parts[] = rawurlencode($node['link']);

        // The application exposes category routes with at most three levels.
        if (count($parts) > 3) {
            return null;
        }

        $cache[$locale][$id] = implode('/', $parts);

        return $cache[$locale][$id];
    }

    private function writeBrands($handle, &$seen)
    {
        $rows = DB::table('brands')
            ->join('brands_translations', 'brands.id', '=', 'brands_translations.brand_id')
            ->where('brands.source', 'like', '%"' . $this->source . '"%')
            ->where('brands.is_active', true)
            ->where('brands.brand_link', '!=', 'prochee')
            ->whereIn('brands_translations.lang', $this->locales)
            ->whereNotNull('brands.brand_link')
            ->select(['brands.brand_link', 'brands_translations.lang'])
            ->distinct()
            ->get();
        $count = 0;

        foreach ($rows as $row) {
            if ($this->writeUrl($handle, $seen, $row->lang, 'brands/' . rawurlencode($row->brand_link))) {
                $count++;
            }
        }

        return $count;
    }

    private function writeProducts($handle, &$seen)
    {
        $query = DB::table('products')
            ->join('products_translations', 'products.id', '=', 'products_translations.product_id')
            ->where('products.source', 'like', '%"' . $this->source . '"%')
            ->where('products.is_active', true)
            ->whereIn('products_translations.lang', $this->locales)
            ->whereNotNull('products.link')
            ->select([
                'products.link',
                'products.updated_at',
                'products_translations.lang',
            ])
            ->orderBy('products.id');
        $count = 0;

        $query->chunk(500, function ($rows) use ($handle, &$seen, &$count) {
            foreach ($rows as $row) {
                if ($this->writeUrl(
                    $handle,
                    $seen,
                    $row->lang,
                    'product/' . rawurlencode($row->link),
                    $row->updated_at
                )) {
                    $count++;
                }
            }
        });

        return $count;
    }

    private function writeBlogPosts($handle, &$seen)
    {
        $query = DB::table('news')
            ->join('news_translations', 'news.id', '=', 'news_translations.news_id')
            ->where('news.source', 'like', '%' . $this->source . '%')
            ->where('news.is_active', true)
            ->whereIn('news_translations.lang', $this->locales)
            ->whereNotNull('news.link')
            ->select([
                'news.link',
                'news.updated_at',
                'news_translations.lang',
            ])
            ->orderBy('news.id');
        $count = 0;

        $query->chunk(500, function ($rows) use ($handle, &$seen, &$count) {
            foreach ($rows as $row) {
                if ($this->writeUrl(
                    $handle,
                    $seen,
                    $row->lang,
                    'blog/' . rawurlencode($row->link),
                    $row->updated_at
                )) {
                    $count++;
                }
            }
        });

        return $count;
    }

    private function writeBlogCategories($handle, &$seen)
    {
        $rows = DB::table('news_categories')
            ->join('news_categories_translations', 'news_categories.id', '=', 'news_categories_translations.cat_id')
            ->whereIn('news_categories_translations.lang', $this->locales)
            ->whereNotNull('news_categories.link')
            ->select([
                'news_categories.link',
                'news_categories_translations.lang',
            ])
            ->distinct()
            ->get();
        $count = 0;

        foreach ($rows as $row) {
            if ($this->writeUrl($handle, $seen, $row->lang, 'posts/tagged/' . rawurlencode($row->link))) {
                $count++;
            }
        }

        return $count;
    }

    private function writePromotions($handle, &$seen)
    {
        $rows = DB::table('promo')
            ->where('source', 'like', '%"' . $this->source . '"%')
            ->where('active_till', '>', Carbon::now())
            ->whereNotNull('link')
            ->select('link')
            ->distinct()
            ->get();
        $count = 0;

        foreach ($this->locales as $locale) {
            foreach ($rows as $row) {
                if ($this->writeUrl($handle, $seen, $locale, 'promo/' . rawurlencode($row->link))) {
                    $count++;
                }
            }
        }

        return $count;
    }

    private function writeUrl($handle, &$seen, $locale, $path, $lastmod = null)
    {
        $url = $this->baseUrl . '/' . rawurlencode($locale);

        if ($path !== '') {
            $url .= '/' . ltrim($path, '/');
        }

        if (isset($seen[$url])) {
            return false;
        }

        $seen[$url] = true;
        $xml = '    <url><loc>' . $this->escapeXml($url) . '</loc>';
        $formattedLastmod = $this->formatLastmod($lastmod);

        if ($formattedLastmod !== null) {
            $xml .= '<lastmod>' . $formattedLastmod . '</lastmod>';
        }

        fwrite($handle, $xml . "</url>\n");

        return true;
    }

    private function formatLastmod($value)
    {
        if ($value === null || $value === '') {
            return null;
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->setTimezone(new \DateTimeZone('UTC'))->format('c');
        }

        $timestamp = strtotime($value);

        return $timestamp === false ? null : gmdate('c', $timestamp);
    }

    private function escapeXml($value)
    {
        return htmlspecialchars((string) $value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
