<?php

namespace App\Models;

use CodeIgniter\Model;

class ShopModel extends Model
{
    protected $table      = 'tbl_product';
    protected $primaryKey = 'idtbl_product';

    /**
     * Get all products with filters
     */
    public function getProducts(array $filters = []): array
    {
        $db = \Config\Database::connect();

        $builder = $db->table('tbl_product p')
            ->select('
                p.idtbl_product,
                p.name,
                p.price,
                p.discount,
                p.color,
                p.weight,
                p.species,
                p.variety,
                p.description,
                p.certificate,
                p.stock_status,
                p.status,
                p.insertdatetime,
                p.tbl_category_idtbl_category,
                c.category_name,
                (SELECT pi2.image_path
                 FROM tbl_product_images pi2
                 WHERE pi2.tbl_product_idtbl_product = p.idtbl_product
                   AND pi2.status = 1
                 ORDER BY pi2.idtbl_product_images ASC
                 LIMIT 1) AS image_path
            ')
            ->join('tbl_category c', 'c.idtbl_category = p.tbl_category_idtbl_category', 'left')
            ->where('p.status', 1);

        // Search
        if (!empty($filters['search'])) {
            $search = $db->escapeLikeString($filters['search']);
            $builder->groupStart()
                ->like('p.name', $search)
                ->orLike('p.description', $search)
                ->orLike('p.color', $search)
                ->orLike('c.category_name', $search)
                ->groupEnd();
        }

        // Category filter
        if (!empty($filters['categories'])) {
            $builder->whereIn('p.tbl_category_idtbl_category', $filters['categories']);
        }

        // Color filter
        if (!empty($filters['colors'])) {
            $builder->whereIn('p.color', $filters['colors']);
        }

        // Price filter
        if ($filters['min_price'] !== '') {
            $builder->where('p.price >=', (float)$filters['min_price']);
        }
        if ($filters['max_price'] !== '') {
            $builder->where('p.price <=', (float)$filters['max_price']);
        }

        // Sorting
        switch ($filters['sort'] ?? 'default') {
            case 'price_asc':
                $builder->orderBy('p.price', 'ASC');
                break;
            case 'price_desc':
                $builder->orderBy('p.price', 'DESC');
                break;
            case 'newest':
                $builder->orderBy('p.insertdatetime', 'DESC');
                break;
            default:
                $builder->orderBy('p.idtbl_product', 'DESC');
        }

        $products = $builder->get()->getResultArray();

        // ✅ ADD DISCOUNT CALCULATION HERE
        foreach ($products as &$product) {
            $price = (float)$product['price'];
            $discount = (float)($product['discount'] ?? 0);

            $product['final_price'] = $discount > 0
                ? $price - ($price * $discount / 100)
                : $price;

            $product['discount'] = $discount;
        }

        return $products;
    }

    /**
     * Get single product
     */
    public function getProductById(int $id): ?array
    {
        $db = \Config\Database::connect();

        $product = $db->table('tbl_product p')
            ->select('
                p.idtbl_product,
                p.name,
                p.price,
                p.discount,
                p.color,
                p.weight,
                p.shape,
                p.cut,
                p.measurements,
                p.species,
                p.variety,
                p.comment,
                p.description,
                p.certificate,
                p.status,
                p.stock_status,
                p.insertdatetime,
                p.tbl_user_idtbl_user,
                p.tbl_category_idtbl_category,
                c.category_name
            ')
            ->join('tbl_category c', 'c.idtbl_category = p.tbl_category_idtbl_category', 'left')
            ->where('p.idtbl_product', $id)
            ->where('p.status', 1)
            ->get()
            ->getRowArray();

        if (empty($product)) {
            return null;
        }

        // Images
        $images = $db->table('tbl_product_images')
            ->select('image_path')
            ->where('tbl_product_idtbl_product', $id)
            ->where('status', 1)
            ->orderBy('idtbl_product_images', 'ASC')
            ->get()
            ->getResultArray();

        $product['images'] = $images;

        // ✅ DISCOUNT CALCULATION
        $price = (float)$product['price'];
        $discount = (float)($product['discount'] ?? 0);

        $product['final_price'] = $discount > 0
            ? $price - ($price * $discount / 100)
            : $price;

        $product['discount'] = $discount;

        return $product;
    }

    /**
     * Categories
     */
    public function getActiveCategories(): array
    {
        $db = \Config\Database::connect();

        return $db->table('tbl_category c')
            ->select('c.idtbl_category, c.category_name')
            ->join('tbl_product p', 'p.tbl_category_idtbl_category = c.idtbl_category AND p.status = 1', 'inner')
            ->groupBy('c.idtbl_category, c.category_name')
            ->orderBy('c.category_name', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Colors
     */
    public function getActiveColors(): array
    {
        $db = \Config\Database::connect();

        return $db->table('tbl_product')
            ->select('color')
            ->distinct()
            ->where('color IS NOT NULL', null, false)
            ->where('status', 1)
            ->where('color !=', '')
            ->orderBy('color', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Price range
     */
    public function getPriceRange(): array
    {
        $db = \Config\Database::connect();

        $row = $db->table('tbl_product')
            ->selectMin('price', 'min_price')
            ->selectMax('price', 'max_price')
            ->where('status', 1)
            ->get()
            ->getRowArray();

        return [
            'min' => (float)($row['min_price'] ?? 0),
            'max' => (float)($row['max_price'] ?? 1000),
        ];
    }

    /**
     * Latest products
     */
    public function getLatestProducts(int $limit = 3): array
    {
        $db = \Config\Database::connect();

        $products = $db->table('tbl_product p')
            ->select('
                p.idtbl_product,
                p.name,
                p.price,
                p.discount,
                (SELECT pi2.image_path
                 FROM tbl_product_images pi2
                 WHERE pi2.tbl_product_idtbl_product = p.idtbl_product
                   AND pi2.status = 1
                 ORDER BY pi2.idtbl_product_images ASC
                 LIMIT 1) AS image_path
            ')
            ->where('p.status', 1)
            ->orderBy('p.insertdatetime', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();

        // ✅ APPLY DISCOUNT
        foreach ($products as &$product) {
            $price = (float)$product['price'];
            $discount = (float)($product['discount'] ?? 0);

            $product['final_price'] = $discount > 0
                ? $price - ($price * $discount / 100)
                : $price;

            $product['discount'] = $discount;
        }

        return $products;
    }
}