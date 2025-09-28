<?php

require_once '../settings/db_class.php';

/**
 * Category class for managing categories
 */
class Category extends db_connection
{
    private $cat_id;
    private $cat_name;
    private $created_by;

    public function __construct()
    {
        parent::db_connect();
    }

    /**
     * Add a new category
     * @param string $cat_name
     * @param int $created_by
     * @return array
     */
    public function add($cat_name, $created_by)
    {
        // Check if category name already exists
        $check_sql = "SELECT cat_id FROM categories WHERE cat_name = ?";
        $stmt = $this->db->prepare($check_sql);
        $stmt->bind_param("s", $cat_name);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return array(
                'success' => false,
                'message' => 'Category name already exists'
            );
        }

        // Insert new category
        $sql = "INSERT INTO categories (cat_name) VALUES (?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $cat_name);
        
        if ($stmt->execute()) {
            return array(
                'success' => true,
                'message' => 'Category added successfully',
                'cat_id' => $this->db->insert_id
            );
        } else {
            return array(
                'success' => false,
                'message' => 'Failed to add category'
            );
        }
    }

    /**
     * Get all categories
     * @return array
     */
    public function get_all()
    {
        $sql = "SELECT * FROM categories ORDER BY cat_name ASC";
        $result = $this->db_fetch_all($sql);
        
        if ($result === false) {
            return array(
                'success' => false,
                'message' => 'Failed to fetch categories'
            );
        }
        
        return array(
            'success' => true,
            'data' => $result
        );
    }

    /**
     * Get a single category by ID
     * @param int $cat_id
     * @return array
     */
    public function get_by_id($cat_id)
    {
        $sql = "SELECT * FROM categories WHERE cat_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $cat_id);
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
                'message' => 'Category not found'
            );
        }
    }

    /**
     * Update a category
     * @param int $cat_id
     * @param string $cat_name
     * @return array
     */
    public function update($cat_id, $cat_name)
    {
        // Check if category exists
        $check_sql = "SELECT cat_id FROM categories WHERE cat_id = ?";
        $stmt = $this->db->prepare($check_sql);
        $stmt->bind_param("i", $cat_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 0) {
            return array(
                'success' => false,
                'message' => 'Category not found'
            );
        }

        // Check if new name already exists (excluding current category)
        $check_name_sql = "SELECT cat_id FROM categories WHERE cat_name = ? AND cat_id != ?";
        $stmt = $this->db->prepare($check_name_sql);
        $stmt->bind_param("si", $cat_name, $cat_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return array(
                'success' => false,
                'message' => 'Category name already exists'
            );
        }

        // Update category
        $sql = "UPDATE categories SET cat_name = ? WHERE cat_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("si", $cat_name, $cat_id);
        
        if ($stmt->execute()) {
            return array(
                'success' => true,
                'message' => 'Category updated successfully'
            );
        } else {
            return array(
                'success' => false,
                'message' => 'Failed to update category'
            );
        }
    }

    /**
     * Delete a category
     * @param int $cat_id
     * @return array
     */
    public function delete($cat_id)
    {
        // Check if category exists
        $check_sql = "SELECT cat_id FROM categories WHERE cat_id = ?";
        $stmt = $this->db->prepare($check_sql);
        $stmt->bind_param("i", $cat_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 0) {
            return array(
                'success' => false,
                'message' => 'Category not found'
            );
        }

        // Check if category is being used by products
        $check_products_sql = "SELECT product_id FROM products WHERE product_cat = ?";
        $stmt = $this->db->prepare($check_products_sql);
        $stmt->bind_param("i", $cat_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return array(
                'success' => false,
                'message' => 'Cannot delete category. It is being used by products.'
            );
        }

        // Delete category
        $sql = "DELETE FROM categories WHERE cat_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $cat_id);
        
        if ($stmt->execute()) {
            return array(
                'success' => true,
                'message' => 'Category deleted successfully'
            );
        } else {
            return array(
                'success' => false,
                'message' => 'Failed to delete category'
            );
        }
    }
}
?>
