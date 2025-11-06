<?php

require_once '../classes/brand_class.php';

/**
 * Brand Controller
 */
class BrandController
{
    private $brand;

    public function __construct()
    {
        $this->brand = new Brand();
    }

    /**
     * Add a new brand
     * @param array $kwargs
     * @return array
     */
    public function add_brand_ctr($kwargs)
    {
        $brand_name = isset($kwargs['brand_name']) ? trim($kwargs['brand_name']) : '';

        // Validate input
        if (empty($brand_name)) {
            return array(
                'success' => false,
                'message' => 'Brand name is required'
            );
        }

        if (strlen($brand_name) > 100) {
            return array(
                'success' => false,
                'message' => 'Brand name must be less than 100 characters'
            );
        }

        return $this->brand->add($brand_name);
    }

    /**
     * Get all brands
     * @return array
     */
    public function get_brands_ctr()
    {
        return $this->brand->get_all();
    }

    /**
     * Get brand by ID
     * @param int $brand_id
     * @return array
     */
    public function get_brand_ctr($brand_id)
    {
        if (!is_numeric($brand_id) || $brand_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid brand ID'
            );
        }

        return $this->brand->get_by_id($brand_id);
    }

    /**
     * Update a brand
     * @param array $kwargs
     * @return array
     */
    public function update_brand_ctr($kwargs)
    {
        $brand_id = isset($kwargs['brand_id']) ? $kwargs['brand_id'] : null;
        $brand_name = isset($kwargs['brand_name']) ? trim($kwargs['brand_name']) : '';

        // Validate input
        if (!is_numeric($brand_id) || $brand_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid brand ID'
            );
        }

        if (empty($brand_name)) {
            return array(
                'success' => false,
                'message' => 'Brand name is required'
            );
        }

        if (strlen($brand_name) > 100) {
            return array(
                'success' => false,
                'message' => 'Brand name must be less than 100 characters'
            );
        }

        return $this->brand->update($brand_id, $brand_name);
    }

    /**
     * Delete a brand
     * @param int $brand_id
     * @return array
     */
    public function delete_brand_ctr($brand_id)
    {
        if (!is_numeric($brand_id) || $brand_id <= 0) {
            return array(
                'success' => false,
                'message' => 'Invalid brand ID'
            );
        }

        return $this->brand->delete($brand_id);
    }
}
?>
