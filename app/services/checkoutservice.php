<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Models\Address;
use App\Models\Coupon;
use App\Models\Inventory;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Shipment;
use PDO;
use RuntimeException;
use Throwable;

class CheckoutService
{
    private PDO $db;
    private CartService $cartService;
    private Address $addressModel;
    private Shipment $shipmentModel;
    private Payment $paymentModel;
    private Coupon $couponModel;
    private ProductVariant $variantModel;
    private Inventory $inventoryModel;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->cartService = new CartService();
        $this->addressModel = new Address();
        $this->shipmentModel = new Shipment();
        $this->paymentModel = new Payment();
        $this->couponModel = new Coupon();
        $this->variantModel = new ProductVariant();
        $this->inventoryModel = new Inventory();
    }

    public function calculateShippingCost(int $totalWeightGram, float $costPerKg): float
    {
        $weightKg = max(1, (int) ceil($totalWeightGram / 1000));
        return $weightKg * $costPerKg;
    }

    public function placeOrder(int $userId, array $input): string
    {
        $cart = $this->cartService->getCartSummary();
        if (empty($cart['items'])) {
            throw new RuntimeException('Keranjang belanja Anda masih kosong.');
        }

        $address = $this->addressModel->findByIdAndUser((int) ($input['address_id'] ?? 0), $userId);
        if (!$address) {
            throw new RuntimeException('Silakan pilih alamat pengiriman yang valid.');
        }

        $shippingMethod = $this->shipmentModel->findMethod((int) ($input['shipping_method_id'] ?? 0));
        if (!$shippingMethod || (int) $shippingMethod['is_active'] !== 1) {
            throw new RuntimeException('Silakan pilih metode pengiriman yang tersedia.');
        }

        $paymentMethod = $this->paymentModel->findMethod((int) ($input['payment_method_id'] ?? 0));
        if (!$paymentMethod || (int) $paymentMethod['is_active'] !== 1) {
            throw new RuntimeException('Silakan pilih metode pembayaran yang tersedia.');
        }

        $addressSnapshot = sprintf(
            "%s (%s) — %s\n%s, %s, %s %s",
            $address['recipient_name'],
            $address['label'],
            $address['phone'],
            $address['address_line'],
            $address['city'],
            $address['province'],
            $address['postal_code']
        );

        Database::beginTransaction();
        try {
            $subtotal = 0.0;
            $totalWeightGram = 0;
            $validatedLines = [];

            // Kunci & validasi ulang setiap item dari database
            foreach ($cart['items'] as $item) {
                $variantId = (int) $item['product_variant_id'];
                $qty = (int) $item['quantity'];

                $lockedVariant = $this->variantModel->findForUpdate($variantId);
                if (!$lockedVariant || (int) $lockedVariant['is_active'] !== 1) {
                    throw new RuntimeException("Produk {$item['product_name']} sudah tidak tersedia.");
                }

                if ((int) $lockedVariant['stock'] < $qty) {
                    throw new RuntimeException("Stok untuk {$lockedVariant['product_name']} ({$lockedVariant['spec_name']} - {$lockedVariant['color_name']}) tersisa {$lockedVariant['stock']} unit.");
                }

                $unitPrice = Product::getEffectivePrice([
                    'price' => $lockedVariant['base_price'],
                    'discount_price' => $lockedVariant['discount_price'],
                    'promo_start' => $lockedVariant['promo_start'],
                    'promo_end' => $lockedVariant['promo_end'],
                ], (float) $lockedVariant['additional_price']);

                $lineSubtotal = $unitPrice * $qty;
                $subtotal += $lineSubtotal;
                $totalWeightGram += ((int) $lockedVariant['weight_gram']) * $qty;

                $validatedLines[] = [
                    'product_id' => (int) $lockedVariant['product_id'],
                    'product_variant_id' => $variantId,
                    'product_name' => $lockedVariant['product_name'],
                    'variant_label' => $lockedVariant['spec_name'] . ' / ' . $lockedVariant['color_name'] . ' [' . $lockedVariant['sku'] . ']',
                    'unit_price' => $unitPrice,
                    'quantity' => $qty,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $shippingCost = $this->calculateShippingCost($totalWeightGram, (float) $shippingMethod['cost_per_kg']);

            $discountAmount = 0.0;
            $appliedCouponCode = null;
            $rawCoupon = trim((string) ($input['coupon_code'] ?? ''));
            if ($rawCoupon !== '') {
                $coupon = $this->couponModel->validateForSubtotal($rawCoupon, $subtotal);
                if ($coupon === null) {
                    throw new RuntimeException('Kode kupon tidak valid, sudah kedaluwarsa, atau belum memenuhi minimal belanja.');
                }
                $discountAmount = (float) $coupon['calculated_discount'];
                $appliedCouponCode = $coupon['code'];
                $this->couponModel->incrementUsage($appliedCouponCode);
            }

            $grandTotal = max(0, $subtotal + $shippingCost - $discountAmount);
            $orderNumber = 'TG-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

            $orderStmt = $this->db->prepare(
                'INSERT INTO orders (order_number, user_id, address_snapshot, shipping_method_id, payment_method_id, coupon_code, subtotal, shipping_cost, discount_amount, grand_total, total_weight_gram, notes, status)
                 VALUES (:order_number, :user_id, :address_snapshot, :shipping_method_id, :payment_method_id, :coupon_code, :subtotal, :shipping_cost, :discount_amount, :grand_total, :total_weight_gram, :notes, "pending")'
            );
            $orderStmt->execute([
                'order_number' => $orderNumber,
                'user_id' => $userId,
                'address_snapshot' => $addressSnapshot,
                'shipping_method_id' => (int) $shippingMethod['id'],
                'payment_method_id' => (int) $paymentMethod['id'],
                'coupon_code' => $appliedCouponCode,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'discount_amount' => $discountAmount,
                'grand_total' => $grandTotal,
                'total_weight_gram' => $totalWeightGram,
                'notes' => trim((string) ($input['notes'] ?? '')),
            ]);

            $orderId = (int) $this->db->lastInsertId();

            $itemStmt = $this->db->prepare(
                'INSERT INTO order_items (order_id, product_id, product_variant_id, product_name, variant_label, unit_price, quantity, subtotal)
                 VALUES (:order_id, :product_id, :product_variant_id, :product_name, :variant_label, :unit_price, :quantity, :subtotal)'
            );

            foreach ($validatedLines as $line) {
                $itemStmt->execute([
                    'order_id' => $orderId,
                    'product_id' => $line['product_id'],
                    'product_variant_id' => $line['product_variant_id'],
                    'product_name' => $line['product_name'],
                    'variant_label' => $line['variant_label'],
                    'unit_price' => $line['unit_price'],
                    'quantity' => $line['quantity'],
                    'subtotal' => $line['subtotal'],
                ]);

                // Kurangi stok & catat mutasi
                $this->inventoryModel->recordMovement(
                    $line['product_variant_id'],
                    'out',
                    $line['quantity'],
                    $userId,
                    $orderNumber,
                    'Penjualan pesanan pelanggan'
                );
            }

            $this->paymentModel->createInitial($orderId, $grandTotal);
            $this->shipmentModel->createInitial($orderId, $shippingMethod['courier_name'], $shippingMethod['service_name']);

            $histStmt = $this->db->prepare(
                'INSERT INTO order_status_histories (order_id, status, notes, changed_by)
                 VALUES (:order_id, "pending", "Pesanan berhasil dibuat, menunggu pembayaran pelanggan.", :changed_by)'
            );
            $histStmt->execute([
                'order_id' => $orderId,
                'changed_by' => $userId,
            ]);

            $this->cartService->clearUserCart($userId);

            Database::commit();
            return $orderNumber;
        } catch (Throwable $e) {
            Database::rollBack();
            throw $e;
        }
    }
}