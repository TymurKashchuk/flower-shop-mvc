<?php /** @var array $items */ ?>

<div class="admin-toolbar">
    <div class="admin-search-box">
        <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75">
            <circle cx="9" cy="9" r="6"/>
            <path d="M13.5 13.5L17 17" stroke-linecap="round"/>
        </svg>
        <input type="search"
               class="admin-input"
               placeholder="Пошук категорій..."
               data-admin-search="#categoriesTable">
    </div>

    <a href="<?= BASE_URL ?>/admin/categories/create" class="admin-btn admin-btn--primary">
        <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M10 4v12M4 10h12" stroke-linecap="round"/>
        </svg>
        Додати категорію
    </a>
</div>

<div class="admin-table-wrap">
    <table class="admin-table" id="categoriesTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Назва</th>
                <th>Slug</th>
                <th>Товарів</th>
                <th style="text-align:right">Дії</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($items)): ?>
                <tr>
                    <td colspan="5" style="text-align:center;padding:32px;color:var(--admin-text-muted)">
                        Категорій поки немає.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($items as $cat): ?>
                    <?php $productsCount = (int)($cat['products_count'] ?? 0); ?>
                    <tr>
                        <td style="color:var(--admin-text-muted)">#<?= (int)$cat['id'] ?></td>
                        <td style="font-weight:600"><?= htmlspecialchars($cat['name']) ?></td>
                        <td>
                            <code style="font-size:0.8rem;color:var(--admin-text-muted)">
                                <?= htmlspecialchars($cat['slug']) ?>
                            </code>
                        </td>
                        <td>
                            <span class="admin-badge <?= $productsCount > 0 ? 'admin-badge--info' : 'admin-badge--muted' ?>">
                                <?= $productsCount ?> шт.
                            </span>
                        </td>
                        <td>
                            <div class="admin-actions-cell">
                                <a href="<?= BASE_URL ?>/admin/categories/<?= (int)$cat['id'] ?>/edit"
                                   class="admin-btn admin-btn--sm admin-btn--secondary"
                                   title="Редагувати категорію">
                                    Редагувати
                                </a>

                                <?php if ($productsCount === 0): ?>
                                    <form method="POST"
                                          action="<?= BASE_URL ?>/admin/categories/<?= (int)$cat['id'] ?>/delete"
                                          onsubmit="return confirm('Видалити категорію &quot;<?= htmlspecialchars($cat['name'], ENT_QUOTES) ?>&quot;?')">
                                        <?= \core\Middleware::csrfField() ?>
                                        <button type="submit"
                                                class="admin-btn admin-btn--sm admin-btn--danger"
                                                title="Видалити категорію">
                                            Видалити
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <button type="button"
                                            class="admin-btn admin-btn--sm admin-btn--secondary"
                                            disabled
                                            title="Спочатку перемістіть або видаліть товари з цієї категорії"
                                            style="opacity:0.5;cursor:not-allowed">
                                        Видалити
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
