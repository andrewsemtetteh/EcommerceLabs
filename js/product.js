/**
 * Product Management JavaScript
 */

// DOM elements and state
let productsContainer;
let productForm;
let categories = [];
let brands = [];
let isEditMode = false;
let currentProductId = null;

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    productsContainer = document.getElementById('productsContainer');
    productForm = document.getElementById('productForm');
    
    // Load categories and brands
    loadCategories();
    loadBrands();
    
    // Load products
    loadProducts();
    
    // Add event listeners
    if (productForm) {
        productForm.addEventListener('submit', handleProductSubmit);
    }
    
    // Image upload handling
    const imageInput = document.getElementById('product_image');
    const imageUploadArea = document.getElementById('imageUploadArea');
    const imagePreview = document.getElementById('imagePreview');
    
    if (imageUploadArea) {
        imageUploadArea.addEventListener('click', () => {
            imageInput.click();
        });
    }
    
    if (imageInput) {
        imageInput.addEventListener('change', handleImageSelect);
    }
    
    // Description character counter
    const productDesc = document.getElementById('product_desc');
    const descCharCount = document.getElementById('descCharCount');
    if (productDesc && descCharCount) {
        productDesc.addEventListener('input', function() {
            descCharCount.textContent = this.value.length;
        });
    }
    
    // Cancel button
    const cancelBtn = document.getElementById('cancelBtn');
    if (cancelBtn) {
        cancelBtn.addEventListener('click', cancelEdit);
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
                categories = data.data;
                populateCategoryDropdown('product_cat', categories);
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
 * Load all brands for the logged-in user
 */
function loadBrands() {
    fetch('../actions/fetch_brands_for_user_action.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                brands = data.data;
                // Initially populate brands (will be filtered by category selection)
                populateBrandDropdown('product_brand', brands);
            } else {
                showAlert('Error loading brands: ' + data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Error loading brands', 'danger');
        });
}


/**
 * Populate category dropdown
 */
function populateCategoryDropdown(selectId, cats) {
    const select = document.getElementById(selectId);
    if (!select) return;
    
    const currentValue = select.value;
    select.innerHTML = '<option value="">Select category</option>';
    
    cats.forEach(cat => {
        const option = document.createElement('option');
        option.value = cat.cat_id;
        option.textContent = cat.cat_name;
        select.appendChild(option);
    });
    
    if (currentValue) {
        select.value = currentValue;
    }
}

/**
 * Populate brand dropdown
 */
function populateBrandDropdown(selectId, brnds) {
    const select = document.getElementById(selectId);
    if (!select) return;
    
    const currentValue = select.value;
    select.innerHTML = '<option value="">Select brand</option>';
    
    brnds.forEach(brand => {
        const option = document.createElement('option');
        option.value = brand.brand_id;
        option.textContent = brand.brand_name;
        select.appendChild(option);
    });
    
    if (currentValue) {
        select.value = currentValue;
    }
}

/**
 * Load all products
 */
function loadProducts() {
    fetch('../actions/fetch_product_action.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayProducts(data.data);
            } else {
                showAlert('Error loading products: ' + data.message, 'danger');
                productsContainer.innerHTML = '<div class="empty-state"><i class="fas fa-exclamation-triangle"></i><p>Error loading products</p></div>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Error loading products', 'danger');
            productsContainer.innerHTML = '<div class="empty-state"><i class="fas fa-exclamation-triangle"></i><p>Error loading products</p></div>';
        });
}

/**
 * Display products organized by category and brand
 */
