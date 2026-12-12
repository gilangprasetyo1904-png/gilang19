<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Models\ActivityLog;
use App\Models\User;

class CustomerController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function index(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));
        $this->view('admin/customers/index', [
            'title' => 'Data Pelanggan — TOKO GILANG',
            'customers' => $this->userModel->getAllCustomers($search),
            'search' => $search,
        ], 'admin');
    }

    public function toggleActive(string $id): void
    {
        $this->verifyCsrfOrAbort();
        $userId = (int) $id;
        $this->userModel->toggleActive($userId);
        ActivityLog::record((int) auth_user()['id'], 'TOGGLE_CUSTOMER', "Mengubah status aktif pelanggan ID #{$userId}");
        Session::flash('success', 'Status akun pelanggan berhasil diperbarui.');
        $this->redirect('admin/pelanggan');
    }
}