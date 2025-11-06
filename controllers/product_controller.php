<?php

require_once '../classes/product_class.php';

/**
 * Product Controller
 */
class ProductController
{
    private $product;

    public function __construct()
    {
        $this->product = new Product();
    }

    /**
     * Add a new product
     * @param array $kwargs
     * @return array
     */
    public function add_product_ctr($kwargs)
    {
        // Validate and sanitize input
        $data = array(
            'product_cat' => isset($kwargs['product_cat']) ? intval($kwargs['product_cat']) : null,
            'product_brand' => isset($kwargs['product_brand']) ? intval($kwargs['product_brand']) : null,
            'product_title' => isset($kwargs['product_title']) ? trim($kwargs['product_title']) : '',
            'product_price' => isset($kwargs['product_price']) ? floatval($kwargs['product_price']) : null,
            'product_desc' => isset($kwargs['product_desc']) ? trim($kwargs['product_desc']) : null,
            'product_image' => isset($kwargs['product_image']) ? $kwargs['product_image'] : null,
            'product_keywords' => isset($kwargs['product_keywords']) ? trim($kwargs['product_keywords']) : null
        );

        // Additional validation
        if (empty($data['product_title'])) {
            return array(
                'success' => false,
                'message' => 'Product title is required'
            );
        }

        if (strlen($data['product_title']) > 200) {
            return array(
                'success' => false,
                'message' => 'Product title must be less than 200 characters'
            );
        }

        if ($data['product_desc'] && strlen($data['product_desc']) > 500) {
            return array(
                'success' => false,
                'message' => 'Product description must be less than 500 characters'
            );
        }

        if ($data['product_keywords'] && strlen($data['product_keywords']) > 100) {
            return array(
                'success' => false,
                'message' => 'Product keywords must be less than 100 characters'
            );
        }

        return $this->product->add($data);
    }

    /**
     * Get all products
     * @return array
     */
    public function get_products_ctr()
    {
        return $this->product->get_all();
    }

    /**
     * Get product by ID
     * @param int $product_id
     * @return array
     */
    public function get_product_ctr($product_id)
    {
        if (!is_numeric($product_id) || $product_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid product ID'
            );
        }

