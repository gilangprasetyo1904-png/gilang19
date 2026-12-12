<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Product
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAdminList(string $search = '', ?int $categoryId = null): array
    {
        $sql = 'SELECT p.*, c.name AS category_name, b.name AS brand_name,
                       (SELECT COALESCE(SUM(pv.stock), 0) FROM product_variants pv WHERE pv.product_id = p.id) AS total_stock,
                       (SELECT COUNT(*) FROM product_variants pv WHERE pv.product_id = p.id) AS variant_count
                FROM products p
                INNER JOIN categories c ON p.category_id = c.id
                INNER JOIN brands b ON p.brand_id = b.id
                WHERE 1=1';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (p.name LIKE :search1 OR p.sku_prefix LIKE :search2)';
            $params['search1'] = '%' . $search . '%';
            $params['search2'] = '%' . $search . '%';
        }

        if ($categoryId !== null && $categoryId > 0) {
            $sql .= ' AND p.category_id = :category_id';
            $params['category_id'] = $categoryId;
        }

        $sql .= ' ORDER BY p.created_at DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug,
                    b.name AS brand_name, b.slug AS brand_slug
             FROM products p
             INNER JOIN categories c ON p.category_id = c.id
             INNER JOIN brands b ON p.brand_id = b.id
             WHERE p.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug,
                    b.name AS brand_name, b.slug AS brand_slug,
                    (SELECT COALESCE(AVG(r.rating), 0) FROM reviews r WHERE r.product_id = p.id) AS avg_rating,
                    (SELECT COUNT(*) FROM reviews r WHERE r.product_id = p.id) AS review_count
             FROM products p
             INNER JOIN categories c ON p.category_id = c.id
             INNER JOIN brands b ON p.brand_id = b.id
             WHERE p.slug = :slug AND p.is_active = 1 LIMIT 1'
        );
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $slug = $this->generateUniqueSlug(slugify($data['name']));

        $stmt = $this->db->prepare(
            'INSERT INTO products (category_id, brand_id, name, slug, sku_prefix, description, price, discount_price, promo_start, promo_end, weight_gram, main_image, is_featured, is_active)
             VALUES (:category_id, :brand_id, :name, :slug, :sku_prefix, :description, :price, :discount_price, :promo_start, :promo_end, :weight_gram, :main_image, :is_featured, :is_active)'
        );

        $stmt->execute([
            'category_id' => (int) $data['category_id'],
            'brand_id' => (int) $data['brand_id'],
            'name' => trim($data['name']),
            'slug' => $slug,
            'sku_prefix' => strtoupper(trim($data['sku_prefix'])),
            'description' => trim((string) ($data['description'] ?? '')),
            'price' => (float) $data['price'],
            'discount_price' => !empty($data['discount_price']) ? (float) $data['discount_price'] : null,
            'promo_start' => !empty($data['promo_start']) ? $data['promo_start'] : null,
            'promo_end' => !empty($data['promo_end']) ? $data['promo_end'] : null,
            'weight_gram' => (int) ($data['weight_gram'] ?? 500),
            'main_image' => $data['main_image'] ?? null,
            'is_featured' => !empty($data['is_featured']) ? 1 : 0,
            'is_active' => isset($data['is_active']) ? (int) $data['is_active'] : 1,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE products SET
                    category_id = :category_id,
                    brand_id = :brand_id,
                    name = :name,
                    sku_prefix = :sku_prefix,
                    description = :description,
                    price = :price,
                    discount_price = :discount_price,
                    promo_start = :promo_start,
                    promo_end = :promo_end,
                    weight_gram = :weight_gram,
                    is_featured = :is_featured,
                    is_active = :is_active';

        $params = [
            'id' => $id,
            'category_id' => (int) $data['category_id'],
            'brand_id' => (int) $data['brand_id'],
            'name' => trim($data['name']),
            'sku_prefix' => strtoupper(trim($data['sku_prefix'])),
            'description' => trim((string) ($data['description'] ?? '')),
            'price' => (float) $data['price'],
            'discount_price' => !empty($data['discount_price']) ? (float) $data['discount_price'] : null,
            'promo_start' => !empty($data['promo_start']) ? $data['promo_start'] : null,
            'promo_end' => !empty($data['promo_end']) ? $data['promo_end'] : null,
            'weight_gram' => (int) ($data['weight_gram'] ?? 500),
            'is_featured' => !empty($data['is_featured']) ? 1 : 0,
            'is_active' => !empty($data['is_active']) ? 1 : 0,
        ];

        if (!empty($data['main_image'])) {
            $sql .= ', main_image = :main_image';
            $params['main_image'] = $data['main_image'];
        }

        $sql .= ' WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function getImages(int $productId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM product_images WHERE product_id = :product_id ORDER BY sort_order ASC, id ASC');
        $stmt->execute(['product_id' => $productId]);
        return $stmt->fetchAll();
    }

    public function addImage(int $productId, string $imagePath, int $sortOrder = 0): int
    {
        $stmt = $this->db->prepare('INSERT INTO product_images (product_id, image_path, sort_order) VALUES (:product_id, :image_path, :sort_order)');
        $stmt->execute([
            'product_id' => $productId,
            'image_path' => $imagePath,
            'sort_order' => $sortOrder,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function findImage(int $imageId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM product_images WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $imageId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function deleteImage(int $imageId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM product_images WHERE id = :id');
        return $stmt->execute(['id' => $imageId]);
    }

    public function getFeatured(int $limit = 8): array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, c.name AS category_name, b.name AS brand_name,
                    (SELECT COALESCE(SUM(pv.stock), 0) FROM product_variants pv WHERE pv.product_id = p.id) AS total_stock,
                    (SELECT COALESCE(AVG(r.rating), 0) FROM reviews r WHERE r.product_id = p.id) AS avg_rating
             FROM products p
             INNER JOIN categories c ON p.category_id = c.id
             INNER JOIN brands b ON p.brand_id = b.id
             WHERE p.is_active = 1 AND p.is_featured = 1
             ORDER BY p.sold_count DESC, p.created_at DESC
             LIMIT :limit'
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getLatest(int $limit = 8): array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, c.name AS category_name, b.name AS brand_name,
                    (SELECT COALESCE(SUM(pv.stock), 0) FROM product_variants pv WHERE pv.product_id = p.id) AS total_stock,
                    (SELECT COALESCE(AVG(r.rating), 0) FROM reviews r WHERE r.product_id = p.id) AS avg_rating
             FROM products p
             INNER JOIN categories c ON p.category_id = c.id
             INNER JOIN brands b ON p.brand_id = b.id
             WHERE p.is_active = 1
             ORDER BY p.created_at DESC
             LIMIT :limit'
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function filterCatalog(array $filters, int $page = 1, int $perPage = 12): array
    {
        $where = ['p.is_active = 1'];
        $params = [];

        if (!empty($filters['q'])) {
            $keyword = '%' . trim((string) $filters['q']) . '%';
            $where[] = '(p.name LIKE :q1 OR p.description LIKE :q2 OR b.name LIKE :q3)';
            $params['q1'] = $keyword;
            $params['q2'] = $keyword;
            $params['q3'] = $keyword;
        }

        if (!empty($filters['kategori'])) {
            $where[] = 'c.slug = :kategori';
            $params['kategori'] = trim((string) $filters['kategori']);
        }

        if (!empty($filters['merek'])) {
            $where[] = 'b.slug = :merek';
            $params['merek'] = trim((string) $filters['merek']);
        }

        if (!empty($filters['spec_id'])) {
            $where[] = 'EXISTS (SELECT 1 FROM product_variants pv WHERE pv.product_id = p.id AND pv.size_id = :spec_id AND pv.stock > 0)';
            $params['spec_id'] = (int) $filters['spec_id'];
        }

        if (!empty($filters['color_id'])) {
            $where[] = 'EXISTS (SELECT 1 FROM product_variants pv WHERE pv.product_id = p.id AND pv.color_id = :color_id AND pv.stock > 0)';
            $params['color_id'] = (int) $filters['color_id'];
        }

        if (!empty($filters['min_price'])) {
            $where[] = 'COALESCE(p.discount_price, p.price) >= :min_price';
            $params['min_price'] = (float) $filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $where[] = 'COALESCE(p.discount_price, p.price) <= :max_price';
            $params['max_price'] = (float) $filters['max_price'];
        }

        if (!empty($filters['in_stock'])) {
            $where[] = '(SELECT COALESCE(SUM(pv.stock), 0) FROM product_variants pv WHERE pv.product_id = p.id) > 0';
        }

        $whereSql = implode(' AND ', $where);

        $countStmt = $this->db->prepare(
            "SELECT COUNT(*) FROM products p
             INNER JOIN categories c ON p.category_id = c.id
             INNER JOIN brands b ON p.brand_id = b.id
             WHERE {$whereSql}"
        );
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $orderBy = match ($filters['sort'] ?? 'terbaru') {
            'termurah' => 'COALESCE(p.discount_price, p.price) ASC',
            'termahal' => 'COALESCE(p.discount_price, p.price) DESC',
            'terlaris' => 'p.sold_count DESC',
            default => 'p.created_at DESC',
        };

        $offset = max(0, ($page - 1) * $perPage);
        $sql = "SELECT p.*, c.name AS category_name, b.name AS brand_name,
                       (SELECT COALESCE(SUM(pv.stock), 0) FROM product_variants pv WHERE pv.product_id = p.id) AS total_stock,
                       (SELECT COALESCE(AVG(r.rating), 0) FROM reviews r WHERE r.product_id = p.id) AS avg_rating
                FROM products p
                INNER JOIN categories c ON p.category_id = c.id
                INNER JOIN brands b ON p.brand_id = b.id
                WHERE {$whereSql}
                ORDER BY {$orderBy}
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue(':' . $key, $val);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(),
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage),
        ];
    }

    public function getRelated(int $categoryId, int $excludeProductId, int $limit = 4): array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, c.name AS category_name, b.name AS brand_name,
                    (SELECT COALESCE(SUM(pv.stock), 0) FROM product_variants pv WHERE pv.product_id = p.id) AS total_stock
             FROM products p
             INNER JOIN categories c ON p.category_id = c.id
             INNER JOIN brands b ON p.brand_id = b.id
             WHERE p.is_active = 1 AND p.category_id = :category_id AND p.id != :exclude_id
             ORDER BY p.sold_count DESC
             LIMIT :limit'
        );
        $stmt->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':exclude_id', $excludeProductId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function getEffectivePrice(array $product, float $additionalPrice = 0): float
    {
        $basePrice = (float) $product['price'];
        $discountPrice = !empty($product['discount_price']) ? (float) $product['discount_price'] : null;

        if ($discountPrice !== null && $discountPrice > 0 && $discountPrice < $basePrice) {
            $now = time();
            $startOk = empty($product['promo_start']) || strtotime((string) $product['promo_start']) <= $now;
            $endOk = empty($product['promo_end']) || strtotime((string) $product['promo_end']) >= $now;
            if ($startOk && $endOk) {
                $basePrice = $discountPrice;
            }
        }

        return $basePrice + $additionalPrice;
    }

    private function generateUniqueSlug(string $baseSlug): string
    {
        $slug = $baseSlug;
        $counter = 1;
        while (true) {
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM products WHERE slug = :slug');
            $stmt->execute(['slug' => $slug]);
            if ((int) $stmt->fetchColumn() === 0) {
                return $slug;
            }
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }
    }
}