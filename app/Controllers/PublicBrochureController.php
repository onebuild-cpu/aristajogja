<?php
namespace App\Controllers;

use PDO;
use App\Core\Controller;
use App\Core\Seo;
use App\Models\CategoryModel;
use App\Models\PageModel;
use App\Models\SeoMetaModel;

class PublicBrochureController extends Controller
{
    private CategoryModel $categoryModel;
    private PageModel $pageModel;
    private SeoMetaModel $seoMetaModel;

    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo);
        $this->categoryModel = new CategoryModel($pdo);
        $this->pageModel = new PageModel($pdo);
        $this->seoMetaModel = new SeoMetaModel($pdo);
    }

    /**
     * Render category hub page, e.g. /byd
     */
    public function category(string $categorySlug): void
    {
        $category = $this->categoryModel->findBySlug($categorySlug);
        if (!$category) {
            $this->render404();
            return;
        }

        $pages = $this->pageModel->findPublishedByCategoryId((int) $category['id']);
        $seo = $this->seoMetaModel->findByMeta('category', (int) $category['id']) ?? [];

        $pageTitle = !empty($seo['seo_title']) ? $seo['seo_title'] : $category['name'] . ' - AristaJogja';
        $metaDescription = !empty($seo['seo_description'])
            ? $seo['seo_description']
            : Seo::plainText((string) ($category['description'] ?? ''), 160);

        $breadcrumbs = Seo::breadcrumbJsonLd([
            ['label' => 'Beranda', 'path' => '/'],
            ['label' => $category['name'], 'path' => '/' . $category['slug']],
        ]);

        $this->view('public/brochures/category', [
            'pageTitle' => $pageTitle,
            'metaDescription' => $metaDescription,
            'canonicalUrl' => !empty($seo['canonical_url']) ? $seo['canonical_url'] : Seo::absoluteUrl('/' . $category['slug']),
            'robotsTag' => !empty($seo['robots_tag']) ? $seo['robots_tag'] : 'index, follow',
            'ogDescription' => $seo['og_description'] ?? $metaDescription,
            'twitterDescription' => $seo['twitter_description'] ?? $metaDescription,
            'schemaMarkup' => $seo['schema_markup'] ?? $breadcrumbs,
            'category' => $category,
            'pages' => $pages,
        ]);
    }

    /**
     * Render digital brochure page, e.g. /byd/seal
     */
    public function show(string $categorySlug, string $pageSlug): void
    {
        $page = $this->pageModel->findPublishedByCategoryAndSlug($categorySlug, $pageSlug);
        if (!$page) {
            $this->render404();
            return;
        }

        $seo = $this->seoMetaModel->findByMeta('page', (int) $page['id']) ?? [];
        $nonce = $GLOBALS['csp_nonce'] ?? '';

        // Automatically inject CSP nonce into inline <script> tags without a src attribute
        $renderedHtml = (string) $page['html_content'];
        if ($nonce !== '') {
            $renderedHtml = (string) preg_replace_callback(
                '/<script\b(?![^>]*\bsrc\s*=)(?![^>]*\bnonce\s*=)([^>]*)>/i',
                static function ($m) use ($nonce) {
                    return '<script nonce="' . htmlspecialchars($nonce, ENT_QUOTES, 'UTF-8') . '"' . $m[1] . '>';
                },
                $renderedHtml
            );
        }

        $pageTitle = !empty($seo['seo_title']) ? $seo['seo_title'] : $page['title'] . ' - ' . $page['category_name'] . ' AristaJogja';
        $metaDescription = !empty($seo['seo_description'])
            ? $seo['seo_description']
            : Seo::plainText($renderedHtml, 160);

        $pagePath = '/' . $page['category_slug'] . '/' . $page['slug'];
        $breadcrumbs = Seo::breadcrumbJsonLd([
            ['label' => 'Beranda', 'path' => '/'],
            ['label' => $page['category_name'], 'path' => '/' . $page['category_slug']],
            ['label' => $page['title'], 'path' => $pagePath],
        ]);

        $this->view('public/brochures/show', [
            'pageTitle' => $pageTitle,
            'metaDescription' => $metaDescription,
            'canonicalUrl' => !empty($seo['canonical_url']) ? $seo['canonical_url'] : Seo::absoluteUrl($pagePath),
            'robotsTag' => !empty($seo['robots_tag']) ? $seo['robots_tag'] : 'index, follow',
            'ogDescription' => $seo['og_description'] ?? $metaDescription,
            'twitterDescription' => $seo['twitter_description'] ?? $metaDescription,
            'schemaMarkup' => !empty($seo['schema_markup']) ? $seo['schema_markup'] : $breadcrumbs,
            'customHeadTags' => $seo['custom_head_tags'] ?? '',
            'customBody' => $seo['custom_body'] ?? '',
            'customFooter' => $seo['custom_footer'] ?? '',
            'page' => $page,
            'renderedHtml' => $renderedHtml,
        ]);
    }

    private function render404(): void
    {
        http_response_code(404);
        $file = __DIR__ . '/../../views/errors/404.php';
        if (file_exists($file)) {
            $pageTitle = '404 - Halaman Tidak Ditemukan';
            require $file;
        } else {
            echo '<h1>404 - Halaman Tidak Ditemukan</h1>';
        }
    }
}