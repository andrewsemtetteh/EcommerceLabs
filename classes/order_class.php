<?php

require_once '../settings/db_class.php';

/**
 * Order class for managing orders, order details, and payments
 */
class Order extends db_connection
{
    public function __construct()
    {
        parent::db_connect();
    }

    /**
     * Create a new order
     * @param int $customer_id
     * @param string $order_status (default: 'pending')
     * @return array
     */
    public function create_order($customer_id, $order_status = 'pending')
    {
        // Validate customer_id
        if (!is_numeric($customer_id) || $customer_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid customer ID'
            );
        }

        // Check if customer exists
        $check_customer = "SELECT customer_id FROM customer WHERE customer_id = ?";
        $stmt = $this->db->prepare($check_customer);
        $stmt->bind_param("i", $customer_id);
        $stmt->execute();
        $customer_result = $stmt->get_result()->fetch_assoc();
        
        if (!$customer_result) {
            return array(
                'success' => false,
                'message' => 'Customer not found'
            );
        }

        // Generate unique invoice number (using timestamp + random number)
        $invoice_no = time() . rand(1000, 9999);
        $order_date = date('Y-m-d');

        // Insert order
        $sql = "INSERT INTO orders (customer_id, invoice_no, order_date, order_status) 
                VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("iiss", $customer_id, $invoice_no, $order_date, $order_status);
        
        if ($stmt->execute()) {
            $order_id = $this->db->insert_id;
            return array(
                'success' => true,
                'message' => 'Order created successfully',
                'order_id' => $order_id,
                'invoice_no' => $invoice_no
            );
        } else {
            return array(
                'success' => false,
                'message' => 'Failed to create order'
            );
        }
    }

    /**
     * Add order details (product items) to an order
     * @param int $order_id
     * @param int $product_id
     * @param int $quantity
     * @return array
     */
    public function add_order_details($order_id, $product_id, $quantity)
    {
        // Validate inputs
        if (!is_numeric($order_id) || $order_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid order ID'
            );
        }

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

        // Check if order exists
        $check_order = "SELECT order_id FROM orders WHERE order_id = ?";
        $stmt = $this->db->prepare($check_order);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $order_result = $stmt->get_result()->fetch_assoc();
        
        if (!$order_result) {
            return array(
                'success' => false,
                'message' => 'Order not found'
            );
        }

        // Check if product exists
        $check_product = "SELECT product_id FROM products WHERE product_id = ?";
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

        // Insert order detail
        $sql = "INSERT INTO orderdetails (order_id, product_id, qty) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("iii", $order_id, $product_id, $quantity);
        
        if ($stmt->execute()) {
            return array(
                'success' => true,
                'message' => 'Order detail added successfully'
            );
        } else {
            return array(
                'success' => false,
                'message' => 'Failed to add order detail'
            );
        }
    }

    /**
     * Record payment for an order
     * @param int $customer_id
     * @param int $order_id
     * @param double $amount
     * @param string $currency (default: 'USD')
     * @return array
     */
    public function record_payment($customer_id, $order_id, $amount, $currency = 'USD')
    {
        // Validate inputs
        if (!is_numeric($customer_id) || $customer_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid customer ID'
            );
        }

        if (!is_numeric($order_id) || $order_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid order ID'
            );
        }

        if (!is_numeric($amount) || $amount <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid amount'
            );
        }

        // Check if order exists and belongs to customer
        $check_order = "SELECT order_id, customer_id FROM orders WHERE order_id = ? AND customer_id = ?";
        $stmt = $this->db->prepare($check_order);
        $stmt->bind_param("ii", $order_id, $customer_id);
        $stmt->execute();
        $order_result = $stmt->get_result()->fetch_assoc();
        
        if (!$order_result) {
            return array(
                'success' => false,
                'message' => 'Order not found or does not belong to customer'
            );
        }

        $payment_date = date('Y-m-d');

        // Insert payment
        $sql = "INSERT INTO payment (amt, customer_id, order_id, currency, payment_date) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("diiss", $amount, $customer_id, $order_id, $currency, $payment_date);
        
        if ($stmt->execute()) {
            $pay_id = $this->db->insert_id;
            return array(
                'success' => true,
                'message' => 'Payment recorded successfully',
                'pay_id' => $pay_id
            );
        } else {
            return array(
                'success' => false,
                'message' => 'Failed to record payment'
            );
        }
    }

    /**
     * Get all orders for a customer
     * @param int $customer_id
     * @return array
     */
    public function get_customer_orders($customer_id)
    {
        // Validate customer_id
        if (!is_numeric($customer_id) || $customer_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid customer ID'
            );
        }

        $sql = "SELECT o.order_id, o.invoice_no, o.order_date, o.order_status,
                       p.pay_id, p.amt, p.currency, p.payment_date
                FROM orders o
                LEFT JOIN payment p ON o.order_id = p.order_id
                WHERE o.customer_id = ?
                ORDER BY o.order_date DESC, o.order_id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $customer_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $orders = array();
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }

        return array(
            'success' => true,
            'data' => $orders
        );
    }

    /**
     * Get order details (products) for an order
     * @param int $order_id
     * @return array
     */
    public function get_order_details($order_id)
    {
        // Validate order_id
        if (!is_numeric($order_id) || $order_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid order ID'
            );
        }

        $sql = "SELECT od.order_id, od.product_id, od.qty,
                       p.product_title, p.product_price, p.product_image,
                       cat.cat_name, b.brand_name
                FROM orderdetails od
                INNER JOIN products p ON od.product_id = p.product_id
                LEFT JOIN categories cat ON p.product_cat = cat.cat_id
                LEFT JOIN brands b ON p.product_brand = b.brand_id
                WHERE od.order_id = ?
                ORDER BY od.product_id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $order_details = array();
        while ($row = $result->fetch_assoc()) {
            $order_details[] = $row;
        }

        return array(
            'success' => true,
            'data' => $order_details
        );
    }

    /**
     * Get a single order with details
     * @param int $order_id
     * @param int $customer_id (optional, for verification)
     * @return array
     */
    public function get_order($order_id, $customer_id = null)
    {
        // Validate order_id
        if (!is_numeric($order_id) || $order_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid order ID'
            );
        }

        $sql = "SELECT o.order_id, o.customer_id, o.invoice_no, o.order_date, o.order_status,
                       p.pay_id, p.amt, p.currency, p.payment_date
                FROM orders o
                LEFT JOIN payment p ON o.order_id = p.order_id
                WHERE o.order_id = ?";
        
        if ($customer_id) {
            $sql .= " AND o.customer_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("ii", $order_id, $customer_id);
        } else {
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("i", $order_id);
        }

        $stmt->execute();
        $order = $stmt->get_result()->fetch_assoc();

        if ($order) {
            // Get order details
            $details_result = $this->get_order_details($order_id);
            $order['items'] = $details_result['success'] ? $details_result['data'] : array();
            
            return array(
                'success' => true,
                'data' => $order
            );
        } else {
            return array(
                'success' => false,
                'message' => 'Order not found'
            );
        }
    }
}
?>

