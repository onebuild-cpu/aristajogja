<?php
namespace App\Controllers;

use PDO;
use App\Core\Controller;
use App\Core\CsrfProtection;
use App\Core\Validator;
use App\Models\CategoryModel;
use App\Models\PageModel;
use App\Models\SeoMetaModel;
use App\Models\SettingModel;
use Exception;

class AdminPageController extends Controller
{
    private PageModel $pageModel;
    private CategoryModel $categoryModel;
    private SeoMetaModel $seoMetaModel;
    private SettingModel $settingModel;

    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo);
        $this->pageModel = new PageModel($pdo);
        $this->categoryModel = new CategoryModel($pdo);
        $this->seoMetaModel = new SeoMetaModel($pdo);
        $this->settingModel = new SettingModel($pdo);
    }

    public function index(): void
    {
                $role = strtolower((string) ($_SESSION['role'] ?? ''));
        if (!in_array($role, ['admin', 'root'], true)) {
            $_SESSION['error'] = 'Access denied. Admin privileges required.';
            $this->redirect('/dashboard');
            return;
        }
        $pages = $this->pageModel->findAllWithCategory();

        $this->view('dashboard/pages/index', [
            'pageTitle' => 'Pages (Digital Brochures)',
            'metaDescription' => 'Manage vehicle brochure pages',
            'currentPage' => 'pages',
            'pages' => $pages,
        ]);
    }

    public function create(): void
    {
                $role = strtolower((string) ($_SESSION['role'] ?? ''));
        if (!in_array($role, ['admin', 'root'], true)) {
            $_SESSION['error'] = 'Access denied. Admin privileges required.';
            $this->redirect('/dashboard');
            return;
        }
        $categories = $this->categoryModel->findAllOrdered();

        $this->view('dashboard/pages/form', [
            'pageTitle' => 'Create Brochure Page',
            'currentPage' => 'pages',
            'mode' => 'create',
            'categories' => $categories,
            'error' => '',
            'old' => [
                'category_id' => !empty($categories) ? $categories[0]['id'] : 1,
                'title' => '',
                'slug' => '',
                'html_content' => '',
                'status' => 'published',
            ],
            'seoMeta' => [
                'robots_tag' => 'index, follow',
                'schema_markup' => $this->settingModel->getValue('default_schema'),
                'custom_head_tags' => $this->settingModel->getValue('default_custom_head'),
                'custom_body' => $this->settingModel->getValue('default_custom_body'),
                'custom_footer' => $this->settingModel->getValue('default_custom_footer'),
            ],
        ]);
    }

    public function store(): void
    {
                $role = strtolower((string) ($_SESSION['role'] ?? ''));
        if (!in_array($role, ['admin', 'root'], true)) {
            $_SESSION['error'] = 'Access denied. Admin privileges required.';
            $this->redirect('/dashboard');
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/dashboard/pages');
            return;
        }
        CsrfProtection::requireValidToken();

        try {
            $data = $this->collectInput(0);
            $seoData = $this->collectSeoInput();
            $newId = $this->pageModel->insert($data);
            $this->seoMetaModel->saveMeta('page', $newId, $seoData);
            $_SESSION['success'] = 'Brochure page created successfully.';
            $this->redirect('/dashboard/pages');
        } catch (Exception $e) {
            $this->view('dashboard/pages/form', [
                'pageTitle' => 'Create Brochure Page',
                'currentPage' => 'pages',
                'mode' => 'create',
                'categories' => $this->categoryModel->findAllOrdered(),
                'error' => $e->getMessage(),
                'old' => $_POST,
                'seoMeta' => $_POST,
            ]);
        }
    }

    public function edit(string $id): void
    {
                $role = strtolower((string) ($_SESSION['role'] ?? ''));
        if (!in_array($role, ['admin', 'root'], true)) {
            $_SESSION['error'] = 'Access denied. Admin privileges required.';
            $this->redirect('/dashboard');
            return;
        }
        $id = (int) $id;
        $page = $this->pageModel->findById($id);
        if (!$page) {
            $_SESSION['error'] = 'Page not found.';
            $this->redirect('/dashboard/pages');
            return;
        }
        $seo = $this->seoMetaModel->findByMeta('page', $id) ?? [];

        $this->view('dashboard/pages/form', [
            'pageTitle' => 'Edit Brochure Page',
            'currentPage' => 'pages',
            'mode' => 'edit',
            'page' => $page,
            'categories' => $this->categoryModel->findAllOrdered(),
            'error' => '',
            'old' => $page,
            'seoMeta' => $seo,
        ]);
    }

    public function update(string $id): void
    {
                $role = strtolower((string) ($_SESSION['role'] ?? ''));
        if (!in_array($role, ['admin', 'root'], true)) {
            $_SESSION['error'] = 'Access denied. Admin privileges required.';
            $this->redirect('/dashboard');
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/dashboard/pages');
            return;
        }
        CsrfProtection::requireValidToken();

        $id = (int) $id;
        $page = $this->pageModel->findById($id);
        if (!$page) {
            $_SESSION['error'] = 'Page not found.';
            $this->redirect('/dashboard/pages');
            return;
        }

        try {
            $data = $this->collectInput($id);
            $seoData = $this->collectSeoInput();
            $this->pageModel->update($id, $data);
            $this->seoMetaModel->saveMeta('page', $id, $seoData);
            $_SESSION['success'] = 'Brochure page updated successfully.';
            $this->redirect('/dashboard/pages');
        } catch (Exception $e) {
            $this->view('dashboard/pages/form', [
                'pageTitle' => 'Edit Brochure Page',
                'currentPage' => 'pages',
                'mode' => 'edit',
                'page' => $page,
                'categories' => $this->categoryModel->findAllOrdered(),
                'error' => $e->getMessage(),
                'old' => $_POST,
                'seoMeta' => $_POST,
            ]);
        }
    }

    public function delete(string $id): void
    {
                $role = strtolower((string) ($_SESSION['role'] ?? ''));
        if (!in_array($role, ['admin', 'root'], true)) {
            $_SESSION['error'] = 'Access denied. Admin privileges required.';
            $this->redirect('/dashboard');
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/dashboard/pages');
            return;
        }
        CsrfProtection::requireValidToken();

        $id = (int) $id;
        $this->pageModel->delete($id);
        $seo = $this->seoMetaModel->findByMeta('page', $id);
        if ($seo) {
            $this->seoMetaModel->delete((int) $seo['id']);
        }
        $_SESSION['success'] = 'Brochure page deleted successfully.';
        $this->redirect('/dashboard/pages');
    }

    private function collectInput(int $ignoreId): array
    {
        $categoryId = (int) ($_POST['category_id'] ?? 0);
        if (!$this->categoryModel->findById($categoryId)) {
            throw new Exception('Please select a valid category.');
        }

        $title = Validator::sanitize($_POST['title'] ?? '', 255);
        if ($title === '') {
            throw new Exception('Page title is required.');
        }

        $slug = $this->slugify($_POST['slug'] ?? '');
        if ($slug === '') {
            $slug = $this->slugify($title);
        }
        if ($slug === '') {
            throw new Exception('Page slug is required.');
        }
        if ($this->pageModel->slugExistsInCategory($categoryId, $slug, $ignoreId)) {
            throw new Exception('This slug already exists under the selected category.');
        }

        // Keep raw HTML + inline <style> + inline <script> intact for digital brochures (root-only)
        $htmlContent = (string) ($_POST['html_content'] ?? '');
        if (trim($htmlContent) === '') {
            throw new Exception('HTML brochure content cannot be empty.');
        }

        $status = Validator::sanitize($_POST['status'] ?? 'draft', 20);
        if (!in_array($status, ['draft', 'published'], true)) {
            $status = 'draft';
        }

        return [
            'category_id' => $categoryId,
            'title' => $title,
            'slug' => $slug,
            'html_content' => $htmlContent,
            'status' => $status,
        ];
    }

    private function collectSeoInput(): array
    {
        $seoData = [
            'seo_title' => Validator::sanitize($_POST['seo_title'] ?? '', 255),
            'seo_description' => Validator::sanitize($_POST['seo_description'] ?? '', 5000),
            'canonical_url' => Validator::sanitize($_POST['canonical_url'] ?? '', 255),
            'robots_tag' => Validator::sanitize($_POST['robots_tag'] ?? 'index, follow', 50),
            'og_description' => Validator::sanitize($_POST['og_description'] ?? '', 5000),
            'twitter_description' => Validator::sanitize($_POST['twitter_description'] ?? '', 5000),
        ];

        $rawSchema = trim((string) ($_POST['schema_markup'] ?? ''));
        if ($rawSchema !== '') {
            $rawSchema = preg_replace('/^<script\b[^>]*>(.*)<\/script>$/is', '$1', $rawSchema);
            json_decode($rawSchema, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception('Schema markup must be valid JSON.');
            }
        }
        $seoData['schema_markup'] = $rawSchema;
        $seoData['custom_head_tags'] = Validator::sanitize($_POST['custom_head_tags'] ?? '', 5000, true);
        $seoData['custom_body'] = Validator::sanitize($_POST['custom_body'] ?? '', 5000, true);
        $seoData['custom_footer'] = Validator::sanitize($_POST['custom_footer'] ?? '', 5000, true);

        return $seoData;
    }

    private function slugify(string $val): string
    {
        return trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower(trim($val))), '-');
    }
}