<?php

require_once '../settings/db_class.php';

/**
 * Cart class for managing shopping cart
 * Supports both logged-in users (c_id) and guest users (ip_add)
 */
class Cart extends db_connection
{
    public function __construct()
    {
        parent::db_connect();
    }

    /**
     * Get user's IP address
     * @return string
     */
    private function get_ip_address()
    {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            return $_SERVER['REMOTE_ADDR'];
        }
    }

    /**
     * Add a product to cart
     * If product already exists, increment quantity instead of duplicating
     * @param int $product_id
     * @param int $customer_id (null for guests)
     * @param int $quantity
     * @return array
     */
    public function add_to_cart($product_id, $customer_id = null, $quantity = 1)
    {
        // Validate product_id
        if (!is_numeric($product_id) || $product_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid product ID'
            );
        }

        // Validate quantity
        if (!is_numeric($quantity) || $quantity <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid quantity'
            );
        }

        // Check if product exists
        $check_product = "SELECT product_id, product_price FROM products WHERE product_id = ?";
        $stmt = $this->db->prepare($check_product);
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $product_result = $stmt->get_result()->fetch_assoc();
        
        if (!$product_result) {
            return array(
                'success' => false,
                'message' => 'Product not found'
            );
        }

        $ip_add = $this->get_ip_address();

        // Check if product already exists in cart
        if ($customer_id) {
            // Logged-in user
            $check_sql = "SELECT p_id, qty FROM cart WHERE p_id = ? AND c_id = ?";
            $stmt = $this->db->prepare($check_sql);
            $stmt->bind_param("ii", $product_id, $customer_id);
        } else {
            // Guest user
            $check_sql = "SELECT p_id, qty FROM cart WHERE p_id = ? AND ip_add = ? AND c_id IS NULL";
            $stmt = $this->db->prepare($check_sql);
            $stmt->bind_param("is", $product_id, $ip_add);
        }
        
        $stmt->execute();
        $existing = $stmt->get_result()->fetch_assoc();

        if ($existing) {
            // Product exists, update quantity
            $new_quantity = $existing['qty'] + $quantity;
            if ($customer_id) {
                $update_sql = "UPDATE cart SET qty = ? WHERE p_id = ? AND c_id = ?";
                $stmt = $this->db->prepare($update_sql);
                $stmt->bind_param("iii", $new_quantity, $product_id, $customer_id);
            } else {
                $update_sql = "UPDATE cart SET qty = ? WHERE p_id = ? AND ip_add = ? AND c_id IS NULL";
                $stmt = $this->db->prepare($update_sql);
                $stmt->bind_param("iis", $new_quantity, $product_id, $ip_add);
            }
            
            if ($stmt->execute()) {
                return array(
                    'success' => true,
                    'message' => 'Cart updated successfully',
                    'action' => 'updated'
                );
            } else {
                return array(
                    'success' => false,
                    'message' => 'Failed to update cart'
                );
            }
        } else {
            // Product doesn't exist, insert new
            if ($customer_id) {
                $insert_sql = "INSERT INTO cart (p_id, ip_add, c_id, qty) VALUES (?, ?, ?, ?)";
                $stmt = $this->db->prepare($insert_sql);
                $stmt->bind_param("isii", $product_id, $ip_add, $customer_id, $quantity);
            } else {
                $insert_sql = "INSERT INTO cart (p_id, ip_add, qty) VALUES (?, ?, ?)";
                $stmt = $this->db->prepare($insert_sql);
                $stmt->bind_param("isi", $product_id, $ip_add, $quantity);
            }
            
            if ($stmt->execute()) {
                return array(
                    'success' => true,
                    'message' => 'Product added to cart successfully',
                    'action' => 'added'
                );
            } else {
                return array(
                    'success' => false,
                    'message' => 'Failed to add product to cart'
                );
            }
        }
    }

    /**
     * Update quantity of a cart item
     * @param int $product_id
     * @param int $customer_id (null for guests)
     * @param int $quantity
     * @return array
     */
    public function update_quantity($product_id, $customer_id = null, $quantity = 1)
    {
        // Validate inputs
        if (!is_numeric($product_id) || $product_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid product ID'
            );
        }

        if (!is_numeric($quantity) || $quantity <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid quantity'
            );
        }

        $ip_add = $this->get_ip_address();

        if ($customer_id) {
            $update_sql = "UPDATE cart SET qty = ? WHERE p_id = ? AND c_id = ?";
            $stmt = $this->db->prepare($update_sql);
            $stmt->bind_param("iii", $quantity, $product_id, $customer_id);
        } else {
            $update_sql = "UPDATE cart SET qty = ? WHERE p_id = ? AND ip_add = ? AND c_id IS NULL";
            $stmt = $this->db->prepare($update_sql);
            $stmt->bind_param("iis", $quantity, $product_id, $ip_add);
        }

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                return array(
                    'success' => true,
                    'message' => 'Quantity updated successfully'
                );
            } else {
                return array(
                    'success' => false,
                    'message' => 'Cart item not found'
                );
            }
        } else {
            return array(
                'success' => false,
                'message' => 'Failed to update quantity'
            );
        }
    }

    /**
     * Remove a product from cart
     * @param int $product_id
     * @param int $customer_id (null for guests)
     * @return array
     */
    public function remove_from_cart($product_id, $customer_id = null)
    {
        // Validate product_id
        if (!is_numeric($product_id) || $product_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid product ID'
            );
        }

        $ip_add = $this->get_ip_address();

        if ($customer_id) {
            $delete_sql = "DELETE FROM cart WHERE p_id = ? AND c_id = ?";
            $stmt = $this->db->prepare($delete_sql);
            $stmt->bind_param("ii", $product_id, $customer_id);
        } else {
            $delete_sql = "DELETE FROM cart WHERE p_id = ? AND ip_add = ? AND c_id IS NULL";
            $stmt = $this->db->prepare($delete_sql);
            $stmt->bind_param("is", $product_id, $ip_add);
        }

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                return array(
                    'success' => true,
                    'message' => 'Product removed from cart successfully'
                );
            } else {
                return array(
                    'success' => false,
                    'message' => 'Cart item not found'
                );
            }
        } else {
            return array(
                'success' => false,
                'message' => 'Failed to remove product from cart'
            );
        }
    }

    /**
     * Get all cart items for a user
     * @param int $customer_id (null for guests)
     * @return array
     */
    public function get_user_cart($customer_id = null)
    {
        $ip_add = $this->get_ip_address();

        if ($customer_id) {
            $sql = "SELECT c.p_id, c.qty, p.product_id, p.product_title, p.product_price, 
                           p.product_image, p.product_desc, cat.cat_name, b.brand_name
                    FROM cart c
                    INNER JOIN products p ON c.p_id = p.product_id
                    LEFT JOIN categories cat ON p.product_cat = cat.cat_id
                    LEFT JOIN brands b ON p.product_brand = b.brand_id
                    WHERE c.c_id = ?
                    ORDER BY c.p_id ASC";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("i", $customer_id);
        } else {
            $sql = "SELECT c.p_id, c.qty, p.product_id, p.product_title, p.product_price, 
                           p.product_image, p.product_desc, cat.cat_name, b.brand_name
                    FROM cart c
                    INNER JOIN products p ON c.p_id = p.product_id
                    LEFT JOIN categories cat ON p.product_cat = cat.cat_id
                    LEFT JOIN brands b ON p.product_brand = b.brand_id
                    WHERE c.ip_add = ? AND c.c_id IS NULL
                    ORDER BY c.p_id ASC";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("s", $ip_add);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        
        $cart_items = array();
        while ($row = $result->fetch_assoc()) {
            $cart_items[] = $row;
        }

        return array(
            'success' => true,
            'data' => $cart_items
        );
    }

    /**
     * Empty the cart for a user
     * @param int $customer_id (null for guests)
     * @return array
     */
    public function empty_cart($customer_id = null)
    {
        $ip_add = $this->get_ip_address();

        if ($customer_id) {
            $delete_sql = "DELETE FROM cart WHERE c_id = ?";
            $stmt = $this->db->prepare($delete_sql);
            $stmt->bind_param("i", $customer_id);
        } else {
            $delete_sql = "DELETE FROM cart WHERE ip_add = ? AND c_id IS NULL";
            $stmt = $this->db->prepare($delete_sql);
            $stmt->bind_param("s", $ip_add);
        }

        if ($stmt->execute()) {
            return array(
                'success' => true,
                'message' => 'Cart emptied successfully'
            );
        } else {
            return array(
                'success' => false,
                'message' => 'Failed to empty cart'
            );
        }
    }

    /**
     * Check if a product exists in cart
     * @param int $product_id
     * @param int $customer_id (null for guests)
     * @return array
     */
    public function product_exists_in_cart($product_id, $customer_id = null)
    {
        $ip_add = $this->get_ip_address();

        if ($customer_id) {
            $check_sql = "SELECT qty FROM cart WHERE p_id = ? AND c_id = ?";
            $stmt = $this->db->prepare($check_sql);
            $stmt->bind_param("ii", $product_id, $customer_id);
        } else {
            $check_sql = "SELECT qty FROM cart WHERE p_id = ? AND ip_add = ? AND c_id IS NULL";
            $stmt = $this->db->prepare($check_sql);
            $stmt->bind_param("is", $product_id, $ip_add);
        }

        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if ($result) {
            return array(
                'success' => true,
                'exists' => true,
                'quantity' => $result['qty']
            );
        } else {
            return array(
                'success' => true,
                'exists' => false,
                'quantity' => 0
            );
        }
    }

    /**
     * Get cart total count
     * @param int $customer_id (null for guests)
     * @return int
     */
    public function get_cart_count($customer_id = null)
    {
        $ip_add = $this->get_ip_address();

        if ($customer_id) {
            $sql = "SELECT SUM(qty) as total FROM cart WHERE c_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("i", $customer_id);
        } else {
            $sql = "SELECT SUM(qty) as total FROM cart WHERE ip_add = ? AND c_id IS NULL";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("s", $ip_add);
        }

        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        
        return $result['total'] ? (int)$result['total'] : 0;
    }
}
?>

