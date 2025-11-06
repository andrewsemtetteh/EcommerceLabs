<?php

require_once '../settings/db_class.php';

/**
 * Product class for managing products
 */
class Product extends db_connection
{
    private $product_id;
    private $product_cat;
    private $product_brand;
    private $product_title;
    private $product_price;
    private $product_desc;
    private $product_image;
    private $product_keywords;

    public function __construct()
    {
        parent::db_connect();
    }

    /**
     * Add a new product
     * @param array $data
     * @return array
     */
    public function add($data)
    {
        $product_cat = isset($data['product_cat']) ? $data['product_cat'] : null;
        $product_brand = isset($data['product_brand']) ? $data['product_brand'] : null;
        $product_title = isset($data['product_title']) ? trim($data['product_title']) : '';
        $product_price = isset($data['product_price']) ? $data['product_price'] : null;
        $product_desc = isset($data['product_desc']) ? trim($data['product_desc']) : null;
        $product_image = isset($data['product_image']) ? $data['product_image'] : null;
        $product_keywords = isset($data['product_keywords']) ? trim($data['product_keywords']) : null;

        // Validate required fields
        if (empty($product_title)) {
            return array(
                'success' => false,
                'message' => 'Product title is required'
            );
        }

        if (!is_numeric($product_cat) || $product_cat <= 0) {
            return array(
                'success' => false,
                'message' => 'Valid category is required'
            );
        }

        if (!is_numeric($product_brand) || $product_brand <= 0) {
            return array(
                'success' => false,
                'message' => 'Valid brand is required'
            );
        }

        if (!is_numeric($product_price) || $product_price < 0) {
            return array(
                'success' => false,
                'message' => 'Valid price is required'
            );
        }

        // Check if category exists
        $check_cat_sql = "SELECT cat_id FROM categories WHERE cat_id = ?";
        $stmt = $this->db->prepare($check_cat_sql);
        $stmt->bind_param("i", $product_cat);
        $stmt->execute();
        $cat_result = $stmt->get_result();
        
        if ($cat_result->num_rows == 0) {
            return array(
                'success' => false,
                'message' => 'Category not found'
            );
        }

        // Check if brand exists
        $check_brand_sql = "SELECT brand_id FROM brands WHERE brand_id = ?";
        $stmt = $this->db->prepare($check_brand_sql);
        $stmt->bind_param("i", $product_brand);
        $stmt->execute();
        $brand_result = $stmt->get_result();
        
        if ($brand_result->num_rows == 0) {
            return array(
                'success' => false,
                'message' => 'Brand not found'
            );
        }

        // Insert new product
        $sql = "INSERT INTO products (product_cat, product_brand, product_title, product_price, product_desc, product_image, product_keywords) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("iisdsss", $product_cat, $product_brand, $product_title, $product_price, $product_desc, $product_image, $product_keywords);
        
        if ($stmt->execute()) {
            return array(
                'success' => true,
                'message' => 'Product added successfully',
                'product_id' => $this->db->insert_id
            );
        } else {
            return array(
                'success' => false,
                'message' => 'Failed to add product'
            );
        }
    }

    /**
     * Get all products organized by category and brand
     * @return array
     */
    public function get_all()
    {
        $sql = "SELECT p.product_id, p.product_cat, p.product_brand, p.product_title, 
                       p.product_price, p.product_desc, p.product_image, p.product_keywords,
                       c.cat_name, b.brand_name
                FROM products p
                LEFT JOIN categories c ON p.product_cat = c.cat_id
                LEFT JOIN brands b ON p.product_brand = b.brand_id
                ORDER BY c.cat_name ASC, b.brand_name ASC, p.product_title ASC";
        $result = $this->db_fetch_all($sql);
        
        if ($result === false) {
            return array(
                'success' => false,
                'message' => 'Failed to fetch products'
            );
        }
        
        return array(
            'success' => true,
            'data' => $result
        );
    }

