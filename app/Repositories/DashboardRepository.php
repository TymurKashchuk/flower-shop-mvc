<?php

namespace app\Repositories;

use core\Database;
use PDO;

class DashboardRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getStats(): array
    {
        $productStats = $this->db->query("
            SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN stock <= 3 THEN 1 ELSE 0 END) AS low_stock
            FROM products
        ")->fetch();

        $reviewStats = $this->db->query("
            SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN is_active = 0 THEN 1 ELSE 0 END) AS pending
            FROM reviews
        ")->fetch();

        $orderStats = $this->db->query("
            SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN status = 'new' THEN 1 ELSE 0 END) AS new_orders,
                COALESCE(SUM(CASE WHEN status = 'done' THEN total ELSE 0 END), 0) AS revenue
            FROM orders
        ")->fetch();

        return [
            'products' => (int)($productStats['total'] ?? 0),
            'low_stock' => (int)($productStats['low_stock'] ?? 0),
            'news' => (int)$this->db->query("SELECT COUNT(*) FROM news")->fetchColumn(),
            'reviews' => (int)($reviewStats['total'] ?? 0),
            'pending_reviews' => (int)($reviewStats['pending'] ?? 0),
            'orders' => (int)($orderStats['total'] ?? 0),
            'new_orders' => (int)($orderStats['new_orders'] ?? 0),
            'revenue' => (float)($orderStats['revenue'] ?? 0),
        ];
    }

    public function getRecentOrders(int $limit = 5): array
    {
        $stmt = $this->db->prepare("
            SELECT id, name, phone, total, status, created_at, delivery_type
            FROM orders
            ORDER BY id DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function getRecentReviews(int $limit = 4): array
    {
        $stmt = $this->db->prepare("
            SELECT r.id, COALESCE(u.name, 'Анонім') AS user_name, r.rating, r.text, r.is_active, r.created_at, p.name AS product_name
            FROM reviews r
            LEFT JOIN users u ON u.id = r.user_id
            LEFT JOIN products p ON p.id = r.product_id
            ORDER BY r.is_active ASC, r.id DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function getSidebarBadges(): array
    {
        return [
            'pending_reviews' => (int)$this->db->query("SELECT COUNT(*) FROM reviews WHERE is_active = 0")->fetchColumn(),
            'new_orders' => (int)$this->db->query("SELECT COUNT(*) FROM orders WHERE status = 'new'")->fetchColumn(),
        ];
    }
}
