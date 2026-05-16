<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Student Registrations - Staff Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/staff-dashboard.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('staff.partials.sidebar')

    <!-- Main Content -->
    <div class="main-content">
        @include('staff.partials.topbar', ['title' => 'Student Registrations'])

        <!-- Content Area -->
        <div class="content-area">
            @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            <!-- Filters -->
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-filter"></i> Filters</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('staff.registrations') }}" method="GET" class="filter-form">
                        <div class="filter-grid">
                            <div class="form-group">
                                <label>Search</label>
                                <input type="text" name="search" class="form-control" placeholder="Name, email, phone..." value="{{ request('search') }}">
                            </div>
                            <div class="form-group">
                                <label>Course</label>
                                <select name="course_id" class="form-control">
                                    <option value="">All Courses</option>
                                    @foreach($courses as $course)
                                    <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>
                                        {{ $course->code }} - {{ $course->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Date</label>
                                <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                            </div>
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="">All Statuses</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Accepted</option>
                                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                            </div>
                            <div class="form-group" style="display: flex; align-items: flex-end; gap: 10px;">
                                <button type="submit" class="btn-primary">
                                    <i class="fas fa-search"></i> Search
                                </button>
                                <button type="reset" class="btn-secondary" onclick="window.location.href='{{ route('staff.registrations') }}'">
                                    <i class="fas fa-redo"></i> Reset
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            @if(session('error'))
            <div class="alert alert-danger" style="margin-bottom: 20px; background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; display: flex; align-items: center; gap: 10px; border: 1px solid #fecaca;">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            <!-- Registrations Table -->
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-users"></i> All Registrations ({{ $registrations->total() }})</h2>
                    <a href="{{ route('staff.registrations.export') }}" class="btn-success">
                        <i class="fas fa-download"></i> Export CSV
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Course</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($registrations as $registration)
                                <tr>
                                    <td>
                                        @if($registration->student_id)
                                            <span style="font-weight: 600; color: #0284c7;">{{ $registration->student_id }}</span>
                                        @else
                                            #{{ $registration->id }}
                                        @endif
                                    </td>
                                    <td style="display: flex; align-items: center; gap: 10px;">
                                        @if($registration->profile_photo)
                                            <img src="{{ asset('storage/' . $registration->profile_photo) }}" alt="" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 1px solid #e2e8f0;">
                                        @else
                                            <div style="width: 32px; height: 32px; border-radius: 50%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; color: #94a3b8; border: 1px solid #e2e8f0;">
                                                <i class="fas fa-user" style="font-size: 14px;"></i>
                                            </div>
                                        @endif
                                        <span>{{ $registration->first_name }} {{ $registration->last_name }}</span>
                                    </td>
                                    <td>{{ $registration->email }}</td>
                                    <td>{{ $registration->phone }}</td>
                                    <td>
                                        @if($registration->course)
                                            <span class="badge" title="{{ $registration->course->name }}">
                                                <i class="fas fa-graduation-cap"></i> {{ $registration->course->code }}
                                            </span>
                                        @else
                                            <span class="badge">{{ $registration->program }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($registration->status === 'accepted')
                                            <span class="badge" style="background: #059669;">Accepted</span>
                                        @elseif($registration->status === 'rejected')
                                            <span class="badge" style="background: #dc2626;">Rejected</span>
                                        @else
                                            <span class="badge" style="background: #d97706;">Pending</span>
                                        @endif
                                    </td>
                                    <td>{{ $registration->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <div style="display: flex; gap: 5px;">
                                            <a href="{{ route('staff.registration.view', $registration->id) }}" class="btn-action" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            @if($registration->status === 'pending' && (session('staff_role') === 'admission' || session('staff_role') === 'admin'))
                                                <form action="{{ route('staff.registration.accept', $registration->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to ACCEPT this student?');">
                                                    @csrf
                                                    <button type="submit" class="btn-action" style="background: #10b981; color: white;" title="Accept Admission">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                                
                                                <form action="{{ route('staff.registration.reject', $registration->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to REJECT this student?');">
                                                    @csrf
                                                    <button type="submit" class="btn-action" style="background: #ef4444; color: white;" title="Reject Admission">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            <form action="{{ route('staff.registration.delete', $registration->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this registration?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action btn-danger" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" style="text-align: center; padding: 2rem; color: #94a3b8;">
                                        No registrations found
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($registrations->hasPages())
                    <div class="pagination-wrapper">
                        {{ $registrations->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/staff-dashboard.js') }}"></script>
</body>
</html>
