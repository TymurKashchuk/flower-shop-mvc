<?php

namespace app\Models;

use core\Model;

class Order extends Model
{
    protected string $table = 'orders';

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
        INSERT INTO orders (user_id, name, phone, address, delivery_type, total, status)
        VALUES (:user_id, :name, :phone, :address, :delivery_type, :total, 'new')
            ");
        $stmt->execute($data);
        return (int)$this->db->lastInsertId();
    }

    public function allForAdmin(): array
    {
        $stmt = $this->db->query("
            SELECT o.*, u.email 
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.id
            ORDER BY o.created_at DESC
        ");
        return $stmt->fetchAll();
    }

    public function findForAdmin(int $id): ?array
    {
        $stmt = $this->db->prepare("
        SELECT o.*, u.email
        FROM orders o
        LEFT JOIN users u ON o.user_id = u.id
        WHERE o.id = ?
        LIMIT 1
    ");
        $stmt->execute([$id]);

        $order = $stmt->fetch();

        return $order ?: null;
    }

    public function getByUser(int $userId): array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM orders
            WHERE user_id = ?
            ORDER BY created_at DESC, id DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function findByUser(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM orders
            WHERE id = ? AND user_id = ?
            LIMIT 1
        ");
        $stmt->execute([$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    public function deleteWithItems(int $id): bool
    {
        $this->db->beginTransaction();

        try {
            $lockStmt = $this->db->prepare("SELECT id, status FROM orders WHERE id = ? FOR UPDATE");
            $lockStmt->execute([$id]);
            $order = $lockStmt->fetch();

            if (!$order) {
                $this->db->rollBack();
                return false;
            }

            if (in_array($order['status'], ['new', 'processing'], true)) {
                $itemsStmt = $this->db->prepare("SELECT product_id, qty FROM order_items WHERE order_id = ?");
                $itemsStmt->execute([$id]);
                $productModel = new Product();
                foreach ($itemsStmt->fetchAll() as $item) {
                    $productModel->incrementStock((int)$item['product_id'], (int)$item['qty']);
                }
            }

            $stmt = $this->db->prepare("DELETE FROM order_items WHERE order_id = ?");
            $stmt->execute([$id]);

            $stmt = $this->db->prepare("DELETE FROM orders WHERE id = ?");
            $stmt->execute([$id]);

            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare("UPDATE orders SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function updateStatusWithStockSync(int $id, string $newStatus): array
    {
        $this->db->beginTransaction();

        try {
            $lockStmt = $this->db->prepare("SELECT id, status FROM orders WHERE id = ? FOR UPDATE");
            $lockStmt->execute([$id]);
            $order = $lockStmt->fetch();

            if (!$order) {
                $this->db->rollBack();
                return ['ok' => false, 'error' => 'Замовлення не знайдено.'];
            }

            $oldStatus = (string)$order['status'];
            if ($oldStatus === $newStatus) {
                $this->db->commit();
                return ['ok' => true, 'stock_changed' => false];
            }

            $itemsStmt = $this->db->prepare("SELECT product_id, qty FROM order_items WHERE order_id = ?");
            $itemsStmt->execute([$id]);
            $items = $itemsStmt->fetchAll();

            $productModel = new Product();
            $stockChanged = false;

            if ($oldStatus !== 'cancelled' && $newStatus === 'cancelled') {
                foreach ($items as $item) {
                    $productModel->incrementStock((int)$item['product_id'], (int)$item['qty']);
                }
                $stockChanged = !empty($items);
            } elseif ($oldStatus === 'cancelled' && $newStatus !== 'cancelled') {
                foreach ($items as $item) {
                    $ok = $productModel->decrementStock((int)$item['product_id'], (int)$item['qty']);
                    if (!$ok) {
                        $this->db->rollBack();
                        return [
                            'ok' => false,
                            'error' => 'Недостатньо товарів на складі для відновлення скасованого замовлення.',
                        ];
                    }
                }
                $stockChanged = !empty($items);
            }

            $upd = $this->db->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $upd->execute([$newStatus, $id]);

            $this->db->commit();
            return ['ok' => true, 'stock_changed' => $stockChanged];
        } catch (\Throwable $e) {
            $this->db->rollBack();
            return ['ok' => false, 'error' => 'Не вдалося оновити статус замовлення.'];
        }
    }

}