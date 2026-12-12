<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Security;
use App\Core\Session;
use App\Models\Banner;
use App\Models\Coupon;
use Throwable;

class PromoController extends Controller
{
    private Coupon $couponModel;
    private Banner $bannerModel;

    public function __construct()
    {
        $this->couponModel = new Coupon();
        $this->bannerModel = new Banner();
    }

    public function index(): void
    {
        $this->view('admin/promos/index', [
            'title' => 'Kupon Promo & Banner Beranda — TOKO GILANG',
            'coupons' => $this->couponModel->all(),
            'banners' => $this->bannerModel->all(),
        ], 'admin');
    }

    public function storeCoupon(): void
    {
        $this->verifyCsrfOrAbort();
        try {
            $this->couponModel->create($_POST);
            Session::flash('success', 'Kode kupon promo berhasil dibuat.');
        } catch (Throwable $e) {
            Session::flash('error', 'Gagal membuat kupon (pastikan kode kupon belum terdaftar dan semua kolom terisi benar).');
        }
        $this->redirect('admin/promo');
    }

    public function deleteCoupon(string $id): void
    {
        $this->verifyCsrfOrAbort();
        $this->couponModel->delete((int) $id);
        Session::flash('success', 'Kupon promo berhasil dihapus.');
        $this->redirect('admin/promo');
    }

    public function storeBanner(): void
    {
        $this->verifyCsrfOrAbort();
        try {
            $imagePath = null;
            if (!empty($_FILES['image']['name'])) {
                $imagePath = Security::uploadImage($_FILES['image'], 'banners');
            }
            $data = $_POST;
            $data['image_path'] = $imagePath;
            $this->bannerModel->create($data);
            Session::flash('success', 'Banner beranda berhasil ditambahkan.');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }
        $this->redirect('admin/promo');
    }

    public function deleteBanner(string $id): void
    {
        $this->verifyCsrfOrAbort();
        $banner = $this->bannerModel->find((int) $id);
        if ($banner) {
            if (!empty($banner['image_path']) && str_starts_with($banner['image_path'], 'banners/')) {
                Security::deleteUploadedFile($banner['image_path']);
            }
            $this->bannerModel->delete((int) $id);
            Session::flash('success', 'Banner berhasil dihapus.');
        }
        $this->redirect('admin/promo');
    }
}