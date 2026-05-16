<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit {{ ucfirst($group) }} Settings - Staff Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/staff-dashboard.css') }}">
</head>
<body>
    @include('staff.partials.sidebar')

    <!-- Main Content -->
    <div class="main-content">
        @include('staff.partials.topbar', ['title' => 'Edit ' . ucfirst($group) . ' Settings'])

        <!-- Content Area -->
        <div class="content-area">
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-edit"></i> {{ ucfirst($group) }} Settings</h2>
                    <a href="{{ route('staff.settings.index') }}" class="btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Settings
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('staff.settings.update', $group) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        @foreach($settings as $setting)
                        <div class="form-group-setting">
                            <label for="{{ $setting->key }}">
                                {{ $setting->label }}
                                @if($setting->type === 'image')
                                    <span style="color: #64748b; font-weight: 400; font-size: 0.875rem;">(Image)</span>
                                @endif
                            </label>

                            @if($setting->type === 'textarea')
                                <textarea 
                                    id="{{ $setting->key }}" 
                                    name="{{ $setting->key }}" 
                                    class="form-control"
                                    rows="4"
                                >{{ $setting->value }}</textarea>

                            @elseif($setting->type === 'image')
                                <div class="image-upload-wrapper">
                                    @if($setting->value)
                                    <div class="current-image">
                                        <img src="{{ asset('storage/' . $setting->value) }}" alt="{{ $setting->label }}">
                                        <p class="image-name">{{ basename($setting->value) }}</p>
                                    </div>
                                    @endif
                                    <input 
                                        type="file" 
                                        id="{{ $setting->key }}" 
                                        name="{{ $setting->key }}"
                                        class="form-control"
                                        accept="image/*"
                                    >
                                    <p class="help-text">
                                        <i class="fas fa-info-circle"></i>
                                        Recommended size: 
                                        @if(str_contains($setting->key, 'hero'))
                                            1920x1080px
                                        @elseif(str_contains($setting->key, 'about'))
                                            800x600px
                                        @elseif(str_contains($setting->key, 'program'))
                                            400x300px
                                        @elseif(str_contains($setting->key, 'facility'))
                                            600x400px
                                        @else
                                            Any size
                                        @endif
                                    </p>
                                </div>

                            @elseif($setting->type === 'number')
                                <input 
                                    type="number" 
                                    id="{{ $setting->key }}" 
                                    name="{{ $setting->key }}"
                                    class="form-control"
                                    value="{{ $setting->value }}"
                                >

                            @else
                                <input 
                                    type="text" 
                                    id="{{ $setting->key }}" 
                                    name="{{ $setting->key }}"
                                    class="form-control"
                                    value="{{ $setting->value }}"
                                    @if($setting->key === 'site_icon')
                                        placeholder="e.g., fa-graduation-cap, fa-university, fa-school"
                                    @endif
                                >
                                @if($setting->key === 'site_icon')
                                    <small class="form-help">
                                        <i class="fas fa-info-circle"></i> 
                                        Use Font Awesome icon class names (e.g., fa-graduation-cap). 
                                        <a href="https://fontawesome.com/icons" target="_blank">Browse icons</a>
                                    </small>
                                @endif
                            @endif
                        </div>
                        @endforeach

                        <div class="form-actions">
                            <button type="submit" class="btn-primary">
                                <i class="fas fa-save"></i> Save Changes
                            </button>
                            <a href="{{ route('staff.settings.index') }}" class="btn-secondary">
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
        // Image preview on file select
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const wrapper = this.closest('.image-upload-wrapper');
                    let preview = wrapper.querySelector('.preview-image');
                    
                    if (!preview) {
                        preview = document.createElement('div');
                        preview.className = 'preview-image';
                        wrapper.insertBefore(preview, this);
                    }
                    
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview"><p>New image preview</p>';
                    }
                    reader.readAsDataURL(file);
                }
            });
        });
    </script>
    <style>
        .form-group-setting {
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .form-group-setting:last-of-type {
            border-bottom: none;
        }

        .form-group-setting label {
            display: block;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.75rem;
            font-size: 1rem;
        }

        .image-upload-wrapper {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .current-image, .preview-image {
            background: #f8fafc;
            border: 2px dashed #cbd5e1;
            border-radius: 8px;
            padding: 1.5rem;
            text-align: center;
        }

        .current-image {
            background: #fff;
            border: 2px solid #e2e8f0;
        }

        .preview-image {
            border-color: #10b981;
            background: #f0fdf4;
        }

        .current-image img, .preview-image img {
            max-width: 100%;
            max-height: 400px;
            width: auto;
            height: auto;
            border-radius: 8px;
            margin: 0 auto;
            display: block;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .image-name {
            margin-top: 1rem;
            font-size: 0.875rem;
            color: #64748b;
            font-weight: 500;
        }

        .current-image::before {
            content: 'Current Image';
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            color: #3b82f6;
            text-transform: uppercase;
            margin-bottom: 1rem;
            letter-spacing: 0.05em;
        }

        .preview-image p {
            margin-top: 1rem;
            color: #10b981;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .preview-image::before {
            content: '✓ New Image Selected';
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            color: #10b981;
            text-transform: uppercase;
            margin-bottom: 1rem;
            letter-spacing: 0.05em;
        }

        .help-text {
            font-size: 0.875rem;
            color: #64748b;
            margin: 0;
        }

        .form-actions {
            margin-top: 2rem;
            display: flex;
            gap: 1rem;
        }
    </style>
</body>
</html>
