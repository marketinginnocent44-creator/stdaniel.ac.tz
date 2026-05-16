<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit Category - Staff Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/staff-dashboard.css') }}">
</head>
<body>
    @include('staff.partials.sidebar')

    <!-- Main Content -->
    <div class="main-content">
        @include('staff.partials.topbar', ['title' => 'Edit Category'])

        <!-- Content Area -->
        <div class="content-area">
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-edit"></i> Edit Category: {{ $category->name }}</h2>
                    <a href="{{ route('staff.categories.index') }}" class="btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Categories
                    </a>
                </div>

                <div class="card-body">
                    <form action="{{ route('staff.categories.update', $category->id) }}" method="POST" class="form-modern">
                        @csrf
                        @method('PUT')

                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Category Name *</label>
                                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
                                @error('name')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="slug">Slug *</label>
                                <input type="text" id="slug" name="slug" class="form-control" value="{{ old('slug', $category->slug) }}" required>
                                <small class="form-help">
                                    <i class="fas fa-info-circle"></i> URL-friendly identifier
                                </small>
                                @error('slug')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="icon">Icon (Font Awesome) *</label>
                                <div style="display: flex; gap: 10px; align-items: center;">
                                    <input type="text" id="icon" name="icon" class="form-control" value="{{ old('icon', $category->icon) }}" required style="flex: 1;">
                                    <div class="icon-preview" style="font-size: 32px; color: #2563eb; width: 40px; text-align: center;">
                                        <i class="fas {{ $category->icon }}" id="iconPreview"></i>
                                    </div>
                                </div>
                                <small class="form-help">
                                    <i class="fas fa-info-circle"></i> Enter Font Awesome class name. 
                                    <a href="https://fontawesome.com/icons" target="_blank">Browse Icons</a>
                                </small>
                                @error('icon')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="order">Display Order</label>
                                <input type="number" id="order" name="order" class="form-control" value="{{ old('order', $category->order) }}" min="0">
                                <small class="form-help">
                                    <i class="fas fa-info-circle"></i> Lower numbers appear first
                                </small>
                                @error('order')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $category->description) }}</textarea>
                            @error('description')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                                <span>Active (visible on website)</span>
                            </label>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-primary">
                                <i class="fas fa-save"></i> Update Category
                            </button>
                            <a href="{{ route('staff.categories.index') }}" class="btn-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/staff-dashboard.js') }}"></script>
    <script>
        // Icon preview
        document.getElementById('icon').addEventListener('input', function() {
            const iconPreview = document.getElementById('iconPreview');
            iconPreview.className = 'fas ' + this.value;
        });
    </script>
</body>
</html>
