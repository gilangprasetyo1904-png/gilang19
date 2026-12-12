<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index(): void
    {
        $bannerModel = new Banner();
        $categoryModel = new Category();$productModel = new Product();

        $this->view('home/index', [
            'title' => 'TOKO GILANG — Pusat Laptop, Storage & Aksesoris Komputer',
            'banners' => $bannerModel->getActive(),
            'categories' => $categoryModel->all(),
            'featuredProducts' => $productModel->getFeatured(8), 'latestProducts' =>$productModel->getLatest(8),
        ]);
    }

    public function help(): void
    {
        $settings = (new Setting())->getAllMap();

        $this->view('home/help', [
            'title' => 'Bantuan, Garansi & Kontak — TOKO GILANG',
            'settings' => $settings,
        ]);
    }
}