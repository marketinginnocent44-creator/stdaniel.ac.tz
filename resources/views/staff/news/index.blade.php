<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>News & Announcements - Staff Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/staff-dashboard.css') }}">
</head>
<body>
    @include('staff.partials.sidebar')

    <div class="main-content">
        @include('staff.partials.topbar', ['title' => 'News & Announcements'])

        <div class="content-area">
            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-newspaper"></i> News & Announcements</h2>
                    <a href="{{ route('staff.news.create') }}" class="btn-primary">
                        <i class="fas fa-plus"></i> Add News
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Published</th>
                                    <th>Expires</th>
                                    <th>Image</th>
                                    <th>Document</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($news as $item)
                                <tr>
                                    <td><strong>{{ $item->title }}</strong></td>
                                    <td>{{ $item->published_at->format('M d, Y H:i') }}</td>
                                    <td>{{ $item->expires_at ? $item->expires_at->format('M d, Y H:i') : 'No expiry' }}</td>
                                    <td>
                                        @if($item->image)
                                            <i class="fas fa-image" style="color: #10b981;"></i> Yes
                                        @else
                                            <i class="fas fa-times" style="color: #94a3b8;"></i> No
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->document)
                                            <i class="fas fa-file" style="color: #3b82f6;"></i> {{ $item->document_name }}
                                        @else
                                            <i class="fas fa-times" style="color: #94a3b8;"></i> No
                                        @endif
                                    </td>
                                    <td>
                                        <button onclick="toggleStatus({{ $item->id }})" class="btn-toggle" data-id="{{ $item->id }}">
                                            <span class="status-badge status-{{ $item->is_active ? 'active' : 'inactive' }}" id="status-{{ $item->id }}">
                                                {{ $item->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </button>
                                    </td>
                                    <td class="actions">
                                        <a href="{{ route('staff.news.edit', $item->id) }}" class="btn-edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('staff.news.destroy', $item->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this news?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 40px; color: #64748b;">
                                        <i class="fas fa-newspaper" style="font-size: 48px; margin-bottom: 16px; opacity: 0.3;"></i>
                                        <p>No news yet. Click "Add News" to create your first announcement.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($news->hasPages())
                    <div class="pagination-wrapper">
                        {{ $news->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleStatus(id) {
            fetch(`/staff/news/${id}/toggle`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                const statusBadge = document.getElementById(`status-${id}`);
                if (data.is_active) {
                    statusBadge.textContent = 'Active';
                    statusBadge.className = 'status-badge status-active';
                } else {
                    statusBadge.textContent = 'Inactive';
                    statusBadge.className = 'status-badge status-inactive';
                }
            });
        }
    </script>
</body>
</html>