    /**
     * View all products (with optional pagination)
     * @param int $page Page number (default: 1)
     * @param int $per_page Items per page (default: 10)
     * @return array
     */
    public function view_all_products($page = 1, $per_page = 10)
    {
        $offset = ($page - 1) * $per_page;
        
        // Get total count
        $count_sql = "SELECT COUNT(*) as total FROM products";
        $count_result = $this->db_fetch_one($count_sql);
        $total = $count_result['total'];
        
        // Get products with pagination
        $sql = "SELECT p.product_id, p.product_cat, p.product_brand, p.product_title, 
                       p.product_price, p.product_desc, p.product_image, p.product_keywords,
                       c.cat_name, b.brand_name
                FROM products p
                LEFT JOIN categories c ON p.product_cat = c.cat_id
                LEFT JOIN brands b ON p.product_brand = b.brand_id
                ORDER BY p.product_title ASC
                LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ii", $per_page, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $products = array();
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        
        return array(
            'success' => true,
            'data' => $products,
            'total' => $total,
            'page' => $page,
            'per_page' => $per_page,
            'total_pages' => ceil($total / $per_page)
        );
    }

    /**
     * Search products by title/name and keywords
     * @param string $query Search query
     * @param int $page Page number (default: 1)
     * @param int $per_page Items per page (default: 10)
     * @return array
     */
    public function search_products($query, $page = 1, $per_page = 10)
    {
        $offset = ($page - 1) * $per_page;
        $search_term = '%' . trim($query) . '%';
        
        // Get total count
        $count_sql = "SELECT COUNT(*) as total 
                      FROM products p
                      WHERE p.product_title LIKE ? OR p.product_keywords LIKE ?";
        $stmt = $this->db->prepare($count_sql);
        $stmt->bind_param("ss", $search_term, $search_term);
        $stmt->execute();
        $count_result = $stmt->get_result()->fetch_assoc();
        $total = $count_result['total'];
        
        // Search products
        $sql = "SELECT p.product_id, p.product_cat, p.product_brand, p.product_title, 
                       p.product_price, p.product_desc, p.product_image, p.product_keywords,
                       c.cat_name, b.brand_name
                FROM products p
                LEFT JOIN categories c ON p.product_cat = c.cat_id
                LEFT JOIN brands b ON p.product_brand = b.brand_id
                WHERE p.product_title LIKE ? OR p.product_keywords LIKE ?
                ORDER BY p.product_title ASC
                LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ssii", $search_term, $search_term, $per_page, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $products = array();
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        
        return array(
            'success' => true,
            'data' => $products,
            'total' => $total,
            'page' => $page,
            'per_page' => $per_page,
            'total_pages' => ceil($total / $per_page),
            'query' => $query
        );
    }