function displayProducts(products) {
    if (!productsContainer) return;
    
    if (!products || products.length === 0) {
        productsContainer.innerHTML = `
            <div class="card product-card">
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>No products found. Create your first product above!</p>
                </div>
            </div>
        `;
        return;
    }
    
    // Group products by category, then by brand
    const productsByCategory = {};
    products.forEach(product => {
        const catName = product.cat_name || 'Uncategorized';
        const brandName = product.brand_name || 'No Brand';
        
        if (!productsByCategory[catName]) {
            productsByCategory[catName] = {};
        }
        
        if (!productsByCategory[catName][brandName]) {
            productsByCategory[catName][brandName] = [];
        }
        
        productsByCategory[catName][brandName].push(product);
    });
    
    // Generate HTML
    let html = '';
    Object.keys(productsByCategory).sort().forEach(catName => {
        html += `
            <div class="category-section">
                <div class="card product-card">
                    <div class="category-header">
                        <i class="fas fa-tag me-2"></i>${escapeHtml(catName)}
                    </div>
        `;
        
        Object.keys(productsByCategory[catName]).sort().forEach(brandName => {
            html += `
                    <div class="brand-section">
                        <i class="fas fa-certificate me-2"></i>${escapeHtml(brandName)}
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Price</th>
                                        <th>Image</th>
                                        <th>Keywords</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
            `;
            
            productsByCategory[catName][brandName].forEach(product => {
                const imageUrl = product.product_image ? '../' + product.product_image : '';
                html += `
                                    <tr>
                                        <td>${product.product_id}</td>
                                        <td>${escapeHtml(product.product_title)}</td>
                                        <td>$${parseFloat(product.product_price).toFixed(2)}</td>
                                        <td>
                `;
                if (imageUrl) {
                    html += `<img src="${escapeHtml(imageUrl)}" alt="Product" style="max-width: 50px; max-height: 50px; border-radius: 4px;">`;
                } else {
                    html += '<i class="fas fa-image text-muted"></i>';
                }
                html += `
                                        </td>
                                        <td>${escapeHtml(product.product_keywords || '')}</td>
                                        <td>
                                            <button class="btn btn-sm btn-primary me-1" onclick="editProduct(${product.product_id})">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                        </td>
                                    </tr>
                `;
            });
            
            html += `
                                </tbody>
                            </table>
                        </div>
                    </div>
            `;
        });
        
        html += `
                </div>
            </div>
        `;
    });
    
    productsContainer.innerHTML = html;
}

/**
 * Handle image selection
 */
function handleImageSelect(event) {
    const file = event.target.files[0];
    const imagePreview = document.getElementById('imagePreview');
    const imageUploadArea = document.getElementById('imageUploadArea');
    const currentImageInfo = document.getElementById('currentImageInfo');
    
    if (!file) return;
    
    // Validate file type
    if (!file.type.match('image.*')) {
        showAlert('Please select an image file', 'danger');
        return;
    }
    
    // Validate file size (5MB)
    if (file.size > 5 * 1024 * 1024) {
        showAlert('File size exceeds 5MB limit', 'danger');
        return;
    }
    
    // Preview image
    const reader = new FileReader();
    reader.onload = function(e) {
        imagePreview.src = e.target.result;
        imagePreview.classList.remove('d-none');
        imageUploadArea.classList.add('has-image');
        currentImageInfo.innerHTML = `<small class="text-success">${file.name} selected</small>`;
        currentImageInfo.classList.remove('d-none');
    };
    reader.readAsDataURL(file);
}

/**
 * Handle product form submission
 */
