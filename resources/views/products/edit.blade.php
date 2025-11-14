@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h2>Edit Product: {{ $product->product_id }}</h2>
            </div>
            <div class="card-body">
                <form id="productForm" action="{{ route('products.update', $product->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Product Name *</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ $product->name }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3">{{ $product->description }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="price" class="form-label">Price *</label>
                                <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" value="{{ $product->price }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="stock" class="form-label">Stock</label>
                                <input type="number" class="form-control" id="stock" name="stock" min="0" value="{{ $product->stock }}">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Current Image</label>
                        <div>
                            <img src="{{ $product->image }}" alt="{{ $product->name }}" class="product-image">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="imageUpload" class="form-label">Update Product Image</label>
                        <input type="file" class="form-control" id="imageUpload" accept="image/*">
                        <input type="hidden" id="image" name="image" value="{{ $product->image }}">
                        <div class="form-text">Select a new image to update (optional)</div>
                    </div>

                    <div class="mb-3">
                        <div id="imagePreview" class="mt-2" style="display: none;">
                            <img id="preview" src="" alt="Preview" class="product-image">
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Update Product</button>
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
});
</script>
@endsection
