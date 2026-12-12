<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Security;
use App\Core\Session;
use App\Core\Validator;
use App\Models\ActivityLog;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductVariant;
use Throwable;

class ProductController extends Controller
{
    private Product $productModel;
    private ProductVariant $variantModel;
    private Category $categoryModel;
    private Brand $brandModel;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->variantModel = new ProductVariant();
        $this->categoryModel = new Category();
        $this->brandModel = new Brand();
    }

    public function index(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));
        $categoryId = isset($_GET['category_id']) ? (int) $_GET['category_id'] : null;

        $products = $this->productModel->getAdminList($search, $categoryId);
        $categories = $this->categoryModel->all();

        $this->view('admin/products/index', [
            'title' => 'Kelola Produk — TOKO GILANG',
            'products' => $products,
            'categories' => $categories,
            'search' => $search,
            'selectedCategory' => $categoryId,
        ], 'admin');
    }

    public function create(): void
    {
        $this->view('admin/products/form', [
            'title' => 'Tambah Produk Baru — TOKO GILANG',
            'product' => null,
            'categories' => $this->categoryModel->all(),
            'brands' => $this->brandModel->all(),
            'specs' => $this->brandModel->allSpecs(),
            'colors' => $this->brandModel->allColors(),
            'variants' => [],
            'images' => [],
        ], 'admin');
    }

    public function store(): void
    {
        $this->verifyCsrfOrAbort();
        $this->setOldInput($_POST);

        $validator = new Validator();
        $valid = $validator->validate($_POST, [
            'name' => 'required|min:3|max:200',
            'category_id' => 'required|numeric',
            'brand_id' => 'required|numeric',
            'sku_prefix' => 'required|min:2|max:50',
            'price' => 'required|numeric',
            'weight_gram' => 'required|numeric',
        ], [
            'name' => 'Nama Produk',
            'category_id' => 'Kategori',
            'brand_id' => 'Merek',
            'sku_prefix' => 'Kode Prefix SKU',
            'price' => 'Harga Normal',
            'weight_gram' => 'Berat (gram)',
        ]);

        if (!$valid) {
            Session::flash('error', (string) $validator->firstError());
            $this->redirect('admin/produk/tambah');
        }

        try {
            $mainImagePath = null;
            if (!empty($_FILES['main_image']['name'])) {
                $mainImagePath = Security::uploadImage($_FILES['main_image'], 'products');
            }

            $data = $_POST;
            $data['main_image'] = $mainImagePath;
            $productId = $this->productModel->create($data);

            // Buat varian awal otomatis jika diisi
            if (!empty($_POST['initial_spec_id']) && !empty($_POST['initial_color_id'])) {
                $sku = strtoupper(trim((string) $_POST['sku_prefix'])) . '-' . $productId . '-01';
                $variantId = $this->variantModel->create([
                    'product_id' => $productId,
                    'size_id' => (int) $_POST['initial_spec_id'],
                    'color_id' => (int) $_POST['initial_color_id'],
                    'sku' => $sku,
                    'additional_price' => 0,
                    'stock' => 0,
                ]);

                $initialStock = (int) ($_POST['initial_stock'] ?? 0);
                if ($initialStock > 0) {
                    (new Inventory())->recordMovement(
                        $variantId,
                        'in',
                        $initialStock,
                        (int) auth_user()['id'],
                        'INIT-' . $productId,
                        'Stok awal produk baru'
                    );
                }
            }

            ActivityLog::record((int) auth_user()['id'], 'CREATE_PRODUCT', "Menambahkan produk baru: {$_POST['name']}");
            Session::flash('success', 'Produk berhasil ditambahkan. Anda dapat menambah varian atau galeri foto di bawah.');
            $this->redirect('admin/produk/edit/' . $productId);
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
            $this->redirect('admin/produk/tambah');
        }
    }

    public function edit(string $id): void
    {
        $product = $this->productModel->find((int) $id);
        if (!$product) {
            Session::flash('error', 'Produk tidak ditemukan.');
            $this->redirect('admin/produk');
        }

        $this->view('admin/products/form', [
            'title' => 'Edit Produk: ' . $product['name'] . ' — TOKO GILANG',
            'product' => $product,
            'categories' => $this->categoryModel->all(),
            'brands' => $this->brandModel->all(),
            'specs' => $this->brandModel->allSpecs(),
            'colors' => $this->brandModel->allColors(),
            'variants' => $this->variantModel->getByProduct((int) $id),
            'images' => $this->productModel->getImages((int) $id),
        ], 'admin');
    }

    public function update(string $id): void
    {
        $this->verifyCsrfOrAbort();
        $productId = (int) $id;
        $product = $this->productModel->find($productId);
        if (!$product) {
            Session::flash('error', 'Produk tidak ditemukan.');
            $this->redirect('admin/produk');
        }

        $validator = new Validator();
        $valid = $validator->validate($_POST, [
            'name' => 'required|min:3|max:200',
            'category_id' => 'required|numeric',
            'brand_id' => 'required|numeric',
            'sku_prefix' => 'required|min:2|max:50',
            'price' => 'required|numeric',
            'weight_gram' => 'required|numeric',
        ]);

        if (!$valid) {
            Session::flash('error', (string) $validator->firstError());
            $this->redirect('admin/produk/edit/' . $productId);
        }

        try {
            $data = $_POST;
            if (!empty($_FILES['main_image']['name'])) {
                $newPath = Security::uploadImage($_FILES['main_image'], 'products');
                if (!empty($product['main_image'])) {
                    Security::deleteUploadedFile($product['main_image']);
                }
                $data['main_image'] = $newPath;
            }

            $this->productModel->update($productId, $data);

            // Unggah foto galeri tambahan jika ada
            if (!empty($_FILES['gallery_image']['name'])) {
                $galPath = Security::uploadImage($_FILES['gallery_image'], 'products');
                $this->productModel->addImage($productId, $galPath);
            }

            ActivityLog::record((int) auth_user()['id'], 'UPDATE_PRODUCT', "Memperbarui produk: {$_POST['name']}");
            Session::flash('success', 'Perubahan data produk berhasil disimpan.');
            $this->redirect('admin/produk/edit/' . $productId);
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
            $this->redirect('admin/produk/edit/' . $productId);
        }
    }

    public function delete(string $id): void
    {
        $this->verifyCsrfOrAbort();
        $productId = (int) $id;
        $product = $this->productModel->find($productId);

        if ($product) {
            try {
                if (!empty($product['main_image'])) {
                    Security::deleteUploadedFile($product['main_image']);
                }
                $this->productModel->delete($productId);
                ActivityLog::record((int) auth_user()['id'], 'DELETE_PRODUCT', "Menghapus produk: {$product['name']}");
                Session::flash('success', 'Produk berhasil dihapus.');
            } catch (Throwable $e) {
                Session::flash('error', 'Produk tidak dapat dihapus karena sudah tercatat pada riwayat transaksi pesanan. Nonaktifkan status produk sebagai gantinya.');
            }
        }

        $this->redirect('admin/produk');
    }

    public function storeVariant(string $id): void
    {
        $this->verifyCsrfOrAbort();
        $productId = (int) $id;

        $validator = new Validator();
        $valid = $validator->validate($_POST, [
            'size_id' => 'required|numeric',
            'color_id' => 'required|numeric',
            'sku' => 'required|min:3|max:80',
        ]);

        if (!$valid) {
            Session::flash('error', (string) $validator->firstError());
            $this->redirect('admin/produk/edit/' . $productId);
        }

        try {
            $variantId = $this->variantModel->create([
                'product_id' => $productId,
                'size_id' => (int) $_POST['size_id'],
                'color_id' => (int) $_POST['color_id'],
                'sku' => $_POST['sku'],
                'additional_price' => (float) ($_POST['additional_price'] ?? 0),
                'stock' => 0,
            ]);

            $initialStock = (int) ($_POST['stock'] ?? 0);
            if ($initialStock > 0) {
                (new Inventory())->recordMovement(
                    $variantId,
                    'in',
                    $initialStock,
                    (int) auth_user()['id'],
                    'VAR-' . $variantId,
                    'Stok awal penambahan varian'
                );
            }

            Session::flash('success', 'Varian produk berhasil ditambahkan.');
        } catch (Throwable $e) {
            Session::flash('error', 'Gagal menambah varian (pastikan kombinasi spesifikasi/warna dan kode SKU belum dipakai).');
        }

        $this->redirect('admin/produk/edit/' . $productId);
    }

    public function deleteVariant(string $variantId): void
    {
        $this->verifyCsrfOrAbort();
        $variant = $this->variantModel->find((int) $variantId);
        if (!$variant) {
            $this->redirect('admin/produk');
        }

        $productId = (int) $variant['product_id'];
        try {
            $this->variantModel->delete((int) $variantId);
            Session::flash('success', 'Varian produk berhasil dihapus.');
        } catch (Throwable $e) {
            Session::flash('error', 'Varian tidak dapat dihapus karena sudah terhubung dengan riwayat pesanan.');
        }

        $this->redirect('admin/produk/edit/' . $productId);
    }

    public function deleteImage(string $imageId): void
    {
        $this->verifyCsrfOrAbort();
        $img = $this->productModel->findImage((int) $imageId);
        if ($img) {
            Security::deleteUploadedFile($img['image_path']);
            $this->productModel->deleteImage((int) $imageId);
            Session::flash('success', 'Foto galeri berhasil dihapus.');
            $this->redirect('admin/produk/edit/' . $img['product_id']);
        }
        $this->redirect('admin/produk');
    }
}