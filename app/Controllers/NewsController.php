<?php

namespace app\Controllers;

use core\Controller;
use core\ImageUploader;
use core\Request;
use core\Response;
use core\Slug;
use app\Models\News;

class NewsController extends Controller
{
    private News $news;

    public function __construct(Request $request)
    {
        parent::__construct($request);
        $this->news = new News();
    }

    public function index(): void
    {
        $page = max(1, (int)$this->request->get('page', 1));
        $rawMonth = (string)$this->request->get('month', '');
        $month = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $rawMonth) ? $rawMonth : null;
        $perPage = 6;

        $total = $this->news->countFiltered($month);
        $items = $this->news->getFiltered($page, $perPage, $month);
        $pages = (int)ceil($total / $perPage);
        $months = $this->news->getAvailableMonths();

        $this->view('news.index', [
            'title' => 'Новини',
            'items' => $items,
            'page' => $page,
            'pages' => $pages,
            'months' => $months,
            'month' => $month,
        ]);
    }

    public function show(string $slug): void
    {
        $item = $this->news->findBySlug($slug);

        if (!$item) {
            Response::setStatus(404);
            $this->view('errors.404');
            return;
        }

        $this->view('news.show', [
            'title' => $item['title'],
            'item' => $item,
        ]);
    }

    public function adminIndex(): void
    {
        $this->view('news.admin_index', [
            'title' => 'Управління новинами',
            'items' => $this->news->allForAdmin(),
        ], 'admin');
    }

    public function create(): void
    {
        $this->view('news.admin_form', [
            'title' => 'Додати новину',
            'item' => null,
            'errors' => $this->getErrors(),
            'old' => $this->getOld(),
        ], 'admin');
    }

    public function store(): void
    {
        $data = $this->getFormData();
        $errors = $this->validate($data);

        $upload = ImageUploader::upload($this->request->file('image_file'), 'news');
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
            $data['title'],
            fn(string $slug): bool => $this->news->slugExists($slug),
            'news'
        );
        $this->news->create($data);
        \core\Buffer::clearCache();
        $_SESSION['success'] = 'Новину додано!';
        $this->redirect(BASE_URL . '/admin/news');
    }

    public function edit(string $id): void
    {
        $item = $this->news->find((int)$id);

        if (!$item) {
            Response::setStatus(404);
            $this->view('errors.404');
            return;
        }

        $this->view('news.admin_form', [
            'title' => 'Редагувати новину',
            'item' => $item,
            'errors' => $this->getErrors(),
            'old' => $this->getOld(),
        ], 'admin');
    }

    public function update(string $id): void
    {
        $data = $this->getFormData();
        $errors = $this->validate($data);

        $upload = ImageUploader::upload($this->request->file('image_file'), 'news');
        if (!$upload['ok']) {
            $errors['image'] = $upload['error'];
        } elseif (!empty($upload['url'])) {
            $data['image'] = $upload['url'];
        }

        if ($errors) {
            $this->back($errors, $data);
            return;
        }

        $existing = $this->news->find((int)$id);
        $data['slug'] = !empty($existing['slug'])
            ? $existing['slug']
            : Slug::unique(
                $data['title'],
                fn(string $slug): bool => $this->news->slugExists($slug, (int)$id),
                'news'
            );
        $this->news->update((int)$id, $data);
        \core\Buffer::clearCache();
        $_SESSION['success'] = 'Новину оновлено!';
        $this->redirect(BASE_URL . '/admin/news');
    }

    public function delete(string $id): void
    {
        $this->news->delete((int)$id);
        \core\Buffer::clearCache();
        $_SESSION['success'] = 'Новину видалено!';
        $this->redirect(BASE_URL . '/admin/news');
    }

    private function getFormData(): array
    {
        $title = trim($this->request->post('title', ''));
        return [
            'title' => $title,
            'content' => trim($this->request->post('content', '')),
            'image' => trim($this->request->post('image', '')),
            'is_active' => (int)(bool)$this->request->post('is_active'),
        ];
    }

    private function validate(array $data): array
    {
        $errors = [];
        if (mb_strlen($data['title']) < 3) {
            $errors['title'] = 'Заголовок занадто короткий';
        }
        if (mb_strlen($data['content']) < 10) {
            $errors['content'] = 'Текст занадто короткий';
        }
        if (!ImageUploader::isValidUrl($data['image'])) {
            $errors['image'] = 'Вкажіть коректний URL зображення (http/https)';
        }
        return $errors;
    }
}