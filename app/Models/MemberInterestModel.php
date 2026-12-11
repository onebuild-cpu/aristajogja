<?php
namespace App\Models;

use App\Core\Model;
use App\Core\Dotenv;
use App\Core\ReservedSlugs;

/**
 * Stores which product categories a member is interested in.
 */
class MemberInterestModel extends Model
{
    protected string $table = 'member_interests';
    protected bool $timestamps = false;

    /**
     * Resolve a catalog URL or path to a category (and optional product) ID.
     * Returns an empty array when the URL is not a published catalog page of this site.
     */
    public function resolveFromUrl(string $url): array
    {
        $url = trim($url);
        if ($url === '') {
            return [];
        }

        $parts = parse_url($url);
        if ($parts === false) {
            return [];
        }

        if (isset($parts['host'])) {
            $appHost = (string) parse_url((string) Dotenv::get('APP_URL', ''), PHP_URL_HOST);
            if ($appHost === '' || strcasecmp($appHost, (string) $parts['host']) !== 0) {
                return [];
            }
        }

        $path = '';
        if (isset($parts['path'])) {
            $path = (string) $parts['path'];
        }

        $base = '';
        if (isset($GLOBALS['base'])) {
            $base = rtrim((string) parse_url((string) $GLOBALS['base'], PHP_URL_PATH), '/');
        }
        if ($base !== '' && strpos($path, $base . '/') === 0) {
            $path = substr($path, strlen($base));
        }

        $segments = explode('/', trim($path, '/'));
        $count = count($segments);
        if ($count < 1 || $count > 2) {
            return [];
        }
        foreach ($segments as $segment) {
            if (preg_match('/^[a-z0-9-]+$/', $segment) !== 1) {
                return [];
            }
        }
        if (ReservedSlugs::isReserved($segments[0])) {
            return [];
        }

        $category = $this->queryOne(
            "SELECT id FROM categories WHERE slug = ? AND status = 'published' LIMIT 1",
            [$segments[0]]
        );
        if (!$category) {
            return [];
        }

        $result = ['category_id' => (int) $category['id'], 'product_id' => 0];

        if ($count === 2) {
            $product = $this->queryOne(
                "SELECT id FROM products WHERE slug = ? AND category_id = ? AND status = 'published' LIMIT 1",
                [$segments[1], (int) $category['id']]
            );
            if ($product) {
                $result['product_id'] = (int) $product['id'];
            }
        }

        return $result;
    }

    /**
     * Log an interest row for the logged-in member, if there is one.
     * Does nothing for staff and guests. Never throws, so tracking errors cannot break a page.
     * A dedupe window above 0 skips the row when the same member, category, product
     * and action were already logged within that many seconds.
     */
    public function trackVisitor(int $categoryId, ?int $productId, string $actionType, int $dedupeSeconds = 0): void
    {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'visitor') {
            return;
        }
        if (empty($_SESSION['user_id'])) {
            return;
        }
        if (!in_array($actionType, ['view', 'wishlist', 'click'], true)) {
            return;
        }
        if ($categoryId <= 0) {
            return;
        }

        $memberId = (int) $_SESSION['user_id'];

        try {
            if ($dedupeSeconds > 0) {
                $seconds = (int) $dedupeSeconds;
                $existing = $this->queryOne(
                    "SELECT id FROM {$this->table}
                     WHERE member_id = ? AND category_id = ? AND product_id <=> ? AND action_type = ?
                       AND created_at >= DATE_SUB(NOW(), INTERVAL {$seconds} SECOND)
                     LIMIT 1",
                    [$memberId, $categoryId, $productId, $actionType]
                );
                if ($existing) {
                    return;
                }
            }

            $this->insert([
                'member_id' => $memberId,
                'category_id' => $categoryId,
                'product_id' => $productId,
                'action_type' => $actionType,
            ]);
        } catch (\Throwable $e) {
            return;
        }
    }

    /**
     * Log the sign-up attribution row for a new member.
     */
    public function logSignup(int $memberId, int $categoryId, ?int $productId): int
    {
        return $this->insert([
            'member_id' => $memberId,
            'category_id' => $categoryId,
            'product_id' => $productId,
            'action_type' => 'signup',
        ]);
    }
}
