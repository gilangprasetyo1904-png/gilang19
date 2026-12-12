<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database;
use PDO;

class ReportController extends Controller
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    private function getReportData(string $startDate, string $endDate): array
    {
        $paidStatuses = ['paid', 'processing', 'shipped', 'completed'];
        $placeholders = implode(',', array_fill(0, count($paidStatuses), '?'));

        // 1. Ringkasan Transaksi
        $stmtSummary = $this->db->prepare(
            "SELECT COUNT(*) AS total_orders,
                    COALESCE(SUM(subtotal), 0) AS total_product_sales,
                    COALESCE(SUM(shipping_cost), 0) AS total_shipping,
                    COALESCE(SUM(discount_amount), 0) AS total_discount,
                    COALESCE(SUM(grand_total), 0) AS net_revenue
             FROM orders
             WHERE status IN ($placeholders)
               AND DATE(created_at) BETWEEN ? AND ?"
        );
        $stmtSummary->execute([...$paidStatuses, $startDate, $endDate]);
        $summary = $stmtSummary->fetch() ?: [
            'total_orders' => 0,
            'total_product_sales' => 0,
            'total_shipping' => 0,
            'total_discount' => 0,
            'net_revenue' => 0,
        ];

        // 2. Rincian Transaksi Lunas
        $stmtOrders = $this->db->prepare(
            "SELECT o.*, COALESCE(u.name, 'Pelanggan') AS customer_name
             FROM orders o
             LEFT JOIN users u ON o.user_id = u.id
             WHERE o.status IN ($placeholders)
               AND DATE(o.created_at) BETWEEN ? AND ?
             ORDER BY o.created_at DESC, o.id DESC"
        );
        $stmtOrders->execute([...$paidStatuses, $startDate, $endDate]);
        $orders = $stmtOrders->fetchAll() ?: [];

        // 3. Penjualan per Kategori
        $stmtCat = $this->db->prepare(
            "SELECT COALESCE(c.name, 'Lainnya') AS category_name,
                    COALESCE(SUM(oi.quantity), 0) AS total_qty,
                    COALESCE(SUM(oi.subtotal), 0) AS total_sales
             FROM order_items oi
             INNER JOIN orders o ON oi.order_id = o.id
             LEFT JOIN products p ON oi.product_id = p.id
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE o.status IN ($placeholders)
               AND DATE(o.created_at) BETWEEN ? AND ?
             GROUP BY c.id, c.name
             ORDER BY total_sales DESC"
        );
        $stmtCat->execute([...$paidStatuses, $startDate, $endDate]);
        $categorySales = $stmtCat->fetchAll() ?: [];

        return [
            'summary' => $summary,
            'orders' => $orders,
            'categorySales' => $categorySales,
        ];
    }

    public function index(): void
    {
        $startDate = trim((string) ($_GET['start_date'] ?? date('Y-m-01')));
        $endDate = trim((string) ($_GET['end_date'] ?? date('Y-m-d')));

        $data = $this->getReportData($startDate, $endDate);

        $this->view('admin/reports/index', [
            'title' => 'Laporan Penjualan — TOKO GILANG',
            'startDate' => $startDate,
            'endDate' => $endDate,
            'summary' => $data['summary'],
            'orders' => $data['orders'],
            'categorySales' => $data['categorySales'],
        ], 'admin');
    }

    public function export(): void
    {
        $startDate = trim((string) ($_GET['start_date'] ?? date('Y-m-01')));
        $endDate = trim((string) ($_GET['end_date'] ?? date('Y-m-d')));

        $data = $this->getReportData($startDate, $endDate);
        $summary = $data['summary'];
        $orders = $data['orders'];
        $categorySales = $data['categorySales'];

        $filename = "Laporan_Penjualan_Toko_Gilang_{$startDate}_sd_{$endDate}.xls";

        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel"><head><meta charset="UTF-8"></head><body>';
        echo '<h3>LAPORAN PENJUALAN TOKO GILANG</h3>';
        echo '<p>Periode: ' . htmlspecialchars($startDate) . ' s/d ' . htmlspecialchars($endDate) . '</p>';

        echo '<table border="1" cellpadding="6" cellspacing="0">
                <tr style="background:#e9ecef;font-weight:bold;">
                    <th>Jumlah Transaksi</th>
                    <th>Penjualan Produk</th>
                    <th>Total Ongkos Kirim</th>
                    <th>Total Diskon</th>
                    <th>Total Omzet Bersih</th>
                </tr>
                <tr>
                    <td>' . (int) $summary['total_orders'] . ' Pesanan</td>
                    <td>' . (float) $summary['total_product_sales'] . '</td>
                    <td>' . (float) $summary['total_shipping'] . '</td>
                    <td>' . (float) $summary['total_discount'] . '</td>
                    <td>' . (float) $summary['net_revenue'] . '</td>
                </tr>
              </table><br>';

        echo '<h4>Rincian Transaksi Lunas</h4>';
        echo '<table border="1" cellpadding="6" cellspacing="0">
                <tr style="background:#0d6efd;color:#ffffff;font-weight:bold;">
                    <th>No</th>
                    <th>No. Pesanan</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Subtotal</th>
                    <th>Ongkir</th>
                    <th>Grand Total</th>
                    <th>Status</th>
                </tr>';
        foreach ($orders as $i => $row) {
            echo '<tr>
                    <td>' . ($i + 1) . '</td>
                    <td>' . htmlspecialchars((string) $row['order_number']) . '</td>
                    <td>' . htmlspecialchars((string) $row['created_at']) . '</td>
                    <td>' . htmlspecialchars((string) $row['customer_name']) . '</td>
                    <td>' . (float) ($row['subtotal'] ?? 0) . '</td>
                    <td>' . (float) ($row['shipping_cost'] ?? 0) . '</td>
                    <td>' . (float) ($row['grand_total'] ?? 0) . '</td>
                    <td>' . htmlspecialchars((string) $row['status']) . '</td>
                  </tr>';
        }
        echo '</table><br>';

        echo '<h4>Penjualan per Kategori</h4>';
        echo '<table border="1" cellpadding="6" cellspacing="0">
                <tr style="background:#198754;color:#ffffff;font-weight:bold;">
                    <th>Kategori</th>
                    <th>Unit Terjual</th>
                    <th>Total Penjualan</th>
                </tr>';
        foreach ($categorySales as $cat) {
            echo '<tr>
                    <td>' . htmlspecialchars((string) $cat['category_name']) . '</td>
                    <td>' . (int) $cat['total_qty'] . '</td>
                    <td>' . (float) $cat['total_sales'] . '</td>
                  </tr>';
        }
        echo '</table></body></html>';
        exit;
    }
}