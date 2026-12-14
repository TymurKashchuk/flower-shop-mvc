<?php

namespace app\Controllers;

use core\Controller;
use core\Request;
use core\Response;
use app\Repositories\ProductRepository;
use app\Models\Product;
use app\Models\Category;

class CatalogController extends Controller
{
    private ProductRepository $repo;

    public function __construct(Request $request)
    {
        parent::__construct($request);
        $this->repo = new ProductRepository(new Product(), new Category());
    }

    public function index(): void
    {
        $categorySlug = $this->request->get('category');
        $rawPriceMin = $this->request->get('price_min');
        $rawPriceMax = $this->request->get('price_max');
        $priceMin = ($rawPriceMin !== null && $rawPriceMin !== '') ? (float)$rawPriceMin : null;
        $priceMax = ($rawPriceMax !== null && $rawPriceMax !== '') ? (float)$rawPriceMax : null;
        $page = max(1, (int)$this->request->get('page', 1));

        $categoryId = null;
        if ($categorySlug) {
            $category = $this->repo->getCategoryBySlug($categorySlug);
            $categoryId = $category['id'] ?? null;
        }

        $paginated = $this->repo->getPaginatedFilteredProducts($categoryId, $priceMin, $priceMax, $page);
        $products = $paginated['products'];
        $pagination = $paginated;

        $categories = $this->repo->getAllCategories();

        $this->view('catalog.index', [
            'title' => 'Каталог квітів',
            'products' => $products,
            'categories' => $categories,
            'pagination' => $pagination,
            'categorySlug' => $categorySlug,
            'priceMin' => $priceMin,
            'priceMax' => $priceMax,
        ]);
    }

    public function show(string $slug): void
    {
        $product = $this->repo->getProductBySlug($slug);

        if (!$product) {
            Response::notFound();
            $this->view('errors.404');
            return;
        }

        $review = new \app\Models\Review();
        $reviews = $review->getByProduct($product['id']);
        $avgRating = $review->getAverageRating($product['id']);
        $hasReviewed = !empty($_SESSION['user'])
            ? $review->hasReviewed($_SESSION['user']['id'], $product['id'])
            : false;

        $categories = $this->repo->getAllCategories();

        $this->view('catalog.show', [
            'title' => $product['name'],
            'product' => $product,
            'categories' => $categories,
            'reviews' => $reviews,
            'avgRating' => $avgRating,
            'hasReviewed' => $hasReviewed,
        ]);
    }

    public function search(): void
    {
        $query = trim($this->request->get('q', ''));
        $products = $this->repo->searchProducts($query);

        $result = array_map(fn($p) => [
            'id' => $p['id'],
            'name' => $p['name'],
            'slug' => $p['slug'],
            'price' => $p['price'],
            'image' => $p['image'],
        ], $products);

        Response::json([
            'success' => true,
            'products' => $result,
            'count' => count($result),
        ]);
    }
}