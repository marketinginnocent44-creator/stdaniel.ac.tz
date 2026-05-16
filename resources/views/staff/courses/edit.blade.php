<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit Course - Staff Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/staff-dashboard.css') }}">
</head>
<body>
    @include('staff.partials.sidebar')

    <!-- Main Content -->
    <div class="main-content">
        @include('staff.partials.topbar', ['title' => 'Edit Course'])

        <!-- Content Area -->
        <div class="content-area">
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-edit"></i> Edit Course: {{ $course->name }}</h2>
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

                    <form action="{{ route('staff.courses.update', $course->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Course Name *</label>
                                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $course->name) }}" required>
                            </div>

                            <div class="form-group">
                                <label for="code">Course Code *</label>
                                <input type="text" id="code" name="code" class="form-control" value="{{ old('code', $course->code) }}" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="category_id">Category *</label>
                                <select id="category_id" name="category_id" class="form-control" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category_id', $course->category_id) == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="form-help">
                                    <i class="fas fa-info-circle"></i> Select the program category. <a href="{{ route('staff.categories.index') }}" target="_blank">Manage Categories</a>
                                </small>
                            </div>

                            <div class="form-group">
                                <label for="duration">Duration *</label>
                                <input type="text" id="duration" name="duration" class="form-control" value="{{ old('duration', $course->duration) }}" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" class="form-control" rows="4">{{ old('description', $course->description) }}</textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="order">Display Order</label>
                                <input type="number" id="order" name="order" class="form-control" value="{{ old('order', $course->order) }}" min="0">
                                <small style="color: #64748b;">Lower numbers appear first</small>
                            </div>

                            <div class="form-group">
                                <label for="image">Course Image</label>
                                @if($course->image)
                                <div class="current-image" style="margin-bottom: 10px;">
                                    <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->name }}" style="max-width: 200px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                    <p style="font-size: 0.875rem; color: #64748b; margin-top: 5px;">Current image</p>
                                </div>
                                @endif
                                <input type="file" id="image" name="image" class="form-control" accept="image/jpeg,image/jpg,image/png,image/gif">
                                <small style="color: #64748b; display: block; margin-top: 5px;">
                                    <i class="fas fa-info-circle"></i> Recommended dimensions: <strong>600x400px</strong> (3:2 ratio)<br>
                                    <span style="font-size: 0.85em; color: #94a3b8;">Accepted formats: JPEG, JPG, PNG, GIF | Max size: 2MB | Leave empty to keep current image</span>
                                </small>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $course->is_active) ? 'checked' : '' }}>
                                <span>Active (visible on website)</span>
                            </label>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-primary">
                                <i class="fas fa-save"></i> Update Course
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
