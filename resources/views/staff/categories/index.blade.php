<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Categories - Staff Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/staff-dashboard.css') }}">
</head>
<body>
    @include('staff.partials.sidebar')

    <!-- Main Content -->
    <div class="main-content">
        @include('staff.partials.topbar', ['title' => 'Course Categories'])

        <!-- Content Area -->
        <div class="content-area">
            @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-th-large"></i> Manage Categories</h2>
                    <a href="{{ route('staff.categories.create') }}" class="btn-primary">
                        <i class="fas fa-plus"></i> Add New Category
                    </a>
                </div>

                <div class="card-body">
                    @if($categories->count() > 0)
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Icon</th>
                                    <th>Name</th>
                                    <th>Slug</th>
                                    <th>Courses</th>
                                    <th>Order</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categories as $category)
                                <tr>
                                    <td>
                                        <div class="category-icon-display" style="font-size: 24px; color: #2563eb;">
                                            <i class="fas {{ $category->icon }}"></i>
                                        </div>
                                    </td>
                                    <td><strong>{{ $category->name }}</strong></td>
                                    <td><code>{{ $category->slug }}</code></td>
                                    <td>
                                        <span class="badge badge-info">
                                            {{ $category->courses_count }} {{ Str::plural('course', $category->courses_count) }}
                                        </span>
                                    </td>
                                    <td>{{ $category->order }}</td>
                                    <td>
                                        <form action="{{ route('staff.categories.toggle', $category->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn-toggle {{ $category->is_active ? 'active' : 'inactive' }}">
                                                @if($category->is_active)
                                                    <i class="fas fa-check-circle"></i> Active
                                                @else
                                                    <i class="fas fa-times-circle"></i> Inactive
                                                @endif
                                            </button>
                                        </form>
                                    </td>
                                    <td class="actions">
                                        <a href="{{ route('staff.categories.edit', $category->id) }}" class="btn-edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        @if($category->courses_count == 0)
                                        <form action="{{ route('staff.categories.destroy', $category->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                        @else
                                        <button class="btn-delete" disabled title="Cannot delete category with courses" style="opacity: 0.5; cursor: not-allowed;">
                                            <i class="fas fa-lock"></i>
                                        </button>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="empty-state">
                        <i class="fas fa-th-large"></i>
                        <h3>No Categories Found</h3>
                        <p>Start by adding your first category.</p>
                        <a href="{{ route('staff.categories.create') }}" class="btn-primary">
                            <i class="fas fa-plus"></i> Add Category
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/staff-dashboard.js') }}"></script>
</body>
</html>
