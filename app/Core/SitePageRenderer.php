<?php
namespace App\Core;

use PDO;
use App\Models\PageModel;
use App\Models\SeoMetaModel;

class SitePageRenderer
{
    public static function injectNonce(string $html): string
    {
        $nonce = $GLOBALS['csp_nonce'] ?? '';
        if ($nonce === '' || $html === '') {
            return $html;
        }
        return (string) preg_replace_callback(
            '/<script\b(?![^>]*\bsrc\s*=)(?![^>]*\bnonce\s*=)([^>]*)>/i',
            static function ($m) use ($nonce) {
                return '<script nonce="' . htmlspecialchars($nonce, ENT_QUOTES, 'UTF-8') . '"' . $m[1] . '>';
            },
            $html
        );
    }

    /**
     * Cek apakah ada halaman published di kategori 'site-pages' dengan slug tertentu.
     * Mengembalikan array view data siap pakai atau null jika belum di-override.
     */
    public static function resolve(PDO $pdo, string $slug, string $canonicalPath, string $defaultTitle, string $defaultDesc = ''): ?array
    {
        try {
            $pageModel = new PageModel($pdo);
            $page = $pageModel->findPublishedSitePage($slug);
            if (!$page) {
                return null;
            }

            $seoModel = new SeoMetaModel($pdo);
            $seo = $seoModel->findByMeta('page', (int) $page['id']) ?? [];
            $renderedHtml = self::injectNonce((string) $page['html_content']);

            $pageTitle = !empty($seo['seo_title']) ? $seo['seo_title'] : $defaultTitle;
            $metaDescription = !empty($seo['seo_description'])
                ? $seo['seo_description']
                : ($defaultDesc !== '' ? $defaultDesc : Seo::plainText($renderedHtml, 160));

            return [
                'pageTitle' => $pageTitle,
                'metaDescription' => $metaDescription,
                'canonicalUrl' => !empty($seo['canonical_url']) ? $seo['canonical_url'] : Seo::absoluteUrl($canonicalPath),
                'robotsTag' => !empty($seo['robots_tag']) ? $seo['robots_tag'] : 'index, follow',
                'ogDescription' => $seo['og_description'] ?? $metaDescription,
                'twitterDescription' => $seo['twitter_description'] ?? $metaDescription,
                'schemaMarkup' => $seo['schema_markup'] ?? '',
                'customHeadTags' => $seo['custom_head_tags'] ?? '',
                'customBody' => $seo['custom_body'] ?? '',
                'customFooter' => $seo['custom_footer'] ?? '',
                'page' => $page,
                'renderedHtml' => $renderedHtml,
            ];
        } catch (\Throwable $e) {
            error_log('SitePageRenderer fallback for ' . $slug . ': ' . $e->getMessage());
            return null;
        }
    }
}