<?php

/** @var \core\Router $router */

use app\Controllers\AdminController;
use app\Controllers\AuthController;
use app\Controllers\CartController;
use app\Controllers\HomeController;
use app\Controllers\CatalogController;
use app\Controllers\CategoryController;
use app\Controllers\NewsController;
use app\Controllers\ReviewController;
use app\Controllers\UserController;
use app\Controllers\ProductController;
use app\Controllers\CheckoutController;

$router->get('/', [HomeController::class, 'index']);

$router->get('/about', [HomeController::class, 'about']);

$router->get('/catalog', [CatalogController::class, 'index']);
$router->get('/catalog/search', [CatalogController::class, 'search']);
$router->get('/catalog/{slug}', [CatalogController::class, 'show']);

// Кошик
$router->get('/cart', [CartController::class, 'index']);
$router->post('/cart/add', [CartController::class, 'add'], ['csrf']);
$router->post('/cart/update', [CartController::class, 'update'], ['csrf']);
$router->post('/cart/remove', [CartController::class, 'remove'], ['csrf']);
$router->post('/cart/clear', [CartController::class, 'clear'], ['csrf']);
$router->get('/cart/count', [\app\Controllers\CartController::class, 'count']);

//login,register
$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login'], ['csrf']);
$router->get('/register', [AuthController::class, 'registerForm']);
$router->post('/register', [AuthController::class, 'register'], ['csrf']);
$router->post('/logout', [AuthController::class, 'logout'], ['csrf']);

$router->get('/profile', [\app\Controllers\ProfileController::class, 'index'], ['auth']);
$router->post('/profile/update', [\app\Controllers\ProfileController::class, 'update'], ['auth', 'csrf']);
$router->post('/profile/orders/{id}/cancel', [\app\Controllers\ProfileController::class, 'cancelOrder'], ['auth', 'csrf']);

//Публічні
$router->get('/news', [NewsController::class, 'index']);
$router->get('/news/{slug}', [NewsController::class, 'show']);

//Адмін - новини
$router->get('/admin/news', [NewsController::class, 'adminIndex'], ['admin']);
$router->get('/admin/news/create', [NewsController::class, 'create'], ['admin']);
$router->post('/admin/news/store', [NewsController::class, 'store'], ['admin', 'csrf']);
$router->get('/admin/news/{id}/edit', [NewsController::class, 'edit'], ['admin']);
$router->post('/admin/news/{id}/update', [NewsController::class, 'update'], ['admin', 'csrf']);
$router->post('/admin/news/{id}/delete', [NewsController::class, 'delete'], ['admin', 'csrf']);

// Відгуки
$router->post('/catalog/{slug}/reviews', [ReviewController::class, 'store'], ['auth', 'csrf']);
$router->get('/admin/reviews', [ReviewController::class, 'adminIndex'], ['admin']);
$router->post('/admin/reviews/{id}/approve', [ReviewController::class, 'approve'], ['admin', 'csrf']);
$router->post('/admin/reviews/{id}/delete', [ReviewController::class, 'delete'], ['admin', 'csrf']);
$router->post('/admin/reviews/{id}/reply', [ReviewController::class, 'reply'], ['admin', 'csrf']);

$router->get('/admin', [AdminController::class, 'dashboard'], ['admin']);

$router->get('/admin/users', [UserController::class, 'adminIndex'], ['admin']);
$router->post('/admin/users/{id}/ban', [UserController::class, 'ban'], ['admin', 'csrf']);
$router->post('/admin/users/{id}/unban', [UserController::class, 'unban'], ['admin', 'csrf']);
$router->post('/admin/users/{id}/delete', [UserController::class, 'delete'], ['admin', 'csrf']);

$router->get('/admin/products', [ProductController::class, 'index'], ['admin']);
$router->get('/admin/products/create', [ProductController::class, 'create'], ['admin']);
$router->post('/admin/products/store', [ProductController::class, 'store'], ['admin', 'csrf']);
$router->get('/admin/products/{id}/edit', [ProductController::class, 'edit'], ['admin']);
$router->post('/admin/products/{id}/update', [ProductController::class, 'update'], ['admin', 'csrf']);
$router->post('/admin/products/{id}/delete', [ProductController::class, 'delete'], ['admin', 'csrf']);

$router->get('/admin/categories', [CategoryController::class, 'index'], ['admin']);
$router->get('/admin/categories/create', [CategoryController::class, 'create'], ['admin']);
$router->post('/admin/categories/store', [CategoryController::class, 'store'], ['admin', 'csrf']);
$router->get('/admin/categories/{id}/edit', [CategoryController::class, 'edit'], ['admin']);
$router->post('/admin/categories/{id}/update', [CategoryController::class, 'update'], ['admin', 'csrf']);
$router->post('/admin/categories/{id}/delete', [CategoryController::class, 'delete'], ['admin', 'csrf']);

$router->get('/checkout', [CheckoutController::class, 'index'], ['auth']);
$router->post('/checkout/store', [CheckoutController::class, 'store'], ['auth', 'csrf']);
$router->get('/checkout/success', [CheckoutController::class, 'success'], ['auth']);

$router->get('/admin/orders', [\app\Controllers\OrderController::class, 'adminIndex'], ['admin']);
$router->get('/admin/orders/{id}', [\app\Controllers\OrderController::class, 'adminShow'], ['admin']);
$router->post('/admin/orders/{id}/status', [\app\Controllers\OrderController::class, 'updateStatus'], ['admin', 'csrf']);
$router->post('/admin/orders/{id}/delete', [\app\Controllers\OrderController::class, 'delete'], ['admin', 'csrf']);
