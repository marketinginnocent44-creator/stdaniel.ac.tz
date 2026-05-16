<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Add News - Staff Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/staff-dashboard.css') }}">
</head>
<body>
    @include('staff.partials.sidebar')

    <div class="main-content">
        @include('staff.partials.topbar', ['title' => 'Add News'])

        <div class="content-area">
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-plus"></i> Create News</h2>
                    <a href="{{ route('staff.news.index') }}" class="btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to News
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

                    <form action="{{ route('staff.news.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <label for="title">Title *</label>
                            <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="content">Content *</label>
                            <textarea id="content" name="content" class="form-control" rows="8" required>{{ old('content') }}</textarea>
                            <small style="color: #64748b;">Full news content and details</small>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="image">News Image</label>
                                <input type="file" id="image" name="image" class="form-control" accept="image/jpeg,image/jpg,image/png,image/gif">
                                <small style="color: #64748b; display: block; margin-top: 5px;">
                                    <i class="fas fa-info-circle"></i> Recommended: <strong>800x600px</strong> (4:3 ratio)<br>
                                    <span style="font-size: 0.85em; color: #94a3b8;">Max size: 2MB | JPEG, PNG, GIF</span>
                                </small>
                            </div>

                            <div class="form-group">
                                <label for="document">Attachment Document</label>
                                <input type="file" id="document" name="document" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx">
                                <small style="color: #64748b; display: block; margin-top: 5px;">
                                    <i class="fas fa-info-circle"></i> Optional document for download<br>
                                    <span style="font-size: 0.85em; color: #94a3b8;">Max size: 5MB | PDF, DOC, XLS, PPT formats</span>
                                </small>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="document_name">Document Display Name</label>
                            <input type="text" id="document_name" name="document_name" class="form-control" value="{{ old('document_name') }}" placeholder="e.g., Admission Guidelines 2025">
                            <small style="color: #64748b;">Optional: Custom name for the document (defaults to filename)</small>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="published_at">Publish Date & Time *</label>
                                <input type="datetime-local" id="published_at" name="published_at" class="form-control" value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}" required>
                                <small style="color: #64748b;">When this news should appear on the website</small>
                            </div>

                            <div class="form-group">
                                <label for="expires_at">Expiry Date & Time</label>
                                <input type="datetime-local" id="expires_at" name="expires_at" class="form-control" value="{{ old('expires_at') }}">
                                <small style="color: #64748b;">Optional: Auto-hide after this date</small>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="order">Display Order</label>
                                <input type="number" id="order" name="order" class="form-control" value="{{ old('order', 0) }}" min="0">
                                <small style="color: #64748b;">Lower numbers appear first</small>
                            </div>

                            <div class="form-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                    <span>Active (visible on website)</span>
                                </label>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-primary">
                                <i class="fas fa-save"></i> Create News
                            </button>
                            <a href="{{ route('staff.news.index') }}" class="btn-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
