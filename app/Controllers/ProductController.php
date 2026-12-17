<?php

namespace app\Controllers;

use core\Controller;
use core\Request;
use core\Slug;
use app\Models\Product;
use app\Models\Category;

class ProductController extends Controller
{
    private Product $product;
    private Category $category;

    public function __construct(Request $request)
    {
        parent::__construct($request);
        $this->product = new Product();
        $this->category = new Category();
    }

    public function index(): void
    {
        $this->view('admin.products.index', [
            'title' => 'Товари',
            'items' => $this->product->getAllForAdmin(),
            'categories' => $this->category->getAllForMenu(),
        ], 'admin');
    }

    public function create(): void
    {
        $this->view('admin.products.create', [
            'title' => 'Додати товар',
            'categories' => $this->category->getAllForMenu(),
            'errors' => $this->getErrors(),
            'old' => $this->getOld(),
        ], 'admin');
    }

    public function store(): void
    {
        $data = $this->collectFormData();
        $errors = $this->validate($data);

        if ($errors) {
            $this->back($errors, $data);
            return;
        }

        $data['slug'] = Slug::unique(
            $data['name'],
            fn(string $slug): bool => $this->product->slugExists($slug),
            'product'
        );
        $this->product->create($data);
        \core\Buffer::clearCache();
        $_SESSION['success'] = 'Товар додано.';
        $this->redirect(BASE_URL . '/admin/products');
    }

    public function edit(string $id): void
    {
        $item = $this->product->find((int)$id);
        if (!$item) {
            $this->redirect(BASE_URL . '/admin/products');
            return;
        }

        $this->view('admin.products.edit', [
            'title' => 'Редагувати товар',
            'item' => $item,
            'categories' => $this->category->getAllForMenu(),
            'errors' => $this->getErrors(),
            'old' => $this->getOld(),
        ], 'admin');
    }

    public function update(string $id): void
    {
        $data = $this->collectFormData();
        $errors = $this->validate($data);

        if ($errors) {
            $this->back($errors, $data);
            return;
        }

        $existing = $this->product->find((int)$id);
        $data['slug'] = !empty($existing['slug'])
            ? $existing['slug']
            : Slug::unique(
                $data['name'],
                fn(string $slug): bool => $this->product->slugExists($slug, (int)$id),
                'product'
            );
        $this->product->update((int)$id, $data);
        \core\Buffer::clearCache();
        $_SESSION['success'] = 'Товар оновлено.';
        $this->redirect(BASE_URL . '/admin/products');
    }

    public function delete(string $id): void
    {
        $this->product->delete((int)$id);
        \core\Buffer::clearCache();
        $_SESSION['success'] = 'Товар видалено.';
        $this->redirect(BASE_URL . '/admin/products');
    }

    private function collectFormData(): array
    {
        return [
            'category_id' => (int)$this->request->post('category_id'),
            'name' => trim($this->request->post('name', '')),
            'price' => (float)$this->request->post('price', 0),
            'description' => trim($this->request->post('description', '')),
            'image' => trim($this->request->post('image', '')),
            'stock' => (int)$this->request->post('stock', 0),
            'is_active' => (int)$this->request->post('is_active', 1),
        ];
    }

    private function validate(array $data): array
    {
        $errors = [];
        if (empty($data['name'])) $errors['name'] = "Назва обов'язкова";
        if ($data['price'] <= 0) $errors['price'] = 'Ціна має бути більше 0';
        if (empty($data['category_id'])) $errors['category_id'] = 'Оберіть категорію';
        return $errors;
    }
}