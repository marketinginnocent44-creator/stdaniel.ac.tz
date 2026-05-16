<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Add New Category - Staff Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/staff-dashboard.css') }}">
</head>
<body>
    @include('staff.partials.sidebar')

    <!-- Main Content -->
    <div class="main-content">
        @include('staff.partials.topbar', ['title' => 'Add New Category'])

        <!-- Content Area -->
        <div class="content-area">
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-plus-circle"></i> Create Category</h2>
                    <a href="{{ route('staff.categories.index') }}" class="btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Categories
                    </a>
                </div>

                <div class="card-body">
                    <form action="{{ route('staff.categories.store') }}" method="POST" class="form-modern">
                        @csrf

                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Category Name *</label>
                                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" placeholder="e.g., Engineering, Business, Science" required>
                                @error('name')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="slug">Slug</label>
                                <input type="text" id="slug" name="slug" class="form-control" value="{{ old('slug') }}" placeholder="Auto-generated if left empty">
                                <small class="form-help">
                                    <i class="fas fa-info-circle"></i> URL-friendly identifier (auto-generated from name if empty)
                                </small>
                                @error('slug')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="icon">Icon (Font Awesome) *</label>
                                <input type="text" id="icon" name="icon" class="form-control" value="{{ old('icon') }}" placeholder="e.g., fa-laptop-code, fa-briefcase" required>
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
                                <input type="number" id="order" name="order" class="form-control" value="{{ old('order', 0) }}" min="0">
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
                            <textarea id="description" name="description" class="form-control" rows="3" placeholder="Brief description of this category">{{ old('description') }}</textarea>
                            @error('description')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                <span>Active (visible on website)</span>
                            </label>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-primary">
                                <i class="fas fa-save"></i> Create Category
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
        // Auto-generate slug from name
        document.getElementById('name').addEventListener('input', function() {
            const slugField = document.getElementById('slug');
            if (!slugField.value || slugField.dataset.auto !== 'false') {
                slugField.value = this.value
                    .toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-+|-+$/g, '');
                slugField.dataset.auto = 'true';
            }
        });

        document.getElementById('slug').addEventListener('input', function() {
            this.dataset.auto = 'false';
        });
    </script>
</body>
</html>
