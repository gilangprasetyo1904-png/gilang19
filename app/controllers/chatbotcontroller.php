<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use Throwable;

class ChatbotController
{
    public function ask(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $raw = file_get_contents('php://input');
        $payload = json_decode($raw ?: '{}', true);
        $message = trim((string) ($payload['message'] ?? $_POST['message'] ?? ''));

        if ($message === '') {
            echo json_encode(['reply' => 'Halo! Ada yang bisa saya bantu seputar produk, stok, atau status pesanan di TOKO GILANG?']);
            return;
        }

        $reply = $this->generateReply($message);
        echo json_encode(['reply' => $reply]);
    }

    private function generateReply(string $message): string
    {
        $lower = mb_strtolower($message);
        $db = Database::getInstance();

        // 1. Cek status pesanan jika pelanggan mengetik nomor order (TG-...)
        if (preg_match('/tg-[a-z0-9-]+/i', $message, $match)) {
            $orderNum = strtoupper($match[0]);
            try {
                $stmt = $db->prepare('SELECT order_number, status, grand_total, created_at FROM orders WHERE order_number = :num LIMIT 1');
                $stmt->execute(['num' => $orderNum]);
                $order = $stmt->fetch();

                if ($order) {
                    $statusLabel = [
                        'pending_payment'      => 'Menunggu Pembayaran',
                        'waiting_verification' => 'Menunggu Verifikasi Admin',
                        'paid'                 => 'Sudah Dibayar (Menunggu Dikemas)',
                        'processing'           => 'Sedang Diproses / Dikemas',
                        'shipped'              => 'Dalam Pengiriman',
                        'completed'            => 'Selesai',
                        'cancelled'            => 'Dibatalkan',
                    ][$order['status']] ?? $order['status'];

                    return "Status pesanan **#{$order['order_number']}**:\n"
                         . "• Status: {$statusLabel}\n"
                         . "• Total: Rp " . number_format((float) $order['grand_total'], 0, ',', '.') . "\n"
                         . "• Tanggal: " . date('d M Y, H:i', strtotime((string) $order['created_at']));
                }
                return "Maaf, nomor pesanan **#{$orderNum}** tidak ditemukan. Pastikan format nomor pesanan sudah benar.";
            } catch (Throwable $e) {
                return 'Maaf, sistem sedang kesulitan memeriksa status pesanan saat ini.';
            }
        }

        // 2. Pencarian produk / harga / stok langsung dari katalog database
        $keywords = ['laptop', 'asus', 'acer', 'lenovo', 'ssd', 'hdd', 'harddisk', 'mouse', 'keyboard', 'headset', 'ram', 'stok', 'harga', 'cari', 'produk'];
        $isProductQuery = false;
        foreach ($keywords as $kw) {
            if (str_contains($lower, $kw)) {
                $isProductQuery = true;
                break;
            }
        }

        if ($isProductQuery) {
            $cleanTerm = trim(preg_replace('/\b(apakah|ada|jual|stok|harga|cari|produk|yang|murah|ready|masih)\b/i', '', $lower));
            if (mb_strlen($cleanTerm) >= 2) {
                try {
                    $stmt = $db->prepare(
                        'SELECT p.name, p.slug,
                                COALESCE(MIN(pv.price), p.base_price) AS min_price,
                                COALESCE(SUM(pv.stock), 0) AS total_stock
                         FROM products p
                         LEFT JOIN product_variants pv ON pv.product_id = p.id
                         WHERE p.is_active = 1 AND p.name LIKE :q
                         GROUP BY p.id
                         LIMIT 3'
                    );
                    $stmt->execute(['q' => '%' . $cleanTerm . '%']);
                    $rows = $stmt->fetchAll() ?: [];

                    if (!empty($rows)) {
                        $lines = ["Berikut produk yang tersedia di TOKO GILANG:"];
                        foreach ($rows as $r) {
                            $harga = 'Rp ' . number_format((float) $r['min_price'], 0, ',', '.');
                            $stok = (int) $r['total_stock'] > 0 ? "Stok: {$r['total_stock']} unit" : "Stok Habis";
                            $lines[] = "• {$r['name']} — {$harga} ({$stok})";
                        }
                        return implode("\n", $lines);
                    }
                } catch (Throwable $e) {
                    // Lanjut ke jawaban default jika query gagal
                }
            }
        }

        // 3. FAQ Umum Toko
        if (str_contains($lower, 'bayar') || str_contains($lower, 'transfer') || str_contains($lower, 'rekening')) {
            return "Pembayaran di TOKO GILANG menggunakan **Transfer Bank** yang dapat dipilih saat Checkout. Setelah transfer, unggah bukti pembayaran di menu **Pesanan Saya** agar segera diverifikasi Admin.";
        }

        if (str_contains($lower, 'kirim') || str_contains($lower, 'ongkir') || str_contains($lower, 'kurir') || str_contains($lower, 'resi')) {
            return "Kami melayani pengiriman ke seluruh Indonesia menggunakan kurir reguler maupun ekspres. Nomor resi otomatis muncul di halaman **Detail Pesanan** setelah pesanan dikirim.";
        }

        if (str_contains($lower, 'garansi') || str_contains($lower, 'retur') || str_contains($lower, 'rusak')) {
            return "Seluruh unit laptop dan komponen di TOKO GILANG bergaransi resmi. Simpan invoice digital Anda sebagai bukti klaim garansi.";
        }

        if (str_contains($lower, 'halo') || str_contains($lower, 'hai') || str_contains($lower, 'pagi') || str_contains($lower, 'siang') || str_contains($lower, 'sore') || str_contains($lower, 'malam')) {
            return "Halo! Selamat datang di **TOKO GILANG** 👋\nSaya asisten virtual toko. Anda bisa menanyakan:\n• Cek stok & harga (contoh: *harga laptop asus* atau *stok ssd*)\n• Lacak pesanan (ketik nomor pesanan, contoh: *TG-20261211-...*)\n• Cara pembayaran & pengiriman";
        }

        return "Terima kasih atas pertanyaannya! Anda bisa mengetikkan nama produk (misal: *laptop acer*, *mouse*, *ssd*), nomor pesanan (*TG-...*), atau topik seperti *pembayaran* dan *pengiriman*.";
    }
}