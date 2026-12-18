<?php

namespace app\Controllers;

use app\Models\Order;
use app\Models\OrderItem;
use core\Controller;
use core\Request;

class OrderController extends Controller
{
    private Order $order;
    private OrderItem $orderItem;

    public function __construct(Request $request)
    {
        parent::__construct($request);
        $this->order = new Order();
        $this->orderItem = new OrderItem();
    }

    public function adminIndex(): void
    {
        $this->view('orders.admin_index', [
            'title' => 'Замовлення',
            'items' => $this->order->allForAdmin(),
        ], 'admin');
    }

    public function adminShow(string $id): void
    {
        $orderId = (int)$id;

        $order = $this->order->findForAdmin($orderId);

        if (!$order) {
            $this->redirect(BASE_URL . '/admin/orders');
            return;
        }

        $this->view('orders.admin_show', [
            'title' => 'Замовлення #' . $orderId,
            'order' => $order,
            'items' => $this->orderItem->getByOrder($orderId),
        ], 'admin');
    }

    public function updateStatus(string $id): void
    {
        $orderId = (int)$id;

        $status = (string)$this->request->post('status', '');
        $allowed = ['new', 'processing', 'done', 'cancelled'];

        if (!in_array($status, $allowed, true)) {
            $_SESSION['error'] = 'Некоректний статус замовлення.';
            $this->redirect(BASE_URL . '/admin/orders/' . $orderId);
            return;
        }

        $result = $this->order->updateStatusWithStockSync($orderId, $status);

        if (!$result['ok']) {
            $_SESSION['error'] = $result['error'] ?? 'Не вдалося оновити статус замовлення.';
        } else {
            if (!empty($result['stock_changed'])) {
                \core\Buffer::clearCache();
            }
            $_SESSION['success'] = $status === 'cancelled' && !empty($result['stock_changed'])
                ? 'Замовлення скасовано, залишки товарів повернуто на склад.'
                : 'Статус замовлення оновлено.';
        }

        $this->redirect(BASE_URL . '/admin/orders/' . $orderId);
    }

    public function delete(string $id): void
    {
        $orderId = (int)$id;

        $order = $this->order->findForAdmin($orderId);

        if (!$order) {
            $_SESSION['error'] = 'Замовлення не знайдено.';
            $this->redirect(BASE_URL . '/admin/orders');
            return;
        }

        $this->order->deleteWithItems($orderId);
        \core\Buffer::clearCache();

        $_SESSION['success'] = 'Замовлення видалено!';
        $this->redirect(BASE_URL . '/admin/orders');
    }
}