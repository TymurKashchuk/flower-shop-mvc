<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="base-url" content="<?= BASE_URL ?>">
    <meta name="csrf-token" content="<?= htmlspecialchars(\core\Middleware::generateCsrf(), ENT_QUOTES, 'UTF-8') ?>">
    <title><?= htmlspecialchars($title ?? 'Квітковий салон') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Inter:wght@400;500&display=swap"
          rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=<?= filemtime(ROOT_PATH . '/public/assets/css/style.css') ?>">
</head>
<body>
<header class="header">
    <div class="container header__inner">

        <!-- Логотип -->
        <a href="<?= BASE_URL ?>" class="logo" aria-label="Квітковий салон — на головну">
            <svg class="logo__icon" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                <circle cx="16" cy="16" r="4" fill="currentColor"/>
                <ellipse cx="16" cy="8" rx="3" ry="5" fill="currentColor" opacity=".7"/>
                <ellipse cx="16" cy="24" rx="3" ry="5" fill="currentColor" opacity=".7"/>
                <ellipse cx="8" cy="16" rx="5" ry="3" fill="currentColor" opacity=".7"/>
                <ellipse cx="24" cy="16" rx="5" ry="3" fill="currentColor" opacity=".7"/>
                <ellipse cx="10" cy="10" rx="3" ry="5" fill="currentColor" opacity=".5" transform="rotate(-45 10 10)"/>
                <ellipse cx="22" cy="10" rx="3" ry="5" fill="currentColor" opacity=".5" transform="rotate(45 22 10)"/>
                <ellipse cx="10" cy="22" rx="3" ry="5" fill="currentColor" opacity=".5" transform="rotate(45 10 22)"/>
                <ellipse cx="22" cy="22" rx="3" ry="5" fill="currentColor" opacity=".5" transform="rotate(-45 22 22)"/>
            </svg>
            <span class="logo__text">Квітковий салон</span>
        </a>

        <nav class="nav" aria-label="Основна навігація">
            <a href="<?= BASE_URL ?>/catalog">Каталог</a>
            <a href="<?= BASE_URL ?>/news">Новини</a>
        </nav>

        <div class="header-actions">

            <!-- Пошук -->
            <div class="search-wrap" role="search">
                <label for="search-input" class="sr-only">Пошук квітів</label>
                <svg class="search-wrap__icon" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <circle cx="8.5" cy="8.5" r="5.5" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M13 13l3.5 3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
                <input
                        type="search"
                        id="search-input"
                        placeholder="Пошук квітів..."
                        autocomplete="off"
                />
                <div id="search-results" class="search-dropdown" role="listbox" aria-label="Результати пошуку"></div>
            </div>

            <!-- Кошик -->
            <a href="<?= BASE_URL ?>/cart" class="cart-btn" aria-label="Кошик">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z" stroke="currentColor" stroke-width="1.5"
                          stroke-linejoin="round"/>
                    <path d="M3 6h18M16 10a4 4 0 01-8 0" stroke="currentColor" stroke-width="1.5"
                          stroke-linecap="round"/>
                </svg>
                <?php
                if (\core\Buffer::isActive()) {
                    $cartCount = 0;
                } else {
                    $cart = new \app\Models\Cart();
                    $userId = $_SESSION['user']['id'] ?? null;
                    $cartCount = $cart->countItems(session_id(), $userId);
                }
                ?>
                <span class="cart-count" aria-live="polite"><?= $cartCount ?></span>
            </a>

            <!-- Авторизація -->
            <?php if (!empty($_SESSION['user'])): ?>
                <div class="user-menu">
                    <button class="user-menu__trigger" type="button" aria-expanded="false" aria-haspopup="true"
                            aria-label="Меню профілю">
                        <div class="user-menu__avatar">
                            <?= mb_strtoupper(mb_substr($_SESSION['user']['name'], 0, 1)) ?>
                        </div>
                        <span class="user-menu__name"><?= htmlspecialchars($_SESSION['user']['name']) ?></span>
                        <svg class="user-menu__chevron" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M4 6l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                  stroke-linejoin="round"/>
                        </svg>
                    </button>

                    <div class="user-menu__dropdown">
                        <div class="user-menu__info">
                            <span class="user-menu__info-name"><?= htmlspecialchars($_SESSION['user']['name']) ?></span>
                            <span class="user-menu__info-role">
                    <?= $_SESSION['user']['role'] === 'admin' ? 'Адміністратор' : 'Користувач' ?>
                </span>
                        </div>

                        <div class="user-menu__divider"></div>

                        <a href="<?= BASE_URL ?>/profile" class="user-menu__item">
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M10 10a3 3 0 100-6 3 3 0 000 6zM4 17a6 6 0 1112 0" stroke="currentColor"
                                      stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                            Профіль
                        </a>

                        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                            <a href="<?= BASE_URL ?>/admin" class="user-menu__item">
                                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                    <rect x="3" y="3" width="6" height="6" rx="1" stroke="currentColor"
                                          stroke-width="1.5"/>
                                    <rect x="11" y="3" width="6" height="6" rx="1" stroke="currentColor"
                                          stroke-width="1.5"/>
                                    <rect x="3" y="11" width="6" height="6" rx="1" stroke="currentColor"
                                          stroke-width="1.5"/>
                                    <rect x="11" y="11" width="6" height="6" rx="1" stroke="currentColor"
                                          stroke-width="1.5"/>
                                </svg>
                                Адмін-панель
                            </a>
                        <?php endif; ?>

                        <form action="<?= BASE_URL ?>/logout" method="POST" style="margin:0">
                            <?= \core\Middleware::csrfField() ?>
                            <button type="submit" class="user-menu__item user-menu__item--danger"
                                    style="width:100%;border:none;background:none;text-align:left;cursor:pointer;font:inherit">
                                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                    <path d="M7 3H4a1 1 0 00-1 1v12a1 1 0 001 1h3M13 14l3-4-3-4M16 10H7"
                                          stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                </svg>
                                Вийти
                            </button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/login" class="btn btn-ghost">Увійти</a>
                <a href="<?= BASE_URL ?>/register" class="btn btn-primary">Реєстрація</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="main" id="main-content">
    <div class="container">

        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($_SESSION['success']) ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-error" role="alert">
                <?= htmlspecialchars($_SESSION['error']) ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?= $content ?? '' ?>
    </div>
</main>

<footer class="footer">
    <div class="container footer__inner">
        <p class="footer__copy">&copy; <?= date('Y') ?> Квітковий салон. Всі права захищені.</p>
        <address class="footer__address">
            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M10 2a6 6 0 016 6c0 4-6 10-6 10S4 12 4 8a6 6 0 016-6z" stroke="currentColor"
                      stroke-width="1.5"/>
                <circle cx="10" cy="8" r="2" stroke="currentColor" stroke-width="1.5"/>
            </svg>
            м. Житомир &nbsp;|&nbsp;
            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M3 3h4l2 4-2 2a12 12 0 005 5l2-2 4 2v4a2 2 0 01-2 2C7 19 1 13 1 5a2 2 0 012-2z"
                      stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
            </svg>
            <a href="tel:+380670000000">+38 (067) 000-00-00</a>
        </address>
    </div>
</footer>

<button id="back-to-top" class="back-to-top" type="button" aria-label="Вгору">
    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true" width="16" height="16">
        <path d="M10 15V5M5 10l5-5 5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <span>Нагору</span>
</button>

<script src="<?= BASE_URL ?>/assets/js/app.js?v=<?= filemtime(ROOT_PATH . '/public/assets/js/app.js') ?>"></script>
</body>
</html>