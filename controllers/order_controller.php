<?php

require_once '../classes/order_class.php';

/**
 * Order Controller
 */
class OrderController
{
    private $order;

    public function __construct()
    {
        $this->order = new Order();
    }

    /**
     * Create a new order
     * @param array $params
     * @return array
     */
    public function create_order_ctr($params)
    {
        $customer_id = isset($params['customer_id']) ? intval($params['customer_id']) : null;
        $order_status = isset($params['order_status']) ? trim($params['order_status']) : 'pending';

        if (!$customer_id || $customer_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Customer ID is required'
            );
        }

        return $this->order->create_order($customer_id, $order_status);
    }

    /**
     * Add order details
     * @param array $params
     * @return array
     */
    public function add_order_details_ctr($params)
    {
        $order_id = isset($params['order_id']) ? intval($params['order_id']) : null;
        $product_id = isset($params['product_id']) ? intval($params['product_id']) : null;
        $quantity = isset($params['quantity']) ? intval($params['quantity']) : null;

        if (!$order_id || $order_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Order ID is required'
            );
        }

        if (!$product_id || $product_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Product ID is required'
            );
        }

        if (!$quantity || $quantity <= 0) {
            return array(
                'success' => false,
                'message' => 'Quantity is required'
            );
        }

        return $this->order->add_order_details($order_id, $product_id, $quantity);
    }

    /**
     * Record payment
     * @param array $params
     * @return array
     */
    public function record_payment_ctr($params)
    {
        $customer_id = isset($params['customer_id']) ? intval($params['customer_id']) : null;
        $order_id = isset($params['order_id']) ? intval($params['order_id']) : null;
        $amount = isset($params['amount']) ? floatval($params['amount']) : null;
        $currency = isset($params['currency']) ? trim($params['currency']) : 'USD';

        if (!$customer_id || $customer_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Customer ID is required'
            );
        }

        if (!$order_id || $order_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Order ID is required'
            );
        }

        if (!$amount || $amount <= 0) {
            return array(
                'success' => false,
                'message' => 'Amount is required'
            );
        }

        return $this->order->record_payment($customer_id, $order_id, $amount, $currency);
    }

    /**
     * Get customer orders
     * @param int $customer_id
     * @return array
     */
    public function get_customer_orders_ctr($customer_id)
    {
        if (!is_numeric($customer_id) || $customer_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid customer ID'
            );
        }

        return $this->order->get_customer_orders($customer_id);
    }

    /**
     * Get order details
     * @param int $order_id
     * @return array
     */
    public function get_order_details_ctr($order_id)
    {
        if (!is_numeric($order_id) || $order_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid order ID'
            );
        }

        return $this->order->get_order_details($order_id);
    }

    /**
     * Get single order
     * @param int $order_id
     * @param int $customer_id
     * @return array
     */
    public function get_order_ctr($order_id, $customer_id = null)
    {
        if (!is_numeric($order_id) || $order_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid order ID'
            );
        }

        return $this->order->get_order($order_id, $customer_id);
    }
}
?>

