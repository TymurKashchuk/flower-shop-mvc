<?php

namespace app\Controllers;

use core\Controller;
use core\ImageUploader;
use core\Request;
use core\Slug;
use app\Models\Product;
use app\Models\Category;
use app\Repositories\ProductRepository;

class ProductController extends Controller
{
    private ProductRepository $repo;

    public function __construct(Request $request)
    {
        parent::__construct($request);
        $this->repo = new ProductRepository(new Product(), new Category());
    }

    public function index(): void
    {
        $this->view('admin.products.index', [
            'title' => 'Товари',
            'items' => $this->repo->getAllForAdmin(),
            'categories' => $this->repo->getAllCategories(),
        ], 'admin');
    }

    public function create(): void
    {
        $this->view('admin.products.create', [
            'title' => 'Додати товар',
            'categories' => $this->repo->getAllCategories(),
            'errors' => $this->getErrors(),
            'old' => $this->getOld(),
        ], 'admin');
    }

    public function store(): void
    {
        $data = $this->collectFormData();
        $errors = $this->validate($data);

        $upload = ImageUploader::upload($this->request->file('image_file'), 'products');
        if (!$upload['ok']) {
            $errors['image'] = $upload['error'];
        } elseif (!empty($upload['url'])) {
            $data['image'] = $upload['url'];
        }

        if ($errors) {
            $this->back($errors, $data);
            return;
        }

        $data['slug'] = Slug::unique(
            $data['name'],
            fn(string $slug): bool => $this->repo->slugExists($slug),
            'product'
        );
        $this->repo->createProduct($data);
        \core\Buffer::clearCache();
        $_SESSION['success'] = 'Товар додано.';
        $this->redirect(BASE_URL . '/admin/products');
    }

    public function edit(string $id): void
    {
        $item = $this->repo->getProductById((int)$id);
        if (!$item) {
            $this->redirect(BASE_URL . '/admin/products');
            return;
        }

        $this->view('admin.products.edit', [
            'title' => 'Редагувати товар',
            'item' => $item,
            'categories' => $this->repo->getAllCategories(),
            'errors' => $this->getErrors(),
            'old' => $this->getOld(),
        ], 'admin');
    }

    public function update(string $id): void
    {
        $data = $this->collectFormData();
        $errors = $this->validate($data);

        $upload = ImageUploader::upload($this->request->file('image_file'), 'products');
        if (!$upload['ok']) {
            $errors['image'] = $upload['error'];
        } elseif (!empty($upload['url'])) {
            $data['image'] = $upload['url'];
        }

        if ($errors) {
            $this->back($errors, $data);
            return;
        }

        $existing = $this->repo->getProductById((int)$id);
        $data['slug'] = !empty($existing['slug'])
            ? $existing['slug']
            : Slug::unique(
                $data['name'],
                fn(string $slug): bool => $this->repo->slugExists($slug, (int)$id),
                'product'
            );
        $this->repo->updateProduct((int)$id, $data);
        \core\Buffer::clearCache();
        $_SESSION['success'] = 'Товар оновлено.';
        $this->redirect(BASE_URL . '/admin/products');
    }

    public function delete(string $id): void
    {
        $this->repo->deleteProduct((int)$id);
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
        if (!ImageUploader::isValidUrl($data['image'])) {
            $errors['image'] = 'Вкажіть коректний URL зображення (http/https)';
        }
        return $errors;
    }
}