function handleProductSubmit(event) {
    event.preventDefault();
    
    const formData = new FormData(productForm);
    
    // Validate required fields
    if (!validateProductForm(formData)) {
        return;
    }
    
    // If editing and image was selected, upload it first
    const imageFile = document.getElementById('product_image').files[0];
    let imagePath = formData.get('existing_image') || null;
    
    if (imageFile) {
        // Upload image first
        uploadImage(imageFile, formData.get('product_id') || '0')
            .then(uploadResult => {
                if (uploadResult.success) {
                    imagePath = uploadResult.image_path;
                    submitProductForm(formData, imagePath);
                } else {
                    showAlert('Error uploading image: ' + uploadResult.message, 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('Error uploading image', 'danger');
            });
    } else {
        // No new image, proceed with form submission
        submitProductForm(formData, imagePath);
    }
}

/**
 * Upload product image
 */
function uploadImage(file, productId) {
    return new Promise((resolve, reject) => {
        const uploadFormData = new FormData();
        uploadFormData.append('product_image', file);
        uploadFormData.append('product_id', productId);
        
        fetch('../actions/upload_product_image_action.php', {
            method: 'POST',
            body: uploadFormData
        })
        .then(response => response.json())
        .then(data => {
            resolve(data);
        })
        .catch(error => {
            reject(error);
        });
    });
}

/**
 * Submit product form
 */
function submitProductForm(formData, imagePath) {
    // Prepare form data
    const submitData = new FormData();
    submitData.append('product_id', formData.get('product_id') || '0');
    submitData.append('product_cat', formData.get('product_cat'));
    submitData.append('product_brand', formData.get('product_brand'));
    submitData.append('product_title', formData.get('product_title'));
    submitData.append('product_price', formData.get('product_price'));
    submitData.append('product_desc', formData.get('product_desc'));
    submitData.append('product_keywords', formData.get('product_keywords'));
    
    if (imagePath) {
        submitData.append('product_image', imagePath);
    }
    
    const isEdit = isEditMode && currentProductId;
    const submitBtn = productForm.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
    submitBtn.disabled = true;
    
    const actionUrl = isEdit ? '../actions/update_product_action.php' : '../actions/add_product_action.php';
    
    fetch(actionUrl, {
        method: 'POST',
        body: submitData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(isEdit ? 'Product updated successfully!' : 'Product added successfully!', 'success');
            resetForm();
            loadProducts();
        } else {
            showAlert('Error: ' + data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('Error saving product', 'danger');
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

/**
 * Validate product form
 */
function validateProductForm(formData) {
    const title = formData.get('product_title').trim();
    const cat = formData.get('product_cat');
    const brand = formData.get('product_brand');
    const price = formData.get('product_price');
    
    if (!title) {
        showAlert('Product title is required', 'danger');
        return false;
    }
    
    if (title.length > 200) {
        showAlert('Product title must be less than 200 characters', 'danger');
        return false;
    }
    
    if (!cat) {
        showAlert('Please select a category', 'danger');
        return false;
    }
    
    if (!brand) {
        showAlert('Please select a brand', 'danger');
        return false;
    }
    
    if (!price || parseFloat(price) < 0) {
        showAlert('Please enter a valid price', 'danger');
        return false;
    }
    
    const desc = formData.get('product_desc');
    if (desc && desc.length > 500) {
        showAlert('Product description must be less than 500 characters', 'danger');
        return false;
    }
    
    const keywords = formData.get('product_keywords');
    if (keywords && keywords.length > 100) {
        showAlert('Product keywords must be less than 100 characters', 'danger');
        return false;
    }
    
    return true;
}

/**
 * Edit product
 */
function editProduct(productId) {
    fetch('../actions/fetch_product_action.php?product_id=' + productId)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const product = data.data;
                populateEditForm(product);
            } else {
                showAlert('Error loading product: ' + data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Error loading product', 'danger');
        });
}

/**
 * Populate form for editing
 */
function populateEditForm(product) {
    isEditMode = true;
    currentProductId = product.product_id;
    
    document.getElementById('product_id').value = product.product_id;
    document.getElementById('product_title').value = product.product_title;
    document.getElementById('product_price').value = product.product_price;
    document.getElementById('product_desc').value = product.product_desc || '';
    document.getElementById('product_keywords').value = product.product_keywords || '';
    
    // Set category and brand
    document.getElementById('product_cat').value = product.product_cat;
    document.getElementById('product_brand').value = product.product_brand;
    
    // Show current image if exists
    const imagePreview = document.getElementById('imagePreview');
    const imageUploadArea = document.getElementById('imageUploadArea');
    const currentImageInfo = document.getElementById('currentImageInfo');
    
    if (product.product_image) {
        imagePreview.src = '../' + product.product_image;
        imagePreview.classList.remove('d-none');
        imageUploadArea.classList.add('has-image');
        currentImageInfo.innerHTML = `<small class="text-info">Current: ${product.product_image}</small>`;
        currentImageInfo.classList.remove('d-none');
        
        // Store existing image path
        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'existing_image';
        hiddenInput.value = product.product_image;
        hiddenInput.id = 'existing_image';
        if (!document.getElementById('existing_image')) {
            productForm.appendChild(hiddenInput);
        }
    }
    
    // Update UI
    document.getElementById('formTitle').innerHTML = '<i class="fas fa-edit me-2"></i>Edit Product';
    document.getElementById('cancelBtn').style.display = 'block';
    
    // Scroll to form
    document.querySelector('.admin-header').scrollIntoView({ behavior: 'smooth' });
}

/**
 * Cancel edit mode
 */
function cancelEdit() {
    resetForm();
}

/**
 * Reset form
 */
function resetForm() {
    isEditMode = false;
    currentProductId = null;
    productForm.reset();
    document.getElementById('product_id').value = '';
    
    // Reset image preview
    const imagePreview = document.getElementById('imagePreview');
    const imageUploadArea = document.getElementById('imageUploadArea');
    const currentImageInfo = document.getElementById('currentImageInfo');
    
    imagePreview.classList.add('d-none');
    imagePreview.src = '';
    imageUploadArea.classList.remove('has-image');
    currentImageInfo.classList.add('d-none');
    
    // Remove existing image input if exists
    const existingImageInput = document.getElementById('existing_image');
    if (existingImageInput) {
        existingImageInput.remove();
    }
    
    // Update UI
    document.getElementById('formTitle').innerHTML = '<i class="fas fa-plus-circle me-2"></i>Add New Product';
    document.getElementById('cancelBtn').style.display = 'none';
    
    // Reset description counter
    const descCharCount = document.getElementById('descCharCount');
    if (descCharCount) {
        descCharCount.textContent = '0';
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

