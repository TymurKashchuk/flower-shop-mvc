<?php

namespace app\Models;

use core\Model;

class Category extends Model
{
    protected string $table = 'categories';

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE slug = ?");
        $stmt->execute([$slug]);
        return $stmt->fetch() ?: null;
    }

    public function getAllForMenu(): array
    {
        return $this->db->query("SELECT id, name, slug FROM {$this->table} ORDER BY name ASC")->fetchAll();
    }

    public function getAllForAdmin(): array
    {
        return $this->db->query("
            SELECT c.*, COUNT(p.id) AS products_count
            FROM {$this->table} c
            LEFT JOIN products p ON p.category_id = c.id
            GROUP BY c.id
            ORDER BY c.name ASC
        ")->fetchAll();
    }

    public function slugExists(string $slug, int $excludeId = 0): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} WHERE slug = ? AND id != ?");
        $stmt->execute([$slug, $excludeId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function countProducts(int $categoryId): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
        $stmt->execute([$categoryId]);
        return (int)$stmt->fetchColumn();
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (name, slug) VALUES (?, ?)");
        return $stmt->execute([$data['name'], $data['slug']]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET name = ?, slug = ? WHERE id = ?");
        return $stmt->execute([$data['name'], $data['slug'], $id]);
    }
}