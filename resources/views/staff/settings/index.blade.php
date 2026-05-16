<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Website Settings - Staff Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/staff-dashboard.css') }}">
</head>
<body>
    @include('staff.partials.sidebar')

    <!-- Main Content -->
    <div class="main-content">
        @include('staff.partials.topbar', ['title' => 'Website Settings'])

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
                    <h2><i class="fas fa-cog"></i> Manage Website Content</h2>
                </div>
                <div class="card-body">
                    <p style="margin-bottom: 2rem; color: #64748b;">
                        Edit your website content, images, and text from here. Changes will be reflected immediately on the public website.
                    </p>

                    <div class="settings-grid">
                        @foreach($settings as $group => $groupSettings)
                        <div class="setting-group-card">
                            <div class="setting-group-header">
                                <div>
                                    <h3>
                                        @if($group === 'general')
                                            <i class="fas fa-info-circle"></i> General Information
                                        @elseif($group === 'banner')
                                            <i class="fas fa-bullhorn"></i> Banner
                                        @elseif($group === 'hero')
                                            <i class="fas fa-image"></i> Hero Section
                                        @elseif($group === 'about')
                                            <i class="fas fa-building"></i> About Section
                                        @elseif($group === 'programs')
                                            <i class="fas fa-graduation-cap"></i> Programs
                                        @elseif($group === 'facilities')
                                            <i class="fas fa-building-columns"></i> Facilities
                                        @elseif($group === 'contact')
                                            <i class="fas fa-phone"></i> Contact Information
                                        @else
                                            <i class="fas fa-folder"></i> {{ ucfirst($group) }}
                                        @endif
                                    </h3>
                                    <p>{{ $groupSettings->count() }} settings</p>
                                </div>
                                <a href="{{ route('staff.settings.edit', $group) }}" class="btn-primary">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </div>

                            <div class="setting-preview">
                                @foreach($groupSettings->take(3) as $setting)
                                <div class="preview-item">
                                    <span class="preview-label">{{ $setting->label }}:</span>
                                    @if($setting->type === 'image')
                                        <span class="preview-value">
                                            @if($setting->value)
                                                <img src="{{ asset('storage/' . $setting->value) }}" alt="{{ $setting->label }}" style="height: 30px; border-radius: 4px;">
                                            @else
                                                <span style="color: #94a3b8;">No image</span>
                                            @endif
                                        </span>
                                    @else
                                        <span class="preview-value">{{ Str::limit($setting->value, 50) }}</span>
                                    @endif
                                </div>
                                @endforeach
                                @if($groupSettings->count() > 3)
                                <div class="preview-more">
                                    +{{ $groupSettings->count() - 3 }} more settings
                                </div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/staff-dashboard.js') }}"></script>
    <style>
        .settings-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
        }

        .setting-group-card {
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .setting-group-card:hover {
            border-color: #2563eb;
            box-shadow: 0 5px 20px rgba(37, 99, 235, 0.1);
        }

        .setting-group-header {
            background: white;
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e2e8f0;
        }

        .setting-group-header h3 {
            font-size: 1.1rem;
            color: #1e293b;
            margin-bottom: 0.25rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .setting-group-header p {
            font-size: 0.875rem;
            color: #64748b;
            margin: 0;
        }

        .setting-preview {
            padding: 1.5rem;
        }

        .preview-item {
            display: flex;
            justify-content: space-between;
            padding: 0.6rem 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .preview-item:last-child {
            border-bottom: none;
        }

        .preview-label {
            font-weight: 500;
            color: #64748b;
            font-size: 0.875rem;
        }

        .preview-value {
            color: #1e293b;
            font-size: 0.875rem;
            text-align: right;
        }

        .preview-more {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            color: #64748b;
            font-size: 0.875rem;
        }
    </style>
</body>
</html>
