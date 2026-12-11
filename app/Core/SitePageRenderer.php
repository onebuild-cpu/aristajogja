<?php
namespace App\Core;

use PDO;
use App\Models\ArticleModel;
use App\Models\CategoryModel;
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
     * Proses shortcode dinamis seperti {{LATEST_ARTICLES:3}} dan {{BYD_MODELS}}
     */
    public static function expandShortcodes(PDO $pdo, string $html): string
    {
        $base = rtrim((string) ($GLOBALS['base'] ?? ''), '/');

        // 1. {{LATEST_ARTICLES}} atau {{LATEST_ARTICLES:6}}
        if (strpos($html, '{{LATEST_ARTICLES') !== false) {
            $html = (string) preg_replace_callback('/\{\{LATEST_ARTICLES(?::(\d+))?\}\}/', static function ($m) use ($pdo, $base) {
                $limit = isset($m[1]) ? max(1, min(12, (int) $m[1])) : 3;
                $stmt = $pdo->prepare("SELECT title, slug, excerpt, thumbnail, created_at FROM articles WHERE status = 'published' ORDER BY created_at DESC LIMIT ?");
                $stmt->bindValue(1, $limit, PDO::PARAM_INT);
                $stmt->execute();
                $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (empty($rows)) {
                    return '<div class="arista-articles-empty text-muted">Belum ada artikel yang dipublikasikan.</div>';
                }

                $out = '<div class="row g-4 arista-articles-grid">';
                foreach ($rows as $row) {
                    $title = htmlspecialchars((string) $row['title'], ENT_QUOTES, 'UTF-8');
                    $url = htmlspecialchars($base . '/artikel/' . $row['slug'], ENT_QUOTES, 'UTF-8');
                    $excerpt = htmlspecialchars(Seo::plainText((string) ($row['excerpt'] ?? ''), 120), ENT_QUOTES, 'UTF-8');
                    $thumb = !empty($row['thumbnail']) ? htmlspecialchars($base . $row['thumbnail'], ENT_QUOTES, 'UTF-8') : '';

                    $out .= '<div class="col-md-4"><article class="card h-100 shadow-sm arista-article-card">';
                    if ($thumb !== '') {
                        $out .= '<a href="' . $url . '"><img src="' . $thumb . '" alt="' . $title . '" class="card-img-top object-fit-cover" style="height:200px" loading="lazy"></a>';
                    }
                    $out .= '<div class="card-body d-flex flex-column">';
                    $out .= '<h3 class="h5 card-title"><a href="' . $url . '" class="text-decoration-none text-dark">' . $title . '</a></h3>';
                    if ($excerpt !== '') {
                        $out .= '<p class="card-text text-muted small">' . $excerpt . '...</p>';
                    }
                    $out .= '<a href="' . $url . '" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Baca Selengkapnya</a>';
                    $out .= '</div></article></div>';
                }
                $out .= '</div>';
                return $out;
            }, $html);
        }

        // 2. {{BYD_MODELS}} atau {{CATEGORY_MODELS:byd}}
        if (strpos($html, '{{BYD_MODELS}}') !== false || strpos($html, '{{CATEGORY_MODELS:') !== false) {
            $html = str_replace('{{BYD_MODELS}}', '{{CATEGORY_MODELS:byd}}', $html);
            $html = (string) preg_replace_callback('/\{\{CATEGORY_MODELS:([a-z0-9-]+)\}\}/', static function ($m) use ($pdo, $base) {
                $catSlug = $m[1];
                $stmt = $pdo->prepare(
                    "SELECT p.title, p.slug, c.name AS category_name, c.slug AS category_slug
                     FROM pages p
                     INNER JOIN categories c ON c.id = p.category_id
                     WHERE c.slug = ? AND c.is_active = 1 AND p.status = 'published'
                     ORDER BY p.title ASC"
                );
                $stmt->execute([$catSlug]);
                $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (empty($rows)) {
                    return '<div class="arista-models-empty text-muted">Katalog unit segera hadir.</div>';
                }

                $out = '<div class="row g-4 arista-models-grid">';
                foreach ($rows as $row) {
                    $title = htmlspecialchars((string) $row['title'], ENT_QUOTES, 'UTF-8');
                    $catName = htmlspecialchars((string) $row['category_name'], ENT_QUOTES, 'UTF-8');
                    $url = htmlspecialchars($base . '/' . $row['category_slug'] . '/' . $row['slug'], ENT_QUOTES, 'UTF-8');

                    $out .= '<div class="col-md-6 col-lg-4"><div class="card h-100 shadow-sm arista-model-card">';
                    $out .= '<div class="card-body d-flex flex-column">';
                    $out .= '<span class="badge bg-dark align-self-start mb-2">' . $catName . '</span>';
                    $out .= '<h3 class="h5 card-title">' . $title . '</h3>';
                    $out .= '<a href="' . $url . '" class="btn btn-primary mt-auto">Lihat Brosur Digital</a>';
                    $out .= '</div></div></div>';
                }
                $out .= '</div>';
                return $out;
            }, $html);
        }

        return $html;
    }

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
            $expandedHtml = self::expandShortcodes($pdo, (string) $page['html_content']);
            $renderedHtml = self::injectNonce($expandedHtml);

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