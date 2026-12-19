<?php
/** @var array|null $item */
/** @var array $errors */
/** @var array $old */

$isEdit = !empty($item);
$action = $isEdit
    ? BASE_URL . '/admin/categories/' . (int)$item['id'] . '/update'
    : BASE_URL . '/admin/categories/store';
?>

<div class="admin-toolbar" style="margin-bottom:20px">
    <a href="<?= BASE_URL ?>/admin/categories" class="admin-btn admin-btn--secondary">
        <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" width="16" height="16">
            <path d="M16 10H4m0 0l4-4m-4 4l4 4" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        Назад до списку
    </a>
</div>

<form method="POST" action="<?= $action ?>" style="max-width:560px">
    <?= \core\Middleware::csrfField() ?>

    <div class="admin-card">
        <div class="admin-card__header">
            <h3 class="admin-card__title">
                <?= $isEdit ? 'Редагування категорії' : 'Нова категорія' ?>
            </h3>
        </div>
        <div class="admin-card__body">
            <div class="admin-form-group">
                <label class="admin-form-label" for="categoryName">Назва категорії *</label>
                <input type="text"
                       id="categoryName"
                       name="name"
                       class="admin-input <?= !empty($errors['name']) ? 'admin-input--error' : '' ?>"
                       value="<?= htmlspecialchars($old['name'] ?? $item['name'] ?? '') ?>"
                       placeholder="Наприклад: Троянди"
                       required>
                <?php if (!empty($errors['name'])): ?>
                    <span style="color:var(--admin-danger);font-size:0.75rem"><?= htmlspecialchars($errors['name']) ?></span>
                <?php endif; ?>
            </div>

            <?php if ($isEdit): ?>
                <div class="admin-form-group">
                    <label class="admin-form-label">URL-ідентифікатор (slug)</label>
                    <input type="text"
                           class="admin-input"
                           value="<?= htmlspecialchars($item['slug'] ?? '') ?>"
                           disabled>
                    <span class="admin-form-hint">Зберігається незмінним, щоб не ламати посилання каталогу</span>
                </div>
            <?php endif; ?>

            <div style="display:flex;gap:10px;margin-top:20px">
                <button type="submit" class="admin-btn admin-btn--primary" style="flex:1">
                    <?= $isEdit ? 'Зберегти зміни' : 'Створити категорію' ?>
                </button>
                <a href="<?= BASE_URL ?>/admin/categories" class="admin-btn admin-btn--secondary">
                    Скасувати
                </a>
            </div>
        </div>
    </div>
</form>
