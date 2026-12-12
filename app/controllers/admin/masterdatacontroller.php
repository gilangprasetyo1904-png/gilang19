<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Brand;
use App\Models\Category;
use Throwable;

class MasterDataController extends Controller
{
    private Category $categoryModel;
    private Brand $brandModel;

    public function __construct()
    {
        $this->categoryModel = new Category();
        $this->brandModel = new Brand();
    }

    public function index(): void
    {
        $this->view('admin/master/index', [
            'title' => 'Data Master Kategori, Merek & Spesifikasi — TOKO GILANG',
            'categories' => $this->categoryModel->all(),
            'brands' => $this->brandModel->all(),
            'specs' => $this->brandModel->allSpecs(),
            'colors' => $this->brandModel->allColors(),
        ], 'admin');
    }

    public function storeCategory(): void
    {
        $this->verifyCsrfOrAbort();
        $name = trim((string) ($_POST['name'] ?? ''));
        if ($name === '') {
            Session::flash('error', 'Nama kategori wajib diisi.');
            $this->redirect('admin/master');
        }

        try {
            $this->categoryModel->create($name, $_POST['description'] ?? null);
            Session::flash('success', 'Kategori baru berhasil ditambahkan.');
        } catch (Throwable $e) {
            Session::flash('error', 'Gagal menambah kategori (nama sudah ada).');
        }
        $this->redirect('admin/master');
    }

    public function deleteCategory(string $id): void
    {
        $this->verifyCsrfOrAbort();
        try {
            $this->categoryModel->delete((int) $id);
            Session::flash('success', 'Kategori berhasil dihapus.');
        } catch (Throwable $e) {
            Session::flash('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh produk.');
        }
        $this->redirect('admin/master');
    }

    public function storeBrand(): void
    {
        $this->verifyCsrfOrAbort();
        $name = trim((string) ($_POST['name'] ?? ''));
        if ($name === '') {
            Session::flash('error', 'Nama merek wajib diisi.');
            $this->redirect('admin/master');
        }

        try {
            $this->brandModel->create($name);
            Session::flash('success', 'Merek baru berhasil ditambahkan.');
        } catch (Throwable $e) {
            Session::flash('error', 'Gagal menambah merek.');
        }
        $this->redirect('admin/master');
    }

    public function deleteBrand(string $id): void
    {
        $this->verifyCsrfOrAbort();
        try {
            $this->brandModel->delete((int) $id);
            Session::flash('success', 'Merek berhasil dihapus.');
        } catch (Throwable $e) {
            Session::flash('error', 'Merek tidak dapat dihapus karena masih digunakan oleh produk.');
        }
        $this->redirect('admin/master');
    }

    public function storeSpec(): void
    {
        $this->verifyCsrfOrAbort();
        $name = trim((string) ($_POST['name'] ?? ''));
        if ($name === '') {
            Session::flash('error', 'Nama spesifikasi/kapasitas wajib diisi.');
            $this->redirect('admin/master');
        }

        try {
            $this->brandModel->createSpec($name, (int) ($_POST['sort_order'] ?? 0));
            Session::flash('success', 'Varian spesifikasi berhasil ditambahkan.');
        } catch (Throwable $e) {
            Session::flash('error', 'Gagal menambah varian spesifikasi.');
        }
        $this->redirect('admin/master');
    }

    public function deleteSpec(string $id): void
    {
        $this->verifyCsrfOrAbort();
        try {
            $this->brandModel->deleteSpec((int) $id);
            Session::flash('success', 'Varian spesifikasi berhasil dihapus.');
        } catch (Throwable $e) {
            Session::flash('error', 'Spesifikasi tidak dapat dihapus karena sedang digunakan.');
        }
        $this->redirect('admin/master');
    }

    public function storeColor(): void
    {
        $this->verifyCsrfOrAbort();
        $name = trim((string) ($_POST['name'] ?? ''));
        if ($name === '') {
            Session::flash('error', 'Nama warna wajib diisi.');
            $this->redirect('admin/master');
        }

        try {
            $this->brandModel->createColor($name, (string) ($_POST['hex_code'] ?? '#1e293b'));
            Session::flash('success', 'Warna baru berhasil ditambahkan.');
        } catch (Throwable $e) {
            Session::flash('error', 'Gagal menambah warna.');
        }
        $this->redirect('admin/master');
    }

    public function deleteColor(string $id): void
    {
        $this->verifyCsrfOrAbort();
        try {
            $this->brandModel->deleteColor((int) $id);
            Session::flash('success', 'Warna berhasil dihapus.');
        } catch (Throwable $e) {
            Session::flash('error', 'Warna tidak dapat dihapus karena sedang digunakan.');
        }
        $this->redirect('admin/master');
    }
}