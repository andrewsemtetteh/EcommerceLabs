<?php

require_once '../classes/category_class.php';

/**
 * Category Controller
 */
class CategoryController
{
    private $category;

    public function __construct()
    {
        $this->category = new Category();
    }

    /**
     * Add a new category
     * @param array $kwargs
     * @return array
     */
    public function add_category_ctr($kwargs)
    {
        $cat_name = isset($kwargs['cat_name']) ? trim($kwargs['cat_name']) : '';
        $created_by = isset($kwargs['created_by']) ? $kwargs['created_by'] : null;

        // Validate input
        if (empty($cat_name)) {
            return array(
                'success' => false,
                'message' => 'Category name is required'
            );
        }

        if (strlen($cat_name) > 100) {
            return array(
                'success' => false,
                'message' => 'Category name must be less than 100 characters'
            );
        }

        return $this->category->add($cat_name, $created_by);
    }

    /**
     * Get all categories
     * @return array
     */
    public function get_categories_ctr()
    {
        return $this->category->get_all();
    }

    /**
     * Get category by ID
     * @param int $cat_id
     * @return array
     */
    public function get_category_ctr($cat_id)
    {
        if (!is_numeric($cat_id) || $cat_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid category ID'
            );
        }

        return $this->category->get_by_id($cat_id);
    }

    /**
     * Update a category
     * @param array $kwargs
     * @return array
     */
    public function update_category_ctr($kwargs)
    {
        $cat_id = isset($kwargs['cat_id']) ? $kwargs['cat_id'] : null;
        $cat_name = isset($kwargs['cat_name']) ? trim($kwargs['cat_name']) : '';

        // Validate input
        if (!is_numeric($cat_id) || $cat_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid category ID'
            );
        }

        if (empty($cat_name)) {
            return array(
                'success' => false,
                'message' => 'Category name is required'
            );
        }

        if (strlen($cat_name) > 100) {
            return array(
                'success' => false,
                'message' => 'Category name must be less than 100 characters'
            );
        }

        return $this->category->update($cat_id, $cat_name);
    }

    /**
     * Delete a category
     * @param int $cat_id
     * @return array
     */
    public function delete_category_ctr($cat_id)
    {
        if (!is_numeric($cat_id) || $cat_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid category ID'
            );
        }

        return $this->category->delete($cat_id);
    }
}
?>
