<?php

namespace app\Controllers;

use core\Controller;
use core\Request;
use app\Models\Order;
use app\Models\OrderItem;
use app\Models\User;

class ProfileController extends Controller
{
    private User $user;
    private Order $order;
    private OrderItem $orderItem;

    public function __construct(Request $request)
    {
        parent::__construct($request);
        $this->user = new User();
        $this->order = new Order();
        $this->orderItem = new OrderItem();
    }

    public function index(): void
    {
        $userId = (int)$_SESSION['user']['id'];
        $user = $this->user->find($userId);
        $orders = $this->order->getByUser($userId);
        $orderIds = array_column($orders, 'id');
        $itemsByOrder = $this->orderItem->getByOrderIds($orderIds);

        $this->view('profile.index', [
            'title' => 'Мій профіль',
            'user' => $user,
            'orders' => $orders,
            'itemsByOrder' => $itemsByOrder,
            'errors' => $this->getErrors(),
            'old' => $this->getOld(),
        ]);
    }

    public function update(): void
    {
        $name = trim($this->request->post('name', ''));
        $email = trim($this->request->post('email', ''));
        $password = $this->request->post('password', '');
        $errors = [];

        if (mb_strlen($name) < 2) {
            $errors['name'] = "Ім'я занадто коротке";
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Невірний формат email';
        }

        $userId = $_SESSION['user']['id'];

        if (!empty($email) && $email !== ($_SESSION['user']['email'] ?? '')
            && $this->user->emailExists($email, $userId)) {
            $errors['email'] = 'Цей email вже використовується';
        }

        if (!empty($password) && mb_strlen($password) < 6) {
            $errors['password'] = 'Мінімум 6 символів';
        }

        if (!empty($errors)) {
            $this->back($errors, ['name' => $name, 'email' => $email]);
            return;
        }

        $data = ['name' => $name, 'email' => $email];

        if (!empty($password)) {
            $data['password_hash'] = password_hash($password, PASSWORD_BCRYPT);
        }

        $this->user->updateProfile($userId, $data);

        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['email'] = $email;
        $_SESSION['success'] = 'Профіль оновлено!';
        $this->redirect(BASE_URL . '/profile');
    }

    public function cancelOrder(string $id): void
    {
        $orderId = (int)$id;
        $userId = (int)$_SESSION['user']['id'];
        $order = $this->order->findByUser($orderId, $userId);

        if (!$order) {
            $_SESSION['error'] = 'Замовлення не знайдено.';
            $this->redirect(BASE_URL . '/profile#orders');
            return;
        }

        if ($order['status'] !== 'new') {
            $_SESSION['error'] = 'Скасувати можна лише нове замовлення до початку обробки.';
            $this->redirect(BASE_URL . '/profile#orders');
            return;
        }

        $result = $this->order->updateStatusWithStockSync($orderId, 'cancelled');

        if (!$result['ok']) {
            $_SESSION['error'] = $result['error'] ?? 'Не вдалося скасувати замовлення.';
        } else {
            if (!empty($result['stock_changed'])) {
                \core\Buffer::clearCache();
            }
            $_SESSION['success'] = 'Замовлення #' . $orderId . ' скасовано.';
        }

        $this->redirect(BASE_URL . '/profile#orders');
    }
}