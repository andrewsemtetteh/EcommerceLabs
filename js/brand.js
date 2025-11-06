/**
 * Brand Management JavaScript
 */

// DOM elements
let brandTable;
let addBrandForm;
let updateBrandForm;
let brandModal;

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    brandTable = document.getElementById('brandTable');
    addBrandForm = document.getElementById('addBrandForm');
    updateBrandForm = document.getElementById('updateBrandForm');
    brandModal = document.getElementById('brandModal');
    
    // Load brands on page load
    loadBrands();
    
    // Add event listeners
    if (addBrandForm) {
        addBrandForm.addEventListener('submit', handleAddBrand);
    }
    
    if (updateBrandForm) {
        updateBrandForm.addEventListener('submit', handleUpdateBrand);
    }
});

/**
 * Load all brands
 */
function loadBrands() {
    fetch('../actions/fetch_brand_action.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayBrands(data.data);
            } else {
                showAlert('Error loading brands: ' + data.message, 'danger');
                if (brandTable) {
                    const tbody = brandTable.querySelector('tbody');
                    if (tbody) {
                        tbody.innerHTML = '<tr><td colspan="3" class="text-center">Error loading brands</td></tr>';
                    }
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Error loading brands', 'danger');
            if (brandTable) {
                const tbody = brandTable.querySelector('tbody');
                if (tbody) {
                    tbody.innerHTML = '<tr><td colspan="3" class="text-center">Error loading brands</td></tr>';
                }
            }
        });
}

/**
 * Display brands in the table
 */
function displayBrands(brands) {
    if (!brandTable) return;
    
    const tbody = brandTable.querySelector('tbody');
    if (!tbody) return;
    
    tbody.innerHTML = '';
    
    if (brands.length === 0) {
        tbody.innerHTML = '<tr><td colspan="3" class="text-center">No brands found</td></tr>';
        return;
    }
    
    brands.forEach(brand => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${brand.brand_id}</td>
            <td>${escapeHtml(brand.brand_name)}</td>
            <td>
                <button class="btn btn-sm btn-primary me-1" onclick="editBrand(${brand.brand_id}, '${escapeHtml(brand.brand_name)}')">
                    <i class="fas fa-edit"></i> Edit
                </button>
                <button class="btn btn-sm btn-danger" onclick="deleteBrand(${brand.brand_id}, '${escapeHtml(brand.brand_name)}')">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

/**
 * Handle add brand form submission
 */
function handleAddBrand(event) {
    event.preventDefault();
    
    const formData = new FormData(addBrandForm);
    const brandName = formData.get('brand_name').trim();
    
    // Validate input
    if (!validateBrandName(brandName)) {
        return;
    }
    
    // Show loading state
    const submitBtn = addBrandForm.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
    submitBtn.disabled = true;
    
    fetch('../actions/add_brand_action.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Brand added successfully!', 'success');
            addBrandForm.reset();
            loadBrands();
        } else {
            showAlert('Error adding brand: ' + data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('Error adding brand', 'danger');
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

/**
 * Handle update brand form submission
 */
function handleUpdateBrand(event) {
    event.preventDefault();
    
    const formData = new FormData(updateBrandForm);
    const brandId = formData.get('brand_id');
    const brandName = formData.get('brand_name').trim();
    
    // Validate input
    if (!validateBrandName(brandName)) {
        return;
    }
    
    // Show loading state
    const submitBtn = updateBrandForm.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
    submitBtn.disabled = true;
    
    fetch('../actions/update_brand_action.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Brand updated successfully!', 'success');
            closeModal();
            loadBrands();
        } else {
            showAlert('Error updating brand: ' + data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('Error updating brand', 'danger');
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

/**
 * Edit brand - open modal with brand data
 */
function editBrand(brandId, brandName) {
    if (!updateBrandForm || !brandModal) return;
    
    // Populate form
    updateBrandForm.querySelector('input[name="brand_id"]').value = brandId;
    updateBrandForm.querySelector('input[name="brand_name"]').value = brandName;
    updateBrandForm.querySelector('input[id="display_brand_id"]').value = brandId;
    
    // Show modal
    const modal = new bootstrap.Modal(brandModal);
    modal.show();
}

/**
 * Delete brand with confirmation
 */
function deleteBrand(brandId, brandName) {
    if (confirm(`Are you sure you want to delete the brand "${brandName}"?`)) {
        const formData = new FormData();
        formData.append('brand_id', brandId);
        
        fetch('../actions/delete_brand_action.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Brand deleted successfully!', 'success');
                loadBrands();
            } else {
                showAlert('Error deleting brand: ' + data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Error deleting brand', 'danger');
        });
    }
}

/**
 * Validate brand name
 */
function validateBrandName(brandName) {
    if (!brandName) {
        showAlert('Brand name is required', 'danger');
        return false;
    }
    
    if (brandName.length > 100) {
        showAlert('Brand name must be less than 100 characters', 'danger');
        return false;
    }
    
    // Check for valid characters (alphanumeric, spaces, hyphens, underscores)
    const validPattern = /^[a-zA-Z0-9\s\-_]+$/;
    if (!validPattern.test(brandName)) {
        showAlert('Brand name contains invalid characters. Use letters, numbers, spaces, hyphens, or underscores only.', 'danger');
        return false;
    }
    
    return true;
}

/**
 * Close modal
 */
function closeModal() {
    if (brandModal) {
        const modal = bootstrap.Modal.getInstance(brandModal);
        if (modal) {
            modal.hide();
        }
    }
}

/**
 * Show alert message
 */
function showAlert(message, type = 'info') {
    // Remove existing alerts
    const existingAlerts = document.querySelectorAll('.alert');
    existingAlerts.forEach(alert => alert.remove());
    
    // Create new alert
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    // Insert at the top of the container
    const container = document.querySelector('.container');
    if (container) {
        container.insertBefore(alertDiv, container.firstChild);
    }
    
    // Auto-hide after 5 seconds
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}

/**
 * Escape HTML to prevent XSS
 */
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
