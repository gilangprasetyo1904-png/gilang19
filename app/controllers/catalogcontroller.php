<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\Wishlist;

class CatalogController extends Controller
{
    private Product $productModel;

    public function __construct()
    {
        $this->productModel = new Product();
    }

    public function index(): void
    {
        $filters = [
            'q' => $_GET['q'] ?? '',
            'kategori' => $_GET['kategori'] ?? '',
            'merek' => $_GET['merek'] ?? '',
            'spec_id' => $_GET['spec_id'] ?? '',
            'color_id' => $_GET['color_id'] ?? '',
            'min_price' => $_GET['min_price'] ?? '',
            'max_price' => $_GET['max_price'] ?? '',
            'in_stock' => $_GET['in_stock'] ?? '',
            'sort' => $_GET['sort'] ?? 'terbaru',
        ];

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $result = $this->productModel->filterCatalog($filters, $page, 12);

        $brandModel = new Brand();

        $this->view('catalog/index', [
            'title' => 'Katalog Produk Komputer & Aksesoris — TOKO GILANG',
            'catalog' => $result,
            'filters' => $filters,
            'categories' => (new Category())->all(),
            'brands' => $brandModel->all(),
            'specs' => $brandModel->allSpecs(),
            'colors' => $brandModel->allColors(),
        ]);
    }
    public function show(string $slug): void
    {
        $this->detail($slug);
    }

    public function detail(string $slug): void
    {
        $product = $this->productModel->findBySlug($slug);
        if (!$product) {
            http_response_code(404);
            $this->view('errors/404', ['title' => 'Produk Tidak Ditemukan — TOKO GILANG']);
            return;
        }

        $productId = (int) $product['id'];
        $variants = (new ProductVariant())->getByProduct($productId);
        $images = $this->productModel->getImages($productId);
        $reviews = (new Review())->getByProduct($productId);
        $relatedProducts = $this->productModel->getRelated((int) $product['category_id'], $productId, 4);

        $isWishlisted = false;
        if (is_logged_in() && !is_admin()) {
            $isWishlisted = (new Wishlist())->isWishlisted((int) auth_user()['id'], $productId);
        }

        $this->view('catalog/detail', [
            'title' => $product['name'] . ' — TOKO GILANG',
            'product' => $product,
            'variants' => $variants,
            'images' => $images,
            'reviews' => $reviews,
            'relatedProducts' => $relatedProducts,
            'isWishlisted' => $isWishlisted,
        ]);
    }
}