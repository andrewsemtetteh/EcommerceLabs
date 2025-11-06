<?php

require_once '../settings/db_class.php';

/**
 * Brand class for managing brands
 */
class Brand extends db_connection
{
    private $brand_id;
    private $brand_name;

    public function __construct()
    {
        parent::db_connect();
    }

    /**
     * Add a new brand
     * @param string $brand_name
     * @return array
     */
    public function add($brand_name)
    {
        // Check if brand name already exists
        $check_sql = "SELECT brand_id FROM brands WHERE brand_name = ?";
        $stmt = $this->db->prepare($check_sql);
        $stmt->bind_param("s", $brand_name);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return array(
                'success' => false,
                'message' => 'Brand name already exists'
            );
        }

        // Insert new brand
        $sql = "INSERT INTO brands (brand_name) VALUES (?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $brand_name);
        
        if ($stmt->execute()) {
            return array(
                'success' => true,
                'message' => 'Brand added successfully',
                'brand_id' => $this->db->insert_id
            );
        } else {
            return array(
                'success' => false,
                'message' => 'Failed to add brand'
            );
        }
    }

    /**
     * Get all brands
     * @return array
     */
    public function get_all()
    {
        $sql = "SELECT brand_id, brand_name FROM brands ORDER BY brand_name ASC";
        $result = $this->db_fetch_all($sql);
        
        if ($result === false) {
            return array(
                'success' => false,
                'message' => 'Failed to fetch brands'
            );
        }
        
        return array(
            'success' => true,
            'data' => $result
        );
    }

    /**
     * Get a single brand by ID
     * @param int $brand_id
     * @return array
     */
    public function get_by_id($brand_id)
    {
        $sql = "SELECT brand_id, brand_name FROM brands WHERE brand_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $brand_id);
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
                'message' => 'Brand not found'
            );
        }
    }

    /**
     * Update a brand
     * @param int $brand_id
     * @param string $brand_name
     * @return array
     */
    public function update($brand_id, $brand_name)
    {
        // Check if brand exists
        $check_sql = "SELECT brand_id FROM brands WHERE brand_id = ?";
        $stmt = $this->db->prepare($check_sql);
        $stmt->bind_param("i", $brand_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 0) {
            return array(
                'success' => false,
                'message' => 'Brand not found'
            );
        }

        // Check if new brand name already exists (excluding current brand)
        $check_name_sql = "SELECT brand_id FROM brands WHERE brand_name = ? AND brand_id != ?";
        $stmt = $this->db->prepare($check_name_sql);
        $stmt->bind_param("si", $brand_name, $brand_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return array(
                'success' => false,
                'message' => 'Brand name already exists'
            );
        }

        // Update brand
        $sql = "UPDATE brands SET brand_name = ? WHERE brand_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("si", $brand_name, $brand_id);
        
        if ($stmt->execute()) {
            return array(
                'success' => true,
                'message' => 'Brand updated successfully'
            );
        } else {
            return array(
                'success' => false,
                'message' => 'Failed to update brand'
            );
        }
    }

    /**
     * Delete a brand
     * @param int $brand_id
     * @return array
     */
    public function delete($brand_id)
    {
        // Check if brand exists
        $check_sql = "SELECT brand_id FROM brands WHERE brand_id = ?";
        $stmt = $this->db->prepare($check_sql);
        $stmt->bind_param("i", $brand_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 0) {
            return array(
                'success' => false,
                'message' => 'Brand not found'
            );
        }

        // Check if brand is being used by products
        $check_products_sql = "SELECT product_id FROM products WHERE product_brand = ?";
        $stmt = $this->db->prepare($check_products_sql);
        $stmt->bind_param("i", $brand_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return array(
                'success' => false,
                'message' => 'Cannot delete brand. It is being used by products.'
            );
        }

        // Delete brand
        $sql = "DELETE FROM brands WHERE brand_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $brand_id);
        
        if ($stmt->execute()) {
            return array(
                'success' => true,
                'message' => 'Brand deleted successfully'
            );
        } else {
            return array(
                'success' => false,
                'message' => 'Failed to delete brand'
            );
        }
    }
}
?>