    /**
     * Filter products by category
     * @param int $cat_id Category ID
     * @param int $page Page number (default: 1)
     * @param int $per_page Items per page (default: 10)
     * @return array
     */
    public function filter_products_by_category($cat_id, $page = 1, $per_page = 10)
    {
        $offset = ($page - 1) * $per_page;
        
        // Get total count
        $count_sql = "SELECT COUNT(*) as total 
                      FROM products p
                      WHERE p.product_cat = ?";
        $stmt = $this->db->prepare($count_sql);
        $stmt->bind_param("i", $cat_id);
        $stmt->execute();
        $count_result = $stmt->get_result()->fetch_assoc();
        $total = $count_result['total'];
        
        // Get products
        $sql = "SELECT p.product_id, p.product_cat, p.product_brand, p.product_title, 
                       p.product_price, p.product_desc, p.product_image, p.product_keywords,
                       c.cat_name, b.brand_name
                FROM products p
                LEFT JOIN categories c ON p.product_cat = c.cat_id
                LEFT JOIN brands b ON p.product_brand = b.brand_id
                WHERE p.product_cat = ?
                ORDER BY p.product_title ASC
                LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("iii", $cat_id, $per_page, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $products = array();
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        
        return array(
            'success' => true,
            'data' => $products,
            'total' => $total,
            'page' => $page,
            'per_page' => $per_page,
            'total_pages' => ceil($total / $per_page),
            'cat_id' => $cat_id
        );
    }

    /**
     * Filter products by brand
     * @param int $brand_id Brand ID
     * @param int $page Page number (default: 1)
     * @param int $per_page Items per page (default: 10)
     * @return array
     */
    public function filter_products_by_brand($brand_id, $page = 1, $per_page = 10)
    {
        $offset = ($page - 1) * $per_page;
        
        // Get total count
        $count_sql = "SELECT COUNT(*) as total 
                      FROM products p
                      WHERE p.product_brand = ?";
        $stmt = $this->db->prepare($count_sql);
        $stmt->bind_param("i", $brand_id);
        $stmt->execute();
        $count_result = $stmt->get_result()->fetch_assoc();
        $total = $count_result['total'];
        
        // Get products
        $sql = "SELECT p.product_id, p.product_cat, p.product_brand, p.product_title, 
                       p.product_price, p.product_desc, p.product_image, p.product_keywords,
                       c.cat_name, b.brand_name
                FROM products p
                LEFT JOIN categories c ON p.product_cat = c.cat_id
                LEFT JOIN brands b ON p.product_brand = b.brand_id
                WHERE p.product_brand = ?
                ORDER BY p.product_title ASC
                LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("iii", $brand_id, $per_page, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $products = array();
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        
        return array(
            'success' => true,
            'data' => $products,
            'total' => $total,
            'page' => $page,
            'per_page' => $per_page,
            'total_pages' => ceil($total / $per_page),
            'brand_id' => $brand_id
        );
    }

    /**
     * View single product details
     * @param int $id Product ID
     * @return array
     */
    public function view_single_product($id)
    {
        return $this->get_by_id($id);
    }

    /**
     * Composite search with multiple filters
     * @param array $filters Array of filters (query, cat_id, brand_id, max_price)
     * @param int $page Page number (default: 1)
     * @param int $per_page Items per page (default: 10)
     * @return array
     */
    public function composite_search($filters, $page = 1, $per_page = 10)
    {
        $offset = ($page - 1) * $per_page;
        
        // Build WHERE clause
        $where_conditions = array();
        $params = array();
        $param_types = "";
        
        if (isset($filters['query']) && !empty($filters['query'])) {
            $search_term = '%' . trim($filters['query']) . '%';
            $where_conditions[] = "(p.product_title LIKE ? OR p.product_keywords LIKE ?)";
            $params[] = $search_term;
            $params[] = $search_term;
            $param_types .= "ss";
        }
        
        if (isset($filters['cat_id']) && is_numeric($filters['cat_id']) && $filters['cat_id'] > 0) {
            $where_conditions[] = "p.product_cat = ?";
            $params[] = $filters['cat_id'];
            $param_types .= "i";
        }
        
        if (isset($filters['brand_id']) && is_numeric($filters['brand_id']) && $filters['brand_id'] > 0) {
            $where_conditions[] = "p.product_brand = ?";
            $params[] = $filters['brand_id'];
            $param_types .= "i";
        }
        
        if (isset($filters['max_price']) && is_numeric($filters['max_price']) && $filters['max_price'] > 0) {
            $where_conditions[] = "p.product_price <= ?";
            $params[] = $filters['max_price'];
            $param_types .= "d";
        }
        
        $where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";
        
        // Get total count
        $count_sql = "SELECT COUNT(*) as total 
                      FROM products p $where_clause";
        if (!empty($params)) {
            $stmt = $this->db->prepare($count_sql);
            $stmt->bind_param($param_types, ...$params);
            $stmt->execute();
            $count_result = $stmt->get_result()->fetch_assoc();
            $total = $count_result['total'];
        } else {
            $count_result = $this->db_fetch_one($count_sql);
            $total = $count_result ? $count_result['total'] : 0;
        }
        
        // Get products
        $sql = "SELECT p.product_id, p.product_cat, p.product_brand, p.product_title, 
                       p.product_price, p.product_desc, p.product_image, p.product_keywords,
                       c.cat_name, b.brand_name
                FROM products p
                LEFT JOIN categories c ON p.product_cat = c.cat_id
                LEFT JOIN brands b ON p.product_brand = b.brand_id
                $where_clause
                ORDER BY p.product_title ASC
                LIMIT ? OFFSET ?";
        
        // Always use prepared statement for pagination
        if (!empty($params)) {
            // Add pagination params to existing params
            $params[] = $per_page;
            $params[] = $offset;
            $param_types .= "ii";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param($param_types, ...$params);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            // No filters, just pagination
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("ii", $per_page, $offset);
            $stmt->execute();
            $result = $stmt->get_result();
        }
        
        $products = array();
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        
        return array(
            'success' => true,
            'data' => $products,
            'total' => $total,
            'page' => $page,
            'per_page' => $per_page,
            'total_pages' => ceil($total / $per_page),
            'filters' => $filters
        );
    }

    /**
     * Get a single product by ID
     * @param int $product_id
     * @return array
     */
    public function get_by_id($product_id)
    {
        $sql = "SELECT p.product_id, p.product_cat, p.product_brand, p.product_title, 
                       p.product_price, p.product_desc, p.product_image, p.product_keywords,
                       c.cat_name, b.brand_name
                FROM products p
                LEFT JOIN categories c ON p.product_cat = c.cat_id
                LEFT JOIN brands b ON p.product_brand = b.brand_id
                WHERE p.product_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        
        if ($result) {
            return array(
                'success' => true,
                'data' => $result
            );
        } else {
            return array(
                'success' => false,
                'message' => 'Product not found'
            );
        }
    }

    /**
     * Update a product
     * @param array $data
     * @return array
     */
    public function update($data)
    {
        $product_id = isset($data['product_id']) ? $data['product_id'] : null;
        $product_cat = isset($data['product_cat']) ? $data['product_cat'] : null;
        $product_brand = isset($data['product_brand']) ? $data['product_brand'] : null;
        $product_title = isset($data['product_title']) ? trim($data['product_title']) : '';
        $product_price = isset($data['product_price']) ? $data['product_price'] : null;
        $product_desc = isset($data['product_desc']) ? trim($data['product_desc']) : null;
        $product_image = isset($data['product_image']) ? $data['product_image'] : null;
        $product_keywords = isset($data['product_keywords']) ? trim($data['product_keywords']) : null;

        // Validate required fields
        if (!is_numeric($product_id) || $product_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid product ID'
            );
        }

        // Check if product exists
        $check_sql = "SELECT product_id FROM products WHERE product_id = ?";
        $stmt = $this->db->prepare($check_sql);
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 0) {
            return array(
                'success' => false,
                'message' => 'Product not found'
            );
        }

        if (empty($product_title)) {
            return array(
                'success' => false,
                'message' => 'Product title is required'
            );
        }

        if (!is_numeric($product_cat) || $product_cat <= 0) {
            return array(
                'success' => false,
                'message' => 'Valid category is required'
            );
        }

        if (!is_numeric($product_brand) || $product_brand <= 0) {
            return array(
                'success' => false,
                'message' => 'Valid brand is required'
            );
        }

        if (!is_numeric($product_price) || $product_price < 0) {
            return array(
                'success' => false,
                'message' => 'Valid price is required'
            );
        }

        // Check if category exists
        $check_cat_sql = "SELECT cat_id FROM categories WHERE cat_id = ?";
        $stmt = $this->db->prepare($check_cat_sql);
        $stmt->bind_param("i", $product_cat);
        $stmt->execute();
        $cat_result = $stmt->get_result();
        
        if ($cat_result->num_rows == 0) {
            return array(
                'success' => false,
                'message' => 'Category not found'
            );
        }

        // Check if brand exists
        $check_brand_sql = "SELECT brand_id FROM brands WHERE brand_id = ?";
        $stmt = $this->db->prepare($check_brand_sql);
        $stmt->bind_param("i", $product_brand);
        $stmt->execute();
        $brand_result = $stmt->get_result();
        
        if ($brand_result->num_rows == 0) {
            return array(
                'success' => false,
                'message' => 'Brand not found'
            );
        }

        // If image is not being updated, keep the existing one
        if ($product_image === null || $product_image === '') {
            $get_current_sql = "SELECT product_image FROM products WHERE product_id = ?";
            $stmt = $this->db->prepare($get_current_sql);
            $stmt->bind_param("i", $product_id);
            $stmt->execute();
            $current_result = $stmt->get_result()->fetch_assoc();
            $product_image = $current_result['product_image'];
        }

        // Update product
        $sql = "UPDATE products SET product_cat = ?, product_brand = ?, product_title = ?, 
                       product_price = ?, product_desc = ?, product_image = ?, product_keywords = ? 
                WHERE product_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("iisdsssi", $product_cat, $product_brand, $product_title, $product_price, $product_desc, $product_image, $product_keywords, $product_id);
        
        if ($stmt->execute()) {
            return array(
                'success' => true,
                'message' => 'Product updated successfully'
            );
        } else {
            return array(
                'success' => false,
                'message' => 'Failed to update product'
            );
        }
    }
}
?>

