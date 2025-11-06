<?php
session_start();
require_once '../settings/core.php';

// Check if user is logged in and is admin
if (!is_logged_in()) {
    header("Location: ../login/login.php");
    exit;
}

if (!is_admin()) {
    header("Location: ../login/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product Management - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .admin-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            margin-bottom: 30px;
        }
        .product-card {
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .btn-add {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 25px;
            padding: 10px 25px;
            color: white;
            font-weight: 500;
        }
        .btn-add:hover {
            opacity: 0.9;
            color: white;
        }
        .category-section {
            margin-bottom: 30px;
        }
        .category-header {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 10px 10px 0 0;
            font-weight: 600;
            font-size: 1.1em;
        }
        .brand-section {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            padding: 10px 20px;
            font-weight: 500;
            font-size: 0.95em;
            margin-top: 10px;
        }
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        .product-image-preview {
            max-width: 150px;
            max-height: 150px;
            border-radius: 8px;
            margin-top: 10px;
        }
        .image-upload-area {
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.3s;
        }
        .image-upload-area:hover {
            border-color: #667eea;
        }
        .image-upload-area.has-image {
            border-color: #28a745;
        }
    </style>
</head>
<body>
    <!-- Admin Header -->
    <div class="admin-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2><i class="fas fa-box me-2"></i>Product Management</h2>
                    <p class="mb-0">Manage your products</p>
                </div>
                <div class="col-md-6 text-end">
                    <a href="../index.php" class="btn btn-light me-2">
                        <i class="fas fa-home me-1"></i>Home
                    </a>
                    <a href="category.php" class="btn btn-light me-2">
                        <i class="fas fa-tags me-1"></i>Categories
                    </a>
                    <a href="brand.php" class="btn btn-light me-2">
                        <i class="fas fa-certificate me-1"></i>Brands
                    </a>
                    <a href="../login/logout.php" class="btn btn-outline-light">
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Add/Edit Product Form -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card product-card">
                    <div class="card-header">
                        <h5 class="mb-0" id="formTitle">
                            <i class="fas fa-plus-circle me-2"></i>Add New Product
                        </h5>
                    </div>
                    <div class="card-body">
                        <form id="productForm" enctype="multipart/form-data">
                            <input type="hidden" name="product_id" id="product_id">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="product_title" class="form-label">Product Title *</label>
                                        <input type="text" class="form-control" id="product_title" name="product_title" 
                                               placeholder="Enter product title" required maxlength="200">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="product_cat" class="form-label">Category *</label>
                                        <select class="form-select" id="product_cat" name="product_cat" required>
                                            <option value="">Select category</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="product_brand" class="form-label">Brand *</label>
                                        <select class="form-select" id="product_brand" name="product_brand" required>
                                            <option value="">Select brand</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="product_price" class="form-label">Price *</label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" class="form-control" id="product_price" name="product_price" 
                                                   placeholder="0.00" step="0.01" min="0" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="product_keywords" class="form-label">Keywords</label>
                                        <input type="text" class="form-control" id="product_keywords" name="product_keywords" 
                                               placeholder="keyword1, keyword2, ..." maxlength="100">
                                        <div class="form-text">Separate keywords with commas</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="product_desc" class="form-label">Description</label>
                                        <textarea class="form-control" id="product_desc" name="product_desc" 
                                                  rows="4" placeholder="Enter product description" maxlength="500"></textarea>
                                        <div class="form-text"><span id="descCharCount">0</span>/500 characters</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Product Image</label>
                                        <div class="image-upload-area" id="imageUploadArea">
                                            <input type="file" class="d-none" id="product_image" name="product_image" accept="image/*">
                                            <i class="fas fa-cloud-upload-alt fa-2x mb-2"></i>
                                            <p class="mb-0">Click to upload image</p>
                                            <small class="text-muted">JPEG, PNG, GIF, WebP (Max 5MB)</small>
                                            <img id="imagePreview" class="product-image-preview d-none" alt="Preview">
                                            <div id="currentImageInfo" class="mt-2 d-none"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between">
                                        <button type="button" class="btn btn-secondary" id="cancelBtn" style="display: none;">
                                            <i class="fas fa-times me-1"></i>Cancel Edit
                                        </button>
                                        <button type="submit" class="btn btn-add ms-auto">
                                            <i class="fas fa-save me-1"></i>Save Product
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Display -->
        <div class="row">
            <div class="col-12">
                <div id="productsContainer">
                    <div class="empty-state">
                        <i class="fas fa-spinner fa-spin"></i>
                        <p>Loading products...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/product.js"></script>
</body>
</html>

