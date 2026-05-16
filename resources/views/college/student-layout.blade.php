<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Student Portal - ST. DANIEL VTC</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/college.css') }}">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --success: #059669;
            --warning: #d97706;
            --danger: #dc2626;
            --sidebar-width: 280px;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f8fafc; }

        .sd-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #1d4ed8 100%);
            padding: 40px 0 30px;
            text-align: center;
            color: #fff;
        }
        .sd-hero h1 { font-size: 2rem; font-weight: 900; margin-bottom: 5px; }
        .sd-hero p { font-size: 1rem; opacity: 0.88; }

        .dashboard-section { padding: 40px 0; min-height: 600px; }
        .dashboard-layout {
            display: grid;
            grid-template-columns: var(--sidebar-width) 1fr;
            gap: 30px;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }
        @media (max-width: 992px) {
            .dashboard-layout { grid-template-columns: 1fr; }
        }

        .dashboard-sidebar { display: flex; flex-direction: column; gap: 20px; }
        .user-card {
            background: #fff;
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }
        .user-avatar {
            width: 80px; height: 80px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #fff;
            font-size: 2rem;
            font-weight: 800;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 15px;
        }
        .user-card h3 { font-size: 1.1rem; color: #1e3a5f; margin-bottom: 4px; }
        .user-card .reg-number { font-size: 0.85rem; color: #64748b; margin-bottom: 15px; font-weight: 600; }
        .logout-btn {
            display: inline-flex; align-items: center; gap: 8px;
            color: #dc2626; font-weight: 700; font-size: 0.9rem;
            cursor: pointer; padding: 10px 16px; border-radius: 10px;
            border: 1px solid #fecaca; background: #fef2f2;
            transition: all 0.3s; width: 100%; justify-content: center;
        }
        .logout-btn:hover { background: #dc2626; color: #fff; }

        .menu-card {
            background: #fff;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }
        .menu-card h4 {
            color: #1e3a5f; margin-bottom: 15px; font-weight: 700;
            font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
        @media (max-width: 480px) { .menu-grid { grid-template-columns: 1fr; } }
        .menu-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 15px 10px;
            border-radius: 12px;
            text-decoration: none;
            color: #334155;
            font-size: 0.8rem;
            font-weight: 600;
            transition: all 0.3s;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }
        .menu-btn:hover {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(37,99,235,0.3);
        }
        .menu-btn i { font-size: 1.4rem; }
        .menu-btn.active {
            background: linear-gradient(135deg, #059669, #10b981);
            color: #fff;
        }

        .dashboard-content {
            background: #fff;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 4px 25px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }
    </style>
</head>
<body>
<div class="sd-hero">
    <div class="container">
        <h1><i class="fas fa-user-circle" style="margin-right:12px;"></i>Student Portal</h1>
        <p>Manage your academic journey</p>
    </div>
</div>

<div class="dashboard-section">
    <div class="dashboard-layout">
        <div class="dashboard-sidebar">
            <div class="user-card">
                <div class="user-avatar">
                    {{ isset($userRegistration) ? strtoupper(substr($userRegistration->first_name ?? auth()->user()->name, 0, 1)) : strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <h3>{{ $userRegistration->first_name ?? '' }} {{ $userRegistration->last_name ?? '' }}</h3>
                <p class="reg-number">ST-{{ str_pad($userRegistration->id ?? 0, 5, '0', STR_PAD_LEFT) }}</p>
                <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 15px;">{{ auth()->user()->email }}</p>
                <form action="{{ route('student.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>

            <div class="menu-card">
                <h4><i class="fas fa-bars" style="margin-right: 8px;"></i>Menu</h4>
                <div class="menu-grid">
                    <a href="{{ route('student.profile') }}" class="menu-btn {{ request()->routeIs('student.profile') ? 'active' : '' }}">
                        <i class="fas fa-user"></i>Profile
                    </a>
                    <a href="{{ route('student.academic') }}" class="menu-btn {{ request()->routeIs('student.academic') ? 'active' : '' }}">
                        <i class="fas fa-chart-line"></i>Academic
                    </a>
                    <a href="{{ route('student.courses') }}" class="menu-btn {{ request()->routeIs('student.courses') ? 'active' : '' }}">
                        <i class="fas fa-book"></i>Courses
                    </a>
                    <a href="{{ route('student.assignments') }}" class="menu-btn {{ request()->routeIs('student.assignments') ? 'active' : '' }}">
                        <i class="fas fa-pen"></i>Assignments
                    </a>
                    <a href="{{ route('student.timetable') }}" class="menu-btn {{ request()->routeIs('student.timetable') ? 'active' : '' }}">
                        <i class="fas fa-calendar-alt"></i>Timetable
                    </a>
                    <a href="{{ route('student.notices') }}" class="menu-btn {{ request()->routeIs('student.notices') ? 'active' : '' }}">
                        <i class="fas fa-bullhorn"></i>Notices
                    </a>
                    <a href="{{ route('student.fees') }}" class="menu-btn {{ request()->routeIs('student.fees') ? 'active' : '' }}">
                        <i class="fas fa-credit-card"></i>Payment
                    </a>
                    <a href="{{ route('student.results') }}" class="menu-btn {{ request()->routeIs('student.results') ? 'active' : '' }}">
                        <i class="fas fa-chart-bar"></i>Results
                    </a>
                    <a href="{{ route('student.events') }}" class="menu-btn {{ request()->routeIs('student.events') ? 'active' : '' }}">
                        <i class="fas fa-calendar-check"></i>Events
                    </a>
                    <a href="{{ route('student.messages') }}" class="menu-btn {{ request()->routeIs('student.messages') ? 'active' : '' }}">
                        <i class="fas fa-comments"></i>Messages
                    </a>
                    <a href="{{ route('student.notifications') }}" class="menu-btn {{ request()->routeIs('student.notifications') ? 'active' : '' }}">
                        <i class="fas fa-bell"></i>Alerts
                    </a>
                    <a href="{{ route('student.documents') }}" class="menu-btn {{ request()->routeIs('student.documents') ? 'active' : '' }}">
                        <i class="fas fa-folder"></i>Documents
                    </a>
                    <a href="{{ route('student.exams') }}" class="menu-btn {{ request()->routeIs('student.exams') ? 'active' : '' }}">
                        <i class="fas fa-file-alt"></i>Exams
                    </a>
                    <a href="{{ route('student.library') }}" class="menu-btn {{ request()->routeIs('student.library') ? 'active' : '' }}">
                        <i class="fas fa-book-reader"></i>Library
                    </a>
                    <a href="{{ route('student.settings') }}" class="menu-btn {{ request()->routeIs('student.settings') ? 'active' : '' }}">
                        <i class="fas fa-cog"></i>Settings
                    </a>
                </div>
            </div>
        </div>

        <div class="dashboard-content">
            @yield('student_content')
        </div>
    </div>
</div>
</body>
</html>