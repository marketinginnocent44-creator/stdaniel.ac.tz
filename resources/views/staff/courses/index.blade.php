<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manage Courses - Staff Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/staff-dashboard.css') }}">
</head>
<body>
    @include('staff.partials.sidebar')

    <!-- Main Content -->
    <div class="main-content">
        @include('staff.partials.topbar', ['title' => 'Manage Courses'])

        <!-- Content Area -->
        <div class="content-area">
            @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-book"></i> All Courses</h2>
                    <a href="{{ route('staff.courses.create') }}" class="btn-primary">
                        <i class="fas fa-plus"></i> Add New Course
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Course Code</th>
                                    <th>Course Name</th>
                                    <th>Category</th>
                                    <th>Duration</th>
                                    <th>Order</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($courses as $course)
                                <tr>
                                    <td>
                                        @if($course->image)
                                            <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->name }}" style="width: 60px; height: 45px; object-fit: cover; border-radius: 6px;">
                                        @else
                                            <div style="width: 60px; height: 45px; background: #e2e8f0; border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-book" style="color: #94a3b8;"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td><strong>{{ $course->code }}</strong></td>
                                    <td>{{ $course->name }}</td>
                                    <td>
                                        @if($course->category)
                                        <span class="badge badge-{{ $course->category->slug }}">
                                            <i class="fas {{ $course->category->icon }}"></i> {{ $course->category->name }}
                                        </span>
                                        @else
                                        <span class="badge badge-secondary">No Category</span>
                                        @endif
                                    </td>
                                    <td>{{ $course->duration }}</td>
                                    <td>{{ $course->order }}</td>
                                    <td>
                                        <form action="{{ route('staff.courses.toggle', $course->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn-toggle {{ $course->is_active ? 'active' : 'inactive' }}">
                                                @if($course->is_active)
                                                    <i class="fas fa-check-circle"></i> Active
                                                @else
                                                    <i class="fas fa-times-circle"></i> Inactive
                                                @endif
                                            </button>
                                        </form>
                                    </td>
                                    <td class="actions-cell">
                                        <a href="{{ route('staff.courses.edit', $course->id) }}" class="btn-edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('staff.courses.destroy', $course->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this course?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">No courses found. <a href="{{ route('staff.courses.create') }}">Add your first course</a></td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($courses->hasPages())
                    <div class="pagination-wrapper">
                        {{ $courses->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/staff-dashboard.js') }}"></script>
    <style>
        .badge {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-engineering { background: #dbeafe; color: #1e40af; }
        .badge-business { background: #fef3c7; color: #92400e; }
        .badge-science { background: #d1fae5; color: #065f46; }
        .badge-arts { background: #fce7f3; color: #9f1239; }

        .btn-toggle {
            padding: 6px 12px;
            border-radius: 6px;
            border: none;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-toggle.active {
            background: #d1fae5;
            color: #065f46;
        }

        .btn-toggle.inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .btn-toggle:hover {
            opacity: 0.8;
        }

        .actions-cell {
            display: flex;
            gap: 8px;
        }

        .btn-edit, .btn-delete {
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 0.875rem;
        }

        .btn-edit {
            background: #dbeafe;
            color: #1e40af;
        }

        .btn-edit:hover {
            background: #bfdbfe;
        }

        .btn-delete {
            background: #fee2e2;
            color: #991b1b;
        }

        .btn-delete:hover {
            background: #fecaca;
        }

        .text-center {
            text-align: center;
            padding: 2rem;
            color: #64748b;
        }
    </style>
</body>
</html>
