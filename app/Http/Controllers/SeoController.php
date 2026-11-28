<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Response;

class SeoController
{
    /**
     * Generate dynamic XML sitemap.
     */
    public function sitemap(): Response
    {
        $baseUrl = url('/');
        $staticRoutes = [
            ['url' => $baseUrl, 'priority' => '1.0', 'changefreq' => 'daily', 'lastmod' => date('Y-m-d')],
            ['url' => route('menu'), 'priority' => '0.9', 'changefreq' => 'daily', 'lastmod' => date('Y-m-d')],
            ['url' => route('about'), 'priority' => '0.8', 'changefreq' => 'weekly', 'lastmod' => date('Y-m-d')],
            ['url' => route('reservation.index'), 'priority' => '0.9', 'changefreq' => 'weekly', 'lastmod' => date('Y-m-d')],
            ['url' => route('offers'), 'priority' => '0.8', 'changefreq' => 'daily', 'lastmod' => date('Y-m-d')],
            ['url' => route('gallery'), 'priority' => '0.7', 'changefreq' => 'weekly', 'lastmod' => date('Y-m-d')],
            ['url' => route('events'), 'priority' => '0.8', 'changefreq' => 'weekly', 'lastmod' => date('Y-m-d')],
            ['url' => route('reviews'), 'priority' => '0.7', 'changefreq' => 'weekly', 'lastmod' => date('Y-m-d')],
            ['url' => route('contact'), 'priority' => '0.7', 'changefreq' => 'monthly', 'lastmod' => date('Y-m-d')],
            ['url' => route('faq'), 'priority' => '0.6', 'changefreq' => 'monthly', 'lastmod' => date('Y-m-d')],
            ['url' => route('privacy'), 'priority' => '0.5', 'changefreq' => 'monthly', 'lastmod' => date('Y-m-d')],
            ['url' => route('terms'), 'priority' => '0.5', 'changefreq' => 'monthly', 'lastmod' => date('Y-m-d')],
        ];

        // Dynamic products
        $products = Product::where('is_available', true)->get(['slug', 'updated_at']);
        $categories = Category::where('is_active', true)->get(['slug', 'updated_at']);

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" ';
        $xml .= 'xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">';

        foreach ($staticRoutes as $item) {
            $xml .= '<url>';
            $xml .= '<loc>' . htmlspecialchars($item['url']) . '</loc>';
            $xml .= '<lastmod>' . $item['lastmod'] . '</lastmod>';
            $xml .= '<changefreq>' . $item['changefreq'] . '</changefreq>';
            $xml .= '<priority>' . $item['priority'] . '</priority>';
            $xml .= '</url>';
        }

        foreach ($categories as $category) {
            $xml .= '<url>';
            $xml .= '<loc>' . htmlspecialchars(route('menu') . '?category=' . $category->slug) . '</loc>';
            $xml .= '<lastmod>' . ($category->updated_at ? $category->updated_at->format('Y-m-d') : date('Y-m-d')) . '</lastmod>';
            $xml .= '<changefreq>weekly</changefreq>';
            $xml .= '<priority>0.8</priority>';
            $xml .= '</url>';
        }

        foreach ($products as $product) {
            $xml .= '<url>';
            $xml .= '<loc>' . htmlspecialchars(route('product.details', $product->slug)) . '</loc>';
            $xml .= '<lastmod>' . ($product->updated_at ? $product->updated_at->format('Y-m-d') : date('Y-m-d')) . '</lastmod>';
            $xml .= '<changefreq>daily</changefreq>';
            $xml .= '<priority>0.85</priority>';
            $xml .= '</url>';
        }

        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
            'X-Robots-Tag' => 'noindex',
        ]);
    }

    /**
     * Generate dynamic robots.txt.
     */
    public function robots(): Response
    {
        $sitemapUrl = url('/sitemap.xml');
        $content = "User-agent: *\n";
        $content .= "Allow: /\n";
        $content .= "Disallow: /admin/\n";
        $content .= "Disallow: /customer/\n";
        $content .= "Disallow: /checkout\n";
        $content .= "Disallow: /cart\n";
        $content .= "Disallow: /api/\n\n";
        $content .= "Sitemap: {$sitemapUrl}\n";

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
        ]);
    }
}
