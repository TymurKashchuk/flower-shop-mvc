<?php

namespace app\Controllers;

use app\Models\Category;
use core\Buffer;
use core\Controller;
use core\Request;
use core\Slug;

class CategoryController extends Controller
{
    private Category $category;

    public function __construct(Request $request)
    {
        parent::__construct($request);
        $this->category = new Category();
    }

    public function index(): void
    {
        $this->view('admin.categories.index', [
            'title' => 'Категорії',
            'items' => $this->category->getAllForAdmin(),
        ], 'admin');
    }

    public function create(): void
    {
        $this->view('admin.categories.form', [
            'title' => 'Додати категорію',
            'item' => null,
            'errors' => $this->getErrors(),
            'old' => $this->getOld(),
        ], 'admin');
    }

    public function store(): void
    {
        $name = trim((string)$this->request->post('name', ''));
        $errors = $this->validate($name);

        if ($errors) {
            $this->back($errors, ['name' => $name]);
            return;
        }

        $slug = Slug::unique(
            $name,
            fn(string $candidate): bool => $this->category->slugExists($candidate),
            'category'
        );

        $this->category->create(['name' => $name, 'slug' => $slug]);
        Buffer::clearCache();
        $_SESSION['success'] = 'Категорію створено.';
        $this->redirect(BASE_URL . '/admin/categories');
    }

    public function edit(string $id): void
    {
        $item = $this->category->find((int)$id);
        if (!$item) {
            $_SESSION['error'] = 'Категорію не знайдено.';
            $this->redirect(BASE_URL . '/admin/categories');
            return;
        }

        $this->view('admin.categories.form', [
            'title' => 'Редагувати категорію',
            'item' => $item,
            'errors' => $this->getErrors(),
            'old' => $this->getOld(),
        ], 'admin');
    }

    public function update(string $id): void
    {
        $categoryId = (int)$id;
        $existing = $this->category->find($categoryId);
        if (!$existing) {
            $_SESSION['error'] = 'Категорію не знайдено.';
            $this->redirect(BASE_URL . '/admin/categories');
            return;
        }

        $name = trim((string)$this->request->post('name', ''));
        $errors = $this->validate($name);

        if ($errors) {
            $this->back($errors, ['name' => $name]);
            return;
        }

        $slug = !empty($existing['slug'])
            ? $existing['slug']
            : Slug::unique(
                $name,
                fn(string $candidate): bool => $this->category->slugExists($candidate, $categoryId),
                'category'
            );

        $this->category->update($categoryId, ['name' => $name, 'slug' => $slug]);
        Buffer::clearCache();
        $_SESSION['success'] = 'Категорію оновлено.';
        $this->redirect(BASE_URL . '/admin/categories');
    }

    public function delete(string $id): void
    {
        $categoryId = (int)$id;
        if ($this->category->countProducts($categoryId) > 0) {
            $_SESSION['error'] = 'Неможливо видалити категорію, поки до неї привʼязані товари.';
            $this->redirect(BASE_URL . '/admin/categories');
            return;
        }

        $this->category->delete($categoryId);
        Buffer::clearCache();
        $_SESSION['success'] = 'Категорію видалено.';
        $this->redirect(BASE_URL . '/admin/categories');
    }

    private function validate(string $name): array
    {
        $errors = [];
        if (mb_strlen($name) < 2) {
            $errors['name'] = 'Назва категорії має містити мінімум 2 символи';
        }
        return $errors;
    }
}
