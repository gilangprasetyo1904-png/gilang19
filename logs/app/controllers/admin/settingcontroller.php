<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Models\ActivityLog;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\Shipment;

class SettingController extends Controller
{
    private Setting $settingModel;
    private Payment $paymentModel;
    private Shipment $shipmentModel;

    public function __construct()
    {
        $this->settingModel = new Setting();
        $this->paymentModel = new Payment();
        $this->shipmentModel = new Shipment();
    }

    public function index(): void
    {
        $this->view('admin/settings/index', [
            'title' => 'Pengaturan Toko & Log Aktivitas — TOKO GILANG',
            'settings' => $this->settingModel->getAllMap(),
            'paymentMethods' => $this->paymentModel->getAllMethods(),
            'shippingMethods' => $this->shipmentModel->getAllMethods(),
            'logs' => (new ActivityLog())->getRecent(40),
        ], 'admin');
    }

    public function updateStore(): void
    {
        $this->verifyCsrfOrAbort();
        $keys = ['store_name', 'store_tagline', 'store_email', 'store_phone', 'store_address', 'low_stock_threshold'];
        foreach ($keys as $key) {
            if (isset($_POST[$key])) {
                $this->settingModel->set($key, trim((string) $_POST[$key]));
            }
        }

        ActivityLog::record((int) auth_user()['id'], 'UPDATE_SETTINGS', 'Memperbarui profil & pengaturan TOKO GILANG');
        Session::flash('success', 'Pengaturan toko berhasil disimpan.');
        $this->redirect('admin/pengaturan');
    }

    public function storePaymentMethod(): void
    {
        $this->verifyCsrfOrAbort();
        $this->paymentModel->createMethod($_POST);
        Session::flash('success', 'Metode pembayaran baru berhasil ditambahkan.');
        $this->redirect('admin/pengaturan');
    }

    public function storeShippingMethod(): void
    {
        $this->verifyCsrfOrAbort();
        $this->shipmentModel->createMethod($_POST);
        Session::flash('success', 'Layanan kurir pengiriman berhasil ditambahkan.');
        $this->redirect('admin/pengaturan');
    }
}