<?php
namespace App\Models;

use PDO;
use App\Core\Model;

class PageModel extends Model
{
    protected string $table = 'pages';

    public function findAllWithCategory(): array
    {
        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug
                FROM {$this->table} p
                INNER JOIN categories c ON c.id = p.category_id
                ORDER BY p.updated_at DESC, p.id DESC";
        return $this->query($sql);
    }

    public function findById(int $id): ?array
    {
        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug
                FROM {$this->table} p
                INNER JOIN categories c ON c.id = p.category_id
                WHERE p.id = ? LIMIT 1";
        return $this->queryOne($sql, [$id]);
    }

    public function findPublishedByCategoryAndSlug(string $categorySlug, string $pageSlug): ?array
    {
        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug
                FROM {$this->table} p
                INNER JOIN categories c ON c.id = p.category_id
                WHERE c.slug = ? AND c.is_active = 1 AND p.slug = ? AND p.status = 'published'
                LIMIT 1";
        return $this->queryOne($sql, [$categorySlug, $pageSlug]);
    }

    public function findPublishedByCategoryId(int $categoryId): array
    {
        $sql = "SELECT id, category_id, title, slug, status, created_at, updated_at
                FROM {$this->table}
                WHERE category_id = ? AND status = 'published'
                ORDER BY title ASC";
        return $this->query($sql, [$categoryId]);
    }

    public function slugExistsInCategory(int $categoryId, string $slug, int $ignoreId = 0): bool
    {
        $row = $this->queryOne(
            "SELECT id FROM {$this->table} WHERE category_id = ? AND slug = ? AND id != ?",
            [$categoryId, $slug, $ignoreId]
        );
        return $row !== null;
    }

    public function getAllPublishedForSitemap(): array
    {
        $sql = "SELECT p.slug AS page_slug, p.updated_at, p.created_at, c.slug AS category_slug
                FROM {$this->table} p
                INNER JOIN categories c ON c.id = p.category_id
                WHERE p.status = 'published' AND c.is_active = 1
                ORDER BY p.updated_at DESC";
        return $this->query($sql);
    }

    public function findPublishedSitePage(string $slug): ?array
    {
        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug
                FROM {$this->table} p
                INNER JOIN categories c ON c.id = p.category_id
                WHERE c.slug = 'site-pages' AND p.slug = ? AND p.status = 'published'
                LIMIT 1";
        return $this->queryOne($sql, [$slug]);
    }
}