        return $this->product->get_by_id($product_id);
    }

    /**
     * Update a product
     * @param array $kwargs
     * @return array
     */
    public function update_product_ctr($kwargs)
    {
        $product_id = isset($kwargs['product_id']) ? intval($kwargs['product_id']) : null;

        if (!is_numeric($product_id) || $product_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid product ID'
            );
        }

        // Validate and sanitize input
        $data = array(
            'product_id' => $product_id,
            'product_cat' => isset($kwargs['product_cat']) ? intval($kwargs['product_cat']) : null,
            'product_brand' => isset($kwargs['product_brand']) ? intval($kwargs['product_brand']) : null,
            'product_title' => isset($kwargs['product_title']) ? trim($kwargs['product_title']) : '',
            'product_price' => isset($kwargs['product_price']) ? floatval($kwargs['product_price']) : null,
            'product_desc' => isset($kwargs['product_desc']) ? trim($kwargs['product_desc']) : null,
            'product_image' => isset($kwargs['product_image']) ? $kwargs['product_image'] : null,
            'product_keywords' => isset($kwargs['product_keywords']) ? trim($kwargs['product_keywords']) : null
        );

        // Additional validation
        if (empty($data['product_title'])) {
            return array(
                'success' => false,
                'message' => 'Product title is required'
            );
        }

        if (strlen($data['product_title']) > 200) {
            return array(
                'success' => false,
                'message' => 'Product title must be less than 200 characters'
            );
        }

        if ($data['product_desc'] && strlen($data['product_desc']) > 500) {
            return array(
                'success' => false,
                'message' => 'Product description must be less than 500 characters'
            );
        }

        if ($data['product_keywords'] && strlen($data['product_keywords']) > 100) {
            return array(
                'success' => false,
                'message' => 'Product keywords must be less than 100 characters'
            );
        }

        return $this->product->update($data);
    }

    /**
     * View all products with pagination
     * @param array $kwargs
     * @return array
     */
    public function view_all_products_ctr($kwargs)
    {
        $page = isset($kwargs['page']) ? intval($kwargs['page']) : 1;
        $per_page = isset($kwargs['per_page']) ? intval($kwargs['per_page']) : 10;
        
        if ($page < 1) $page = 1;
        if ($per_page < 1) $per_page = 10;
        
        return $this->product->view_all_products($page, $per_page);
    }

    /**
     * Search products
     * @param array $kwargs
     * @return array
     */
    public function search_products_ctr($kwargs)
    {
        $query = isset($kwargs['query']) ? trim($kwargs['query']) : '';
        $page = isset($kwargs['page']) ? intval($kwargs['page']) : 1;
        $per_page = isset($kwargs['per_page']) ? intval($kwargs['per_page']) : 10;
        
        if (empty($query)) {
            return array(
                'success' => false,
                'message' => 'Search query is required'
            );
        }
        
        if ($page < 1) $page = 1;
        if ($per_page < 1) $per_page = 10;
        
        return $this->product->search_products($query, $page, $per_page);
    }

    /**
     * Filter products by category
     * @param array $kwargs
     * @return array
     */
    public function filter_products_by_category_ctr($kwargs)
    {
        $cat_id = isset($kwargs['cat_id']) ? intval($kwargs['cat_id']) : 0;
        $page = isset($kwargs['page']) ? intval($kwargs['page']) : 1;
        $per_page = isset($kwargs['per_page']) ? intval($kwargs['per_page']) : 10;
        
        if ($cat_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Valid category ID is required'
            );
        }
        
        if ($page < 1) $page = 1;
        if ($per_page < 1) $per_page = 10;
        
        return $this->product->filter_products_by_category($cat_id, $page, $per_page);
    }

    /**
     * Filter products by brand
     * @param array $kwargs
     * @return array
     */
    public function filter_products_by_brand_ctr($kwargs)
    {
        $brand_id = isset($kwargs['brand_id']) ? intval($kwargs['brand_id']) : 0;
        $page = isset($kwargs['page']) ? intval($kwargs['page']) : 1;
        $per_page = isset($kwargs['per_page']) ? intval($kwargs['per_page']) : 10;
        
        if ($brand_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Valid brand ID is required'
            );
        }
        
        if ($page < 1) $page = 1;
        if ($per_page < 1) $per_page = 10;
        
        return $this->product->filter_products_by_brand($brand_id, $page, $per_page);
    }

    /**
     * View single product
     * @param int $product_id
     * @return array
     */
    public function view_single_product_ctr($product_id)
    {
        if (!is_numeric($product_id) || $product_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid product ID'
            );
        }

        return $this->product->view_single_product($product_id);
    }

    /**
     * Composite search with multiple filters
     * @param array $kwargs
     * @return array
     */
    public function composite_search_ctr($kwargs)
    {
        $filters = array();
        
        if (isset($kwargs['query']) && !empty(trim($kwargs['query']))) {
            $filters['query'] = trim($kwargs['query']);
        }
        
        if (isset($kwargs['cat_id']) && is_numeric($kwargs['cat_id']) && $kwargs['cat_id'] > 0) {
            $filters['cat_id'] = intval($kwargs['cat_id']);
        }
        
        if (isset($kwargs['brand_id']) && is_numeric($kwargs['brand_id']) && $kwargs['brand_id'] > 0) {
            $filters['brand_id'] = intval($kwargs['brand_id']);
        }
        
        if (isset($kwargs['max_price']) && is_numeric($kwargs['max_price']) && $kwargs['max_price'] > 0) {
            $filters['max_price'] = floatval($kwargs['max_price']);
        }
        
        $page = isset($kwargs['page']) ? intval($kwargs['page']) : 1;
        $per_page = isset($kwargs['per_page']) ? intval($kwargs['per_page']) : 10;
        
        if ($page < 1) $page = 1;
        if ($per_page < 1) $per_page = 10;
        
        return $this->product->composite_search($filters, $page, $per_page);
    }
}
?>

