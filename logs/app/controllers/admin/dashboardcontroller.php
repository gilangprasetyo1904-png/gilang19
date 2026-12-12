<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Inventory;
use App\Services\ReportService;

class DashboardController extends Controller
{
    public function index(): void
    {
        $reportService = new ReportService();
        $inventoryModel = new Inventory();

        $stats = $reportService->getDashboardStats();
        $lowStockVariants = $inventoryModel->getLowStockVariants(5);

        $this->view('admin/dashboard', [
            'title' => 'Dashboard Admin — TOKO GILANG',
            'stats' => $stats,
            'lowStockVariants' => $lowStockVariants,
        ], 'admin');
    }
}