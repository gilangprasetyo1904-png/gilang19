<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Session;
use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductVariant;
use RuntimeException;

class CartService
{
    private Cart $cartModel;
    private ProductVariant $variantModel;

    public function __construct()
    {
        $this->cartModel = new Cart();
        $this->variantModel = new ProductVariant();
    }

    public function addItem(int $variantId, int $quantity = 1): void
    {
        $variant = $this->variantModel->find($variantId);
        if (!$variant || (int) $variant['is_active'] !== 1) {
            throw new RuntimeException('Produk atau varian tidak tersedia.');
        }

        $stock = (int) $variant['stock'];
        if ($stock <= 0) {
            throw new RuntimeException('Maaf, stok varian produk ini sedang habis.');
        }

        $qty = max(1, $quantity);

        if (is_logged_in() && !is_admin()) {
            $userId = (int) auth_user()['id'];
            $this->cartModel->addOrIncrementItem($userId, $variantId, $qty, $stock);
            $this->refreshSessionBadge($userId);
        } else {
            $guestCart = Session::get('guest_cart', []);
            $currentQty = (int) ($guestCart[$variantId] ?? 0);
            $guestCart[$variantId] = min($stock, $currentQty + $qty);
            Session::set('guest_cart', $guestCart);
        }
    }

    public function updateQuantity(int $variantId, int $quantity): void
    {
        $variant = $this->variantModel->find($variantId);
        if (!$variant) {
            return;
        }

        $stock = (int) $variant['stock'];

        if (is_logged_in() && !is_admin()) {
            $userId = (int) auth_user()['id'];
            $this->cartModel->updateQuantity($userId, $variantId, $quantity, $stock);
            $this->refreshSessionBadge($userId);
        } else {
            $guestCart = Session::get('guest_cart', []);
            if ($quantity <= 0) {
                unset($guestCart[$variantId]);
            } else {
                $guestCart[$variantId] = min($stock, $quantity);
            }
            Session::set('guest_cart', $guestCart);
        }
    }

    public function removeItem(int $variantId): void
    {
        if (is_logged_in() && !is_admin()) {
            $userId = (int) auth_user()['id'];
            $this->cartModel->removeItem($userId, $variantId);
            $this->refreshSessionBadge($userId);
        } else {
            $guestCart = Session::get('guest_cart', []);
            unset($guestCart[$variantId]);
            Session::set('guest_cart', $guestCart);
        }
    }

    public function syncGuestCartToDatabase(int $userId): void
    {
        $guestCart = Session::get('guest_cart', []);
        if (is_array($guestCart) && !empty($guestCart)) {
            foreach ($guestCart as $variantId => $qty) {
                $variant = $this->variantModel->find((int) $variantId);
                if ($variant && (int) $variant['stock'] > 0) {
                    $this->cartModel->addOrIncrementItem($userId, (int) $variantId, (int) $qty, (int) $variant['stock']);
                }
            }
            Session::remove('guest_cart');
        }
        $this->refreshSessionBadge($userId);
    }

    public function getCartSummary(): array
    {
        $rawItems = [];

        if (is_logged_in() && !is_admin()) {
            $userId = (int) auth_user()['id'];
            $rawItems = $this->cartModel->getItems($userId);
            $this->refreshSessionBadge($userId);
        } else {
            $guestCart = Session::get('guest_cart', []);
            foreach ($guestCart as $variantId => $qty) {
                $v = $this->variantModel->find((int) $variantId);
                if ($v && (int) $v['is_active'] === 1) {
                    $rawItems[] = [
                        'product_variant_id' => (int) $v['id'],
                        'quantity' => min((int) $qty, max(1, (int) $v['stock'])),
                        'sku' => $v['sku'],
                        'additional_price' => $v['additional_price'],
                        'stock' => $v['stock'],
                        'product_id' => $v['product_id'],
                        'product_name' => $v['product_name'],
                        'product_slug' => $v['product_slug'],
                        'price' => $v['base_price'],
                        'discount_price' => $v['discount_price'],
                        'promo_start' => $v['promo_start'],
                        'promo_end' => $v['promo_end'],
                        'weight_gram' => $v['weight_gram'],
                        'main_image' => $v['main_image'],
                        'spec_name' => $v['spec_name'],
                        'color_name' => $v['color_name'],
                    ];
                }
            }
        }

        $items = [];
        $subtotal = 0.0;
        $totalWeightGram = 0;
        $totalQty = 0;

        foreach ($rawItems as $row) {
            $unitPrice = Product::getEffectivePrice($row, (float) $row['additional_price']);
            $qty = (int) $row['quantity'];
            $lineTotal = $unitPrice * $qty;
            $lineWeight = ((int) $row['weight_gram']) * $qty;

            $row['unit_price'] = $unitPrice;
            $row['line_total'] = $lineTotal;
            $items[] = $row;

            $subtotal += $lineTotal;
            $totalWeightGram += $lineWeight;
            $totalQty += $qty;
        }

        return [
            'items' => $items,
            'subtotal' => $subtotal,
            'total_weight_gram' => $totalWeightGram,
            'total_qty' => $totalQty,
        ];
    }

    public function clearUserCart(int $userId): void
    {
        $this->cartModel->clear($userId);
        Session::set('db_cart_count', 0);
    }

    private function refreshSessionBadge(int $userId): void
    {
        $items = $this->cartModel->getItems($userId);
        $count = 0;
        foreach ($items as $item) {
            $count += (int) $item['quantity'];
        }
        Session::set('db_cart_count', $count);
    }
}