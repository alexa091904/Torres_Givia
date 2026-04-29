@extends('layouts.app')

@section('title', 'Add New Product')

@section('content')
<div class="py-6">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-2xl font-bold text-gray-800">Add New Product</h2>
            </div>

            <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="p-6 space-y-6">
                    <!-- Product Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Product Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                               class="w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description *</label>
                        <textarea name="description" rows="5" required
                                  class="w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500">{{ old('description') }}</textarea>
                        @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Price & Stock (two columns) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Price ($) *</label>
                            <input type="number" step="0.01" name="price" value="{{ old('price') }}" required
                                   class="w-full rounded-lg border-gray-300">
                            @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Stock Quantity *</label>
                            <input type="number" name="stock" value="{{ old('stock') }}" required
                                   class="w-full rounded-lg border-gray-300">
                            @error('stock') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Category -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Category *</label>
                        <select name="category_id" id="category_select" required class="w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500">
                            <option value="">Select Category</option>
                            @foreach($categories ?? [] as $category)
                                <option value="{{ $category->id }}" 
                                        data-description="{{ $category->description }}"
                                        data-slug="{{ $category->slug }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <div id="category_hint" class="mt-2 text-xs text-gray-500 italic hidden"></div>
                        @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- SKU (optional) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">SKU (optional)</label>
                        <input type="text" name="sku" value="{{ old('sku') }}" 
                               class="w-full rounded-lg border-gray-300">
                        @error('sku') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Image Upload (two options) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Product Image</label>
                        <div class="space-y-3">
                            <div>
                                <label class="text-sm text-gray-600">Upload image file:</label>
                                <input type="file" name="image" accept="image/*" class="mt-1">
                                <p class="text-xs text-gray-500 mt-1">Max 2MB (JPEG, PNG, JPG, GIF)</p>
                            </div>
                            <div class="border-t pt-3">
                                <label class="text-sm text-gray-600">Or paste image URL (e.g., /images/yourfile.png):</label>
                                <input type="url" name="image_url" value="{{ old('image_url') }}" 
                                       class="mt-1 w-full rounded-lg border-gray-300" 
                                       placeholder="/images/product.png or https://...">
                            </div>
                        </div>
                        @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        @error('image_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Active status -->
                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" value="1" checked 
                               class="rounded border-gray-300 text-purple-600">
                        <label for="is_active" class="ml-2 text-sm text-gray-700">Active (visible on site)</label>
                    </div>
                </div>

                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end gap-3">
                    <a href="{{ route('products.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                        Cancel
                    </a>
                    <button type="submit" class="px-4 py-2 btn-gradient text-white rounded-lg">
                        <i class="fas fa-save mr-1"></i> Create Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .btn-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        transition: all 0.3s ease;
    }
    .btn-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const categorySelect = document.getElementById('category_select');
        const categoryHint = document.getElementById('category_hint');

        function updateCategoryHint() {
            const selectedOption = categorySelect.options[categorySelect.selectedIndex];
            const description = selectedOption.getAttribute('data-description');
            
            if (description) {
                categoryHint.textContent = 'Hint: ' + description;
                categoryHint.classList.remove('hidden');
            } else {
                categoryHint.classList.add('hidden');
            }
        }

        categorySelect.addEventListener('change', updateCategoryHint);
        
        // Run on load if there's an old value
        if (categorySelect.value) {
            updateCategoryHint();
        }
    });
</script>
@endsection