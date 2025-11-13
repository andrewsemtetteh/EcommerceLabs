<?php

require_once '../classes/cart_class.php';

/**
 * Cart Controller
 */
class CartController
{
    private $cart;

    public function __construct()
    {
        $this->cart = new Cart();
    }

    /**
     * Add product to cart
     * @param array $params
     * @return array
     */
    public function add_to_cart_ctr($params)
    {
        $product_id = isset($params['product_id']) ? intval($params['product_id']) : null;
        $customer_id = isset($params['customer_id']) ? intval($params['customer_id']) : null;
        $quantity = isset($params['quantity']) ? intval($params['quantity']) : 1;

        if (!$product_id || $product_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Product ID is required'
            );
        }

        return $this->cart->add_to_cart($product_id, $customer_id, $quantity);
    }

    /**
     * Update cart item quantity
     * @param int $product_id
     * @param int $customer_id
     * @param int $quantity
     * @return array
     */
    public function update_cart_item_ctr($product_id, $customer_id, $quantity)
    {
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

        return $this->cart->update_quantity($product_id, $customer_id, $quantity);
    }

    /**
     * Remove item from cart
     * @param int $product_id
     * @param int $customer_id
     * @return array
     */
    public function remove_from_cart_ctr($product_id, $customer_id)
    {
        if (!is_numeric($product_id) || $product_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid product ID'
            );
        }

        return $this->cart->remove_from_cart($product_id, $customer_id);
    }

    /**
     * Get user cart
     * @param int $customer_id
     * @return array
     */
    public function get_user_cart_ctr($customer_id = null)
    {
        return $this->cart->get_user_cart($customer_id);
    }

    /**
     * Empty cart
     * @param int $customer_id
     * @return array
     */
    public function empty_cart_ctr($customer_id = null)
    {
        return $this->cart->empty_cart($customer_id);
    }

    /**
     * Get cart count
     * @param int $customer_id
     * @return int
     */
    public function get_cart_count_ctr($customer_id = null)
    {
        return $this->cart->get_cart_count($customer_id);
    }
}
?>

