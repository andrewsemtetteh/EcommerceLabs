/**
 * Category Management JavaScript
 */

// DOM elements
let categoryTable;
let addCategoryForm;
let updateCategoryForm;
let categoryModal;

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    categoryTable = document.getElementById('categoryTable');
    addCategoryForm = document.getElementById('addCategoryForm');
    updateCategoryForm = document.getElementById('updateCategoryForm');
    categoryModal = document.getElementById('categoryModal');
    
    // Load categories on page load
    loadCategories();
    
    // Add event listeners
    if (addCategoryForm) {
        addCategoryForm.addEventListener('submit', handleAddCategory);
    }
    
    if (updateCategoryForm) {
        updateCategoryForm.addEventListener('submit', handleUpdateCategory);
    }
});

/**
 * Load all categories
 */
function loadCategories() {
    fetch('../actions/fetch_category_action.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayCategories(data.data);
            } else {
                showAlert('Error loading categories: ' + data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Error loading categories', 'danger');
        });
}

/**
 * Display categories in the table
 */
function displayCategories(categories) {
    if (!categoryTable) return;
    
    const tbody = categoryTable.querySelector('tbody');
    if (!tbody) return;
    
    tbody.innerHTML = '';
    
    if (categories.length === 0) {
        tbody.innerHTML = '<tr><td colspan="3" class="text-center">No categories found</td></tr>';
        return;
    }
    
    categories.forEach(category => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${category.cat_id}</td>
            <td>${escapeHtml(category.cat_name)}</td>
            <td>
                <button class="btn btn-sm btn-primary me-1" onclick="editCategory(${category.cat_id}, '${escapeHtml(category.cat_name)}')">
                    <i class="fas fa-edit"></i> Edit
                </button>
                <button class="btn btn-sm btn-danger" onclick="deleteCategory(${category.cat_id}, '${escapeHtml(category.cat_name)}')">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

/**
 * Handle add category form submission
 */
function handleAddCategory(event) {
    event.preventDefault();
    
    const formData = new FormData(addCategoryForm);
    const catName = formData.get('cat_name').trim();
    
    // Validate input
    if (!validateCategoryName(catName)) {
        return;
    }
    
    // Show loading state
    const submitBtn = addCategoryForm.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
    submitBtn.disabled = true;
    
    fetch('../actions/add_category_action.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Category added successfully!', 'success');
            addCategoryForm.reset();
            loadCategories();
        } else {
            showAlert('Error adding category: ' + data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('Error adding category', 'danger');
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

/**
 * Handle update category form submission
 */
function handleUpdateCategory(event) {
    event.preventDefault();
    
    const formData = new FormData(updateCategoryForm);
    const catId = formData.get('cat_id');
    const catName = formData.get('cat_name').trim();
    
    // Validate input
    if (!validateCategoryName(catName)) {
        return;
    }
    
    // Show loading state
    const submitBtn = updateCategoryForm.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
    submitBtn.disabled = true;
    
    fetch('../actions/update_category_action.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Category updated successfully!', 'success');
            closeModal();
            loadCategories();
        } else {
            showAlert('Error updating category: ' + data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('Error updating category', 'danger');
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

/**
 * Edit category - open modal with category data
 */
function editCategory(catId, catName) {
    if (!updateCategoryForm || !categoryModal) return;
    
    // Populate form
    updateCategoryForm.querySelector('input[name="cat_id"]').value = catId;
    updateCategoryForm.querySelector('input[name="cat_name"]').value = catName;
    
    // Show modal
    const modal = new bootstrap.Modal(categoryModal);
    modal.show();
}

/**
 * Delete category with confirmation
 */
function deleteCategory(catId, catName) {
    if (confirm(`Are you sure you want to delete the category "${catName}"?`)) {
        const formData = new FormData();
        formData.append('cat_id', catId);
        
        fetch('../actions/delete_category_action.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Category deleted successfully!', 'success');
                loadCategories();
            } else {
                showAlert('Error deleting category: ' + data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Error deleting category', 'danger');
        });
    }
}

/**
 * Validate category name
 */
function validateCategoryName(catName) {
    if (!catName) {
        showAlert('Category name is required', 'danger');
        return false;
    }
    
    if (catName.length > 100) {
        showAlert('Category name must be less than 100 characters', 'danger');
        return false;
    }
    
    return true;
}

/**
 * Close modal
 */
function closeModal() {
    if (categoryModal) {
        const modal = bootstrap.Modal.getInstance(categoryModal);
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
