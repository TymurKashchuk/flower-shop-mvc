<?php
/** @var array $user */
/** @var array $orders */
/** @var array $itemsByOrder */
/** @var array $errors */
/** @var array $old */
$orders = $orders ?? [];
$itemsByOrder = $itemsByOrder ?? [];

$statusLabels = [
    'new' => ['label' => 'Нове', 'class' => 'order-status--new'],
    'processing' => ['label' => 'В обробці', 'class' => 'order-status--processing'],
    'done' => ['label' => 'Виконано', 'class' => 'order-status--done'],
    'cancelled' => ['label' => 'Скасовано', 'class' => 'order-status--cancelled'],
];
?>
<div class="profile-page">
    <h1 class="page-title profile-page__title">Мій профіль</h1>

    <div class="profile-layout">
        <!-- Особисті дані -->
        <section class="profile-card auth-card" aria-labelledby="profile-settings-title">
            <div class="profile-card__head">
                <div class="profile-avatar">
                    <?= mb_strtoupper(mb_substr($user['name'], 0, 1)) ?>
                </div>
                <div>
                    <h2 id="profile-settings-title" class="profile-card__title">Особисті дані</h2>
                    <p class="profile-card__sub"><?= htmlspecialchars($user['email']) ?></p>
                </div>
            </div>

            <form action="<?= BASE_URL ?>/profile/update" method="POST" novalidate class="profile-form">
                <?= \core\Middleware::csrfField() ?>

                <div class="form-group">
                    <label class="form-label" for="name">Ім'я</label>
                    <input type="text" id="name" name="name" class="form-input"
                           value="<?= htmlspecialchars($old['name'] ?? $user['name']) ?>" required>
                    <?php if (!empty($errors['name'])): ?>
                        <span class="form-error"><?= htmlspecialchars($errors['name']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-input"
                           value="<?= htmlspecialchars($old['email'] ?? $user['email']) ?>" required>
                    <?php if (!empty($errors['email'])): ?>
                        <span class="form-error"><?= htmlspecialchars($errors['email']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">
                        Новий пароль
                        <span class="profile-form__hint">(залиш порожнім, щоб не змінювати)</span>
                    </label>
                    <input type="password" id="password" name="password" class="form-input"
                           autocomplete="new-password" placeholder="Мінімум 6 символів">
                    <?php if (!empty($errors['password'])): ?>
                        <span class="form-error"><?= htmlspecialchars($errors['password']) ?></span>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary profile-form__submit">
                    Зберегти зміни
                </button>
            </form>
        </section>

        <!-- Історія замовлень -->
        <section class="profile-orders" id="orders" aria-labelledby="profile-orders-title">
            <div class="profile-orders__head">
                <h2 id="profile-orders-title" class="profile-orders__title">Мої замовлення</h2>
                <span class="profile-orders__count"><?= count($orders) ?></span>
            </div>

            <?php if (empty($orders)): ?>
                <div class="profile-orders__empty">
                    <p>У вас поки немає замовлень.</p>
                    <a href="<?= BASE_URL ?>/catalog" class="btn btn-primary">Перейти до каталогу</a>
                </div>
            <?php else: ?>
                <div class="profile-orders__list">
                    <?php foreach ($orders as $order): ?>
                        <?php
                        $orderId = (int)$order['id'];
                        $items = $itemsByOrder[$orderId] ?? [];
                        $statusMeta = $statusLabels[$order['status']] ?? ['label' => $order['status'], 'class' => ''];
                        $deliveryLabel = ($order['delivery_type'] ?? 'courier') === 'pickup' ? 'Самовивіз' : "Кур'єр";
                        ?>
                        <article class="order-history-card">
                            <header class="order-history-card__header">
                                <div>
                                    <strong class="order-history-card__number">Замовлення #<?= $orderId ?></strong>
                                    <time class="order-history-card__date">
                                        <?= !empty($order['created_at']) ? date('d.m.Y H:i', strtotime($order['created_at'])) : '' ?>
                                    </time>
                                </div>
                                <span class="order-status <?= htmlspecialchars($statusMeta['class']) ?>">
                                    <?= htmlspecialchars($statusMeta['label']) ?>
                                </span>
                            </header>

                            <div class="order-history-card__meta">
                                <span><?= htmlspecialchars($deliveryLabel) ?></span>
                                <?php if (!empty($order['address']) && ($order['delivery_type'] ?? '') !== 'pickup'): ?>
                                    <span>• <?= htmlspecialchars($order['address']) ?></span>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($items)): ?>
                                <ul class="order-history-card__items">
                                    <?php foreach ($items as $item): ?>
                                        <li class="order-history-card__item">
                                            <span class="order-history-card__item-name">
                                                <?php if (!empty($item['product_slug'])): ?>
                                                    <a href="<?= BASE_URL ?>/catalog/<?= htmlspecialchars($item['product_slug']) ?>">
                                                        <?= htmlspecialchars($item['product_name'] ?? 'Товар #' . (int)$item['product_id']) ?>
                                                    </a>
                                                <?php else: ?>
                                                    <?= htmlspecialchars($item['product_name'] ?? 'Товар #' . (int)$item['product_id']) ?>
                                                <?php endif; ?>
                                                <span class="order-history-card__item-qty">&times; <?= (int)$item['qty'] ?></span>
                                            </span>
                                            <span class="order-history-card__item-price">
                                                <?= number_format((float)$item['price'] * (int)$item['qty'], 2, '.', ' ') ?> грн
                                            </span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>

                            <footer class="order-history-card__footer">
                                <div class="order-history-card__total">
                                    <span>Разом:</span>
                                    <strong><?= number_format((float)$order['total'], 2, '.', ' ') ?> грн</strong>
                                </div>

                                <?php if ($order['status'] === 'new'): ?>
                                    <form method="POST"
                                          action="<?= BASE_URL ?>/profile/orders/<?= $orderId ?>/cancel"
                                          onsubmit="return confirm('Скасувати замовлення #<?= $orderId ?>?')">
                                        <?= \core\Middleware::csrfField() ?>
                                        <button type="submit" class="btn btn-ghost btn-sm order-history-card__cancel">
                                            Скасувати замовлення
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </footer>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</div>
