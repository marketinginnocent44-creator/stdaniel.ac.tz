<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        @if(!empty($settings['site_logo']))
            <img src="{{ asset('storage/' . $settings['site_logo']) }}" alt="{{ $settings['site_name'] ?? 'Excellence College' }}" style="width: 40px; height: 40px; object-fit: contain; border-radius: 4px;">
        @else
            <i class="fas {{ $settings['site_icon'] ?? 'fa-graduation-cap' }}"></i>
        @endif
        <span class="sidebar-title">{{ $settings['site_name'] ?? 'Excellence College' }}</span>
    </div>

    <nav class="sidebar-nav">
        <a href="{{ route('staff.dashboard') }}" class="nav-item {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>

        @if(in_array(session('staff_role'), ['secretary', 'admin']))
        <div class="nav-label" style="padding: 15px 20px 5px; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase; font-weight: 700;">Secretary Office</div>
        <a href="{{ route('staff.secretary.dashboard') }}" class="nav-item {{ request()->routeIs('staff.secretary*') ? 'active' : '' }}">
            <i class="fas fa-briefcase"></i>
            <span>Secretary Dashboard</span>
        </a>
        <a href="{{ route('staff.secretary.students') }}" class="nav-item {{ request()->routeIs('staff.secretary.students') ? 'active' : '' }}">
            <i class="fas fa-users"></i>
            <span>Student Records</span>
        </a>
        <a href="{{ route('staff.secretary.admissions') }}" class="nav-item {{ request()->routeIs('staff.secretary.admissions') ? 'active' : '' }}">
            <i class="fas fa-user-plus"></i>
            <span>Admissions</span>
        </a>
        <a href="{{ route('staff.secretary.documents') }}" class="nav-item {{ request()->routeIs('staff.secretary.documents') ? 'active' : '' }}">
            <i class="fas fa-file-alt"></i>
            <span>Documents</span>
        </a>
        <a href="{{ route('staff.secretary.appointments') }}" class="nav-item {{ request()->routeIs('staff.secretary.appointments') ? 'active' : '' }}">
            <i class="fas fa-calendar-check"></i>
            <span>Appointments</span>
        </a>
        <a href="{{ route('staff.secretary.requests') }}" class="nav-item {{ request()->routeIs('staff.secretary.requests') ? 'active' : '' }}">
            <i class="fas fa-envelope-open"></i>
            <span>Student Requests</span>
        </a>
        <a href="{{ route('staff.secretary.reports') }}" class="nav-item {{ request()->routeIs('staff.secretary.reports') ? 'active' : '' }}">
            <i class="fas fa-chart-pie"></i>
            <span>Reports</span>
        </a>
        <a href="{{ route('staff.secretary.notifications') }}" class="nav-item {{ request()->routeIs('staff.secretary.notifications') ? 'active' : '' }}">
            <i class="fas fa-bell"></i>
            <span>Notifications</span>
        </a>
        @endif

        <!-- Role Specific Tools -->
        @if(session('staff_role') == 'bursar' || session('staff_role') == 'admin')
        <div class="nav-label" style="padding: 15px 20px 5px; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase; font-weight: 700;">Accounting</div>
        <a href="{{ route('staff.bursar.invoices') }}" class="nav-item {{ request()->routeIs('staff.bursar.invoices') ? 'active' : '' }}">
            <i class="fas fa-file-invoice"></i>
            <span>Invoice Requests</span>
        </a>
        <a href="{{ route('staff.bursar.index') }}" class="nav-item {{ request()->routeIs('staff.bursar.index') ? 'active' : '' }}">
            <i class="fas fa-file-invoice-dollar"></i>
            <span>Control Numbers</span>
        </a>
        @endif

        @if(session('staff_role') == 'library' || session('staff_role') == 'admin')
        <div class="nav-label" style="padding: 15px 20px 5px; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase; font-weight: 700;">Resources</div>
        <a href="#" class="nav-item">
            <i class="fas fa-book-reader"></i>
            <span>Library Management</span>
        </a>
        @endif

        @if(session('staff_role') == 'exams' || session('staff_role') == 'admin')
        <div class="nav-label" style="padding: 15px 20px 5px; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase; font-weight: 700;">Academic</div>
        <a href="#" class="nav-item">
            <i class="fas fa-file-signature"></i>
            <span>Examination Control</span>
        </a>
        @endif

        @if(session('staff_role') == 'warden' || session('staff_role') == 'admin')
        <div class="nav-label" style="padding: 15px 20px 5px; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase; font-weight: 700;">Student Welfare</div>
        <a href="#" class="nav-item">
            <i class="fas fa-hotel"></i>
            <span>Hostel Management</span>
        </a>
        @endif

        <div class="nav-label" style="padding: 15px 20px 5px; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase; font-weight: 700;">Administration</div>
        <a href="{{ route('staff.registrations') }}" class="nav-item {{ request()->routeIs('staff.registrations*') ? 'active' : '' }}">
            <i class="fas fa-users"></i>
            <span>Registrations</span>
        </a>

        @if(session('staff_role') == 'admission' || session('staff_role') == 'admin')
        <div class="nav-label" style="padding: 15px 20px 5px; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase; font-weight: 700;">Admission Suite</div>
        <a href="{{ route('staff.dashboard') }}#analytics" class="nav-item">
            <i class="fas fa-chart-line"></i>
            <span>Reporting & Analytics</span>
        </a>
        <a href="{{ route('staff.registrations') }}?status=pending" class="nav-item">
            <i class="fas fa-file-signature"></i>
            <span>Evaluation Panel</span>
        </a>
        <a href="#" class="nav-item">
            <i class="fas fa-check-double"></i>
            <span>Document Verification</span>
        </a>
        <a href="#" class="nav-item">
            <i class="fas fa-id-card"></i>
            <span>Enrollment Tracking</span>
        </a>
        <a href="#" class="nav-item">
            <i class="fas fa-comments"></i>
            <span>Communication Hub</span>
        </a>
        @endif
        @if(session('staff_role') == 'admin')
        <a href="{{ route('staff.categories.index') }}" class="nav-item {{ request()->routeIs('staff.categories*') ? 'active' : '' }}">
            <i class="fas fa-th-large"></i>
            <span>Categories</span>
        </a>
        <a href="{{ route('staff.courses.index') }}" class="nav-item {{ request()->routeIs('staff.courses*') ? 'active' : '' }}">
            <i class="fas fa-book"></i>
            <span>Courses</span>
        </a>
        @if(session('staff_role') == 'admin' || session('staff_role') == 'secretary')
        <a href="{{ route('staff.news.index') }}" class="nav-item {{ request()->routeIs('staff.news*') ? 'active' : '' }}">
            <i class="fas fa-newspaper"></i>
            <span>Announcements</span>
        </a>
        @endif
        @if(session('staff_role') == 'admin')
        <a href="{{ route('staff.settings.index') }}" class="nav-item {{ request()->routeIs('staff.settings*') ? 'active' : '' }}">
            <i class="fas fa-cog"></i>
            <span>Website Settings</span>
        </a>
        @endif
        @endif

        <a href="{{ route('home') }}" class="nav-item" target="_blank">
            <i class="fas fa-globe"></i>
            <span>View Website</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <form action="{{ route('staff.logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-item logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</div>

