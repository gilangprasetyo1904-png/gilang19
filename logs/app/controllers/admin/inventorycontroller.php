<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;
use App\Models\ActivityLog;
use App\Models\Inventory;
use App\Models\ProductVariant;
use Throwable;

class InventoryController extends Controller
{
    private Inventory $inventoryModel;
    private ProductVariant $variantModel;

    public function __construct()
    {
        $this->inventoryModel = new Inventory();
        $this->variantModel = new ProductVariant();
    }

    public function index(): void
    {
        $this->view('admin/inventory/index', [
            'title' => 'Manajemen Stok & Log Mutasi — TOKO GILANG',
            'variants' => $this->variantModel->getAllWithProduct(),
            'lowStock' => $this->inventoryModel->getLowStockVariants(5),
            'movements' => $this->inventoryModel->getMovements(80),
        ], 'admin');
    }

    public function adjust(): void
    {
        $this->verifyCsrfOrAbort();

        $variantId = (int) ($_POST['product_variant_id'] ?? 0);
        $type = (string) ($_POST['type'] ?? 'in');
        $quantity = (int) ($_POST['quantity'] ?? 0);
        $notes = trim((string) ($_POST['notes'] ?? ''));

        if ($variantId <= 0 || !in_array($type, ['in', 'out', 'adjustment'], true)) {
            Session::flash('error', 'Data mutasi stok tidak valid.');
            $this->redirect('admin/stok');
        }

        if ($type !== 'adjustment' && $quantity <= 0) {
            Session::flash('error', 'Jumlah unit mutasi harus lebih dari 0.');
            $this->redirect('admin/stok');
        }

        Database::beginTransaction();
        try {
            $adminId = (int) auth_user()['id'];
            $this->inventoryModel->recordMovement(
                $variantId,
                $type,
                $quantity,
                $adminId,
                'MANUAL-' . date('YmdHis'),
                $notes ?: 'Pembaruan stok manual oleh Admin'
            );
            ActivityLog::record($adminId, 'ADJUST_STOCK', "Mutasi stok ({$type}) sebanyak {$quantity} pada varian ID #{$variantId}");
            Database::commit();
            Session::flash('success', 'Perubahan stok berhasil dicatat.');
        } catch (Throwable $e) {
            Database::rollBack();
            Session::flash('error', $e->getMessage());
        }

        $this->redirect('admin/stok');
    }
}