<?php
/** @var array $categories */
/** @var array $errors */
/** @var array $old */
$errors ??= [];
$old ??= [];
?>

<div class="admin-page-header">
    <div class="admin-page-header__left">
        <h2 class="admin-page-title">Новий товар</h2>
        <p class="admin-page-sub">Додавання букета, композиції чи подарунка в каталог салону</p>
    </div>
    <a href="<?= BASE_URL ?>/admin/products" class="admin-btn admin-btn--secondary">
        <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" width="16" height="16">
            <path d="M16 10H4m0 0l4-4m-4 4l4 4" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        Назад до списку
    </a>
</div>

<form method="POST" action="<?= BASE_URL ?>/admin/products/store" enctype="multipart/form-data" class="admin-form-grid">
    <?= \core\Middleware::csrfField() ?>
    
    <!-- Left Column: Primary info -->
    <div class="admin-card">
        <div class="admin-card__header">
            <h3 class="admin-card__title">Основна інформація</h3>
        </div>
        <div class="admin-card__body">
            <div class="admin-form-group">
                <label class="admin-form-label" for="productName">Назва товару *</label>
                <input type="text"
                       id="productName"
                       name="name"
                       class="admin-input <?= !empty($errors['name']) ? 'admin-input--error' : '' ?>"
                       value="<?= htmlspecialchars($old['name'] ?? '') ?>"
                       placeholder="Наприклад: Букет 'Ніжність півоній'"
                       required>
                <?php if (!empty($errors['name'])): ?>
                    <span style="color:var(--admin-danger);font-size:0.75rem"><?= htmlspecialchars($errors['name']) ?></span>
                <?php endif; ?>
            </div>

            <div class="admin-form-group">
                <label class="admin-form-label" for="productCategory">Категорія</label>
                <select name="category_id" id="productCategory" class="admin-select">
                    <option value="">— Оберіть категорію —</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= ($old['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (!empty($errors['category_id'])): ?>
                    <span style="color:var(--admin-danger);font-size:0.75rem"><?= htmlspecialchars($errors['category_id']) ?></span>
                <?php endif; ?>
            </div>

            <div class="admin-form-group">
                <label class="admin-form-label" for="productDescription">Опис товару</label>
                <textarea id="productDescription"
                          name="description"
                          class="admin-textarea"
                          rows="6"
                          placeholder="Склад букета, особливості догляду, висота та пакування..."><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
                <span class="admin-form-hint">Детальний опис допоможе клієнтам зробити вибір</span>
            </div>
        </div>
    </div>

    <!-- Right Column: Pricing, Inventory, Media & Status -->
    <div style="display:flex;flex-direction:column;gap:20px">
        <div class="admin-card">
            <div class="admin-card__header">
                <h3 class="admin-card__title">Ціна та наявність</h3>
            </div>
            <div class="admin-card__body">
                <div class="admin-form-group">
                    <label class="admin-form-label" for="productPrice">Ціна *</label>
                    <div class="admin-input-affix">
                        <input type="number"
                               id="productPrice"
                               name="price"
                               class="admin-input"
                               step="0.01"
                               min="0"
                               value="<?= htmlspecialchars($old['price'] ?? '') ?>"
                               placeholder="0.00"
                               required>
                        <span class="admin-input-affix__text">грн</span>
                    </div>
                    <?php if (!empty($errors['price'])): ?>
                        <span style="color:var(--admin-danger);font-size:0.75rem"><?= htmlspecialchars($errors['price']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="admin-form-group">
                    <label class="admin-form-label" for="productStock">Залишок на складі</label>
                    <div class="admin-input-affix">
                        <input type="number"
                               id="productStock"
                               name="stock"
                               class="admin-input"
                               min="0"
                               value="<?= htmlspecialchars($old['stock'] ?? 0) ?>">
                        <span class="admin-input-affix__text">шт.</span>
                    </div>
                </div>

                <div class="admin-form-group">
                    <label class="admin-form-label" for="productStatus">Видимість у каталозі</label>
                    <select name="is_active" id="productStatus" class="admin-select">
                        <option value="1" <?= ($old['is_active'] ?? 1) == 1 ? 'selected' : '' ?>>Активний (видно всім)</option>
                        <option value="0" <?= ($old['is_active'] ?? 1) == 0 ? 'selected' : '' ?>>Прихований (чернетка)</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card__header">
                <h3 class="admin-card__title">Фотографія</h3>
            </div>
            <div class="admin-card__body">
                <div class="admin-form-group">
                    <label class="admin-form-label" for="productImageFile">Завантажити файл з пристрою</label>
                    <input type="file"
                           id="productImageFile"
                           name="image_file"
                           class="admin-input"
                           accept="image/jpeg,image/png,image/webp,image/gif"
                           data-image-file-preview="productImagePreview">
                    <span class="admin-form-hint">JPG, PNG, WebP або GIF, до 5 МБ</span>
                </div>

                <div class="admin-form-group">
                    <label class="admin-form-label" for="productImage">Або посилання на зображення</label>
                    <input type="text"
                           id="productImage"
                           name="image"
                           class="admin-input <?= !empty($errors['image']) ? 'admin-input--error' : '' ?>"
                           value="<?= htmlspecialchars($old['image'] ?? '') ?>"
                           placeholder="https://..."
                           data-image-preview-input="productImagePreview">
                    <?php if (!empty($errors['image'])): ?>
                        <span style="color:var(--admin-danger);font-size:0.75rem"><?= htmlspecialchars($errors['image']) ?></span>
                    <?php else: ?>
                        <span class="admin-form-hint">Якщо завантажено файл, він матиме пріоритет над URL</span>
                    <?php endif; ?>
                </div>

                <div class="admin-image-preview-box" id="productImagePreview">
                    <?php if (!empty($old['image'])): ?>
                        <img src="<?= htmlspecialchars($old['image']) ?>" alt="Preview">
                    <?php else: ?>
                        <div class="admin-image-preview-placeholder">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <rect x="3" y="3" width="18" height="18" rx="2"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <path d="M21 15l-5-5L5 21"/>
                            </svg>
                            <span>Попередній перегляд фото</span>
                        </div>
                        <img src="" alt="Preview" style="display:none">
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div style="display:flex;gap:10px">
            <button type="submit" class="admin-btn admin-btn--primary" style="flex:1">
                Зберегти товар
            </button>
            <a href="<?= BASE_URL ?>/admin/products" class="admin-btn admin-btn--secondary">
                Скасувати
            </a>
        </div>
    </div>
</form>