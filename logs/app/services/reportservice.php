<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use PDO;

class ReportService
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getDashboardStats(): array
    {
        $validStatuses = "'paid', 'processing', 'shipped', 'completed'";

        $totalRevenue = (float) $this->db->query(
            "SELECT COALESCE(SUM(grand_total), 0) FROM orders WHERE status IN ({$validStatuses})"
        )->fetchColumn();

        $monthRevenue = (float) $this->db->query(
            "SELECT COALESCE(SUM(grand_total), 0) FROM orders
             WHERE status IN ({$validStatuses})
               AND MONTH(created_at) = MONTH(CURRENT_DATE())
               AND YEAR(created_at) = YEAR(CURRENT_DATE())"
        )->fetchColumn();

        $pendingOrders = (int) $this->db->query(
            "SELECT COUNT(*) FROM orders WHERE status IN ('pending', 'awaiting_verification')"
        )->fetchColumn();

        $totalCustomers = (int) $this->db->query(
            "SELECT COUNT(*) FROM users WHERE role_id = 2"
        )->fetchColumn();

        $lowStockCount = (int) $this->db->query(
            "SELECT COUNT(*) FROM product_variants pv
             INNER JOIN products p ON pv.product_id = p.id
             WHERE pv.stock <= 5 AND p.is_active = 1"
        )->fetchColumn();

        $recentOrders = $this->db->query(
            "SELECT o.*, u.name AS customer_name
             FROM orders o
             INNER JOIN users u ON o.user_id = u.id
             ORDER BY o.created_at DESC LIMIT 6"
        )->fetchAll();

        $topProducts = $this->db->query(
            "SELECT p.name, p.sku_prefix, p.sold_count, p.price, p.discount_price,
                    (SELECT COALESCE(SUM(pv.stock), 0) FROM product_variants pv WHERE pv.product_id = p.id) AS total_stock
             FROM products p
             ORDER BY p.sold_count DESC LIMIT 5"
        )->fetchAll();

        return [
            'total_revenue' => $totalRevenue,
            'month_revenue' => $monthRevenue,
            'pending_orders' => $pendingOrders,
            'total_customers' => $totalCustomers,
            'low_stock_count' => $lowStockCount,
            'recent_orders' => $recentOrders,
            'top_products' => $topProducts,
        ];
    }

    public function getSalesReport(string $startDate, string $endDate): array
    {
        $stmt = $this->db->prepare(
            "SELECT o.order_number, o.created_at, u.name AS customer_name,
                    o.subtotal, o.shipping_cost, o.discount_amount, o.grand_total, o.status,
                    pm.bank_name, sm.courier_name
             FROM orders o
             INNER JOIN users u ON o.user_id = u.id
             INNER JOIN payment_methods pm ON o.payment_method_id = pm.id
             INNER JOIN shipping_methods sm ON o.shipping_method_id = sm.id
             WHERE DATE(o.created_at) BETWEEN :start_date AND :end_date
               AND o.status IN ('paid', 'processing', 'shipped', 'completed')
             ORDER BY o.created_at DESC"
        );
        $stmt->execute([
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);
        $rows = $stmt->fetchAll();

        $summary = [
            'total_orders' => count($rows),
            'total_subtotal' => 0.0,
            'total_shipping' => 0.0,
            'total_discount' => 0.0,
            'total_revenue' => 0.0,
        ];

        foreach ($rows as $row) {
            $summary['total_subtotal'] += (float) $row['subtotal'];
            $summary['total_shipping'] += (float) $row['shipping_cost'];
            $summary['total_discount'] += (float) $row['discount_amount'];
            $summary['total_revenue'] += (float) $row['grand_total'];
        }

        $catStmt = $this->db->prepare(
            "SELECT c.name AS category_name, SUM(oi.quantity) AS total_qty, SUM(oi.subtotal) AS total_sales
             FROM order_items oi
             INNER JOIN orders o ON oi.order_id = o.id
             INNER JOIN products p ON oi.product_id = p.id
             INNER JOIN categories c ON p.category_id = c.id
             WHERE DATE(o.created_at) BETWEEN :start_date AND :end_date
               AND o.status IN ('paid', 'processing', 'shipped', 'completed')
             GROUP BY c.id, c.name
             ORDER BY total_sales DESC"
        );
        $catStmt->execute([
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);

        return [
            'transactions' => $rows,
            'summary' => $summary,
            'by_category' => $catStmt->fetchAll(),
        ];
    }
}