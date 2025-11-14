@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h2>Create New Product</h2>
            </div>
            <div class="card-body">
                <form id="productForm" action="{{ route('products.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Product Name *</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="price" class="form-label">Price *</label>
                                <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="stock" class="form-label">Stock</label>
                                <input type="number" class="form-control" id="stock" name="stock" min="0" value="0">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="imageUpload" class="form-label">Product Image *</label>
                        <input type="file" class="form-control" id="imageUpload" accept="image/*">
                        <input type="hidden" id="image" name="image" required>
                        <div class="form-text">Select an image for the product (will be stored locally)</div>
                    </div>

                    <div class="mb-3">
                        <div id="imagePreview" class="mt-2" style="display: none;">
                            <img id="preview" src="" alt="Preview" class="product-image">
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Create Product</button>
                        <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const imageUpload = document.getElementById('imageUpload');
    const imagePreview = document.getElementById('imagePreview');
    const preview = document.getElementById('preview');
    const imageInput = document.getElementById('image');

    imageUpload.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                // Store image data in localStorage
                const imageData = e.target.result;
                const imageKey = 'product_image_' + Date.now();
                localStorage.setItem(imageKey, imageData);
                
                // Set the image data to hidden input
                imageInput.value = imageData;
                
                // Show preview
                preview.src = imageData;
                imagePreview.style.display = 'block';
            };
            
            reader.readAsDataURL(file);
        }
    });

    // Form validation
    document.getElementById('productForm').addEventListener('submit', function(e) {
        if (!imageInput.value) {
            e.preventDefault();
            alert('Please select an image for the product.');
        }
    });
});
</script>
@endsection
