<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Add New Course - Staff Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/staff-dashboard.css') }}">
</head>
<body>
    @include('staff.partials.sidebar')

    <!-- Main Content -->
    <div class="main-content">
        @include('staff.partials.topbar', ['title' => 'Add New Course'])

        <!-- Content Area -->
        <div class="content-area">
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-plus"></i> Create New Course</h2>
                    <a href="{{ route('staff.courses.index') }}" class="btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Courses
                    </a>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                    <div class="alert alert-error">
                        <ul style="margin: 0; padding-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('staff.courses.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Course Name *</label>
                                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
                            </div>

                            <div class="form-group">
                                <label for="code">Course Code *</label>
                                <input type="text" id="code" name="code" class="form-control" value="{{ old('code') }}" placeholder="e.g., CS101" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="category_id">Category *</label>
                                <select id="category_id" name="category_id" class="form-control" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                            <i class="fas {{ $cat->icon }}"></i> {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="form-help">
                                    <i class="fas fa-info-circle"></i> Select the program category. <a href="{{ route('staff.categories.index') }}" target="_blank">Manage Categories</a>
                                </small>
                            </div>

                            <div class="form-group">
                                <label for="duration">Duration *</label>
                                <input type="text" id="duration" name="duration" class="form-control" value="{{ old('duration') }}" placeholder="e.g., 4 Years" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" class="form-control" rows="4" placeholder="Enter course description...">{{ old('description') }}</textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="order">Display Order</label>
                                <input type="number" id="order" name="order" class="form-control" value="{{ old('order', 0) }}" min="0">
                                <small style="color: #64748b;">Lower numbers appear first</small>
                            </div>

                            <div class="form-group">
                                <label for="image">Course Image</label>
                                <input type="file" id="image" name="image" class="form-control" accept="image/jpeg,image/jpg,image/png,image/gif">
                                <small style="color: #64748b; display: block; margin-top: 5px;">
                                    <i class="fas fa-info-circle"></i> Recommended dimensions: <strong>600x400px</strong> (3:2 ratio)<br>
                                    <span style="font-size: 0.85em; color: #94a3b8;">Accepted formats: JPEG, JPG, PNG, GIF | Max size: 2MB</span>
                                </small>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                <span>Active (visible on website)</span>
                            </label>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-primary">
                                <i class="fas fa-save"></i> Create Course
                            </button>
                            <a href="{{ route('staff.courses.index') }}" class="btn-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/staff-dashboard.js') }}"></script>
    <style>
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            font-weight: 500;
        }

        .checkbox-label input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</body>
</html>
