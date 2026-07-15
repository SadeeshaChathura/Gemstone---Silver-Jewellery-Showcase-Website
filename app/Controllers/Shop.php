<?php

namespace App\Controllers;

use App\Models\ShopModel;

class Shop extends BaseController
{
    protected ShopModel $shopModel;

    public function __construct()
    {
        $this->shopModel = new ShopModel();
    }

    /**
     * Main shop page — renders the grid view with sidebar filter data.
     */
    public function index(): string
    {
        $data = [
            'categories'     => $this->shopModel->getActiveCategories(),
            'colors'         => $this->shopModel->getActiveColors(),
            'priceRange'     => $this->shopModel->getPriceRange(),
            'latestProducts' => $this->shopModel->getLatestProducts(3),
        ];

        return view('shop', $data);
    }

    /**
     * AJAX endpoint — GET request so no CSRF token needed.
     * All filter params come in via query string from JS.
     *
     * Params:
     *   search        string
     *   categories[]  int[]
     *   colors[]      string[]
     *   min_price     float
     *   max_price     float
     *   sort          string  (default | price_asc | price_desc | newest)
     *   page          int
     *   per_page      int     (default 18)
     */
    public function getProducts(): \CodeIgniter\HTTP\ResponseInterface
    {
        $request = $this->request;

        $search     = trim((string) ($request->getVar('search')     ?? ''));
        $categories = $request->getVar('categories') ?? [];
        $colors     = $request->getVar('colors')     ?? [];
        $minPrice   = $request->getVar('min_price')  ?? '';
        $maxPrice   = $request->getVar('max_price')  ?? '';
        $sort       = $request->getVar('sort')       ?? 'default';
        $page       = max(1, (int) ($request->getVar('page')     ?? 1));
        $perPage    = max(1, (int) ($request->getVar('per_page') ?? 10));

        // Normalize categories to array of ints
        if (!is_array($categories)) {
            $categories = array_values(array_filter(explode(',', (string) $categories)));
        }
        $categories = array_values(array_filter(array_map('intval', $categories)));

        // Normalize colors to array of strings
        if (!is_array($colors)) {
            $colors = array_values(array_filter(explode(',', (string) $colors)));
        }
        $colors = array_values(array_filter(array_map('trim', $colors)));

        $filters = [
            'search'     => $search,
            'categories' => $categories,
            'colors'     => $colors,
            'min_price'  => $minPrice,
            'max_price'  => $maxPrice,
            'sort'       => in_array($sort, ['default', 'price_asc', 'price_desc', 'newest']) ? $sort : 'default',
        ];

        try {
            $allProducts = $this->shopModel->getProducts($filters);
        } catch (\Exception $e) {
            log_message('error', '[Shop::getProducts] ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Could not load products. Please try again.',
            ]);
        }

        $total      = count($allProducts);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page       = min($page, $totalPages);
        $offset     = ($page - 1) * $perPage;
        $products   = array_slice($allProducts, $offset, $perPage);

        // Build absolute image URLs
        $baseUrl = rtrim(base_url(), '/') . '/';
        foreach ($products as &$product) {
            $product['image_url'] = !empty($product['image_path'])
                ? $baseUrl . ltrim($product['image_path'], '/')
                : $baseUrl . 'assets/images/products/placeholder.jpg';

            $product['price_formatted'] = '$' . number_format((float) $product['price'], 2);
        }
        unset($product);

        return $this->response->setJSON([
            'success'     => true,
            'products'    => $products,
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => $totalPages,
            'from'        => $total > 0 ? $offset + 1 : 0,
            'to'          => min($offset + $perPage, $total),
        ]);
    }

    public function getProductDetail($id = null): \CodeIgniter\HTTP\ResponseInterface
    {
        $id = (int) $id;
        if ($id <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid product ID.',
            ]);
        }

        try {
            $product = $this->shopModel->getProductById($id);
        } catch (\Exception $e) {
            log_message('error', '[Shop::getProductDetail] ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Could not load product details. Please try again.',
            ]);
        }

        if (empty($product)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Product not found.',
            ]);
        }

        $baseUrl = rtrim(base_url(), '/') . '/';
        $product['images'] = array_map(function ($image) use ($baseUrl) {
            return [
                'url' => !empty($image['image_path'])
                    ? $baseUrl . ltrim($image['image_path'], '/')
                    : $baseUrl . 'assets/images/products/placeholder.jpg',
                'alt' => $image['alt'] ?? '',
            ];
        }, $product['images'] ?? []);

        if (empty($product['images'])) {
            $product['images'][] = [
                'url' => $baseUrl . 'assets/images/products/placeholder.jpg',
                'alt' => $product['name'] ?? 'Product image',
            ];
        }

        $product['price_formatted'] = '$' . number_format((float) $product['price'], 2);
        $product['insertdatetime_formatted'] = date('F j, Y', strtotime($product['insertdatetime'] ?? 'now'));
        $product['status_label'] = $product['status'] == 1 ? 'In Stock' : 'Unavailable';

        return $this->response->setJSON([
            'success' => true,
            'product' => $product,
        ]);
    }

    public function productDetail($id = null): string
    {
        $id = (int) $id;
        if ($id <= 0) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        try {
            $product = $this->shopModel->getProductById($id);
        } catch (\Exception $e) {
            log_message('error', '[Shop::productDetail] ' . $e->getMessage());
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if (empty($product)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $baseUrl = rtrim(base_url(), '/') . '/';
        $product['images'] = array_map(function ($image) use ($baseUrl) {
            return [
                'url' => !empty($image['image_path'])
                    ? $baseUrl . ltrim($image['image_path'], '/')
                    : $baseUrl . 'assets/images/products/placeholder.jpg',
                'alt' => $image['alt'] ?? '',
            ];
        }, $product['images'] ?? []);

        if (empty($product['images'])) {
            $product['images'][] = [
                'url' => $baseUrl . 'assets/images/products/placeholder.jpg',
                'alt' => $product['name'] ?? 'Product image',
            ];
        }

        $product['price_formatted'] = '£' . number_format((float) $product['price'], 2);
        $product['insertdatetime_formatted'] = date('F j, Y', strtotime($product['insertdatetime'] ?? 'now'));
        $product['status_label'] = $product['status'] == 1 ? 'In Stock' : 'Unavailable';

        $data = [
            'product' => $product,
        ];

        return view('product_details', $data);
    }
    

}