@extends('college.layouts.app')

@section('content')
<style>
    :root {
        --primary: #2563eb;
        --primary-dark: #1d4ed8;
        --success: #059669;
        --warning: #d97706;
        --danger: #dc2626;
        --sidebar-width: 280px;
    }

    .sd-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #1d4ed8 100%);
        padding: 60px 0 40px;
        text-align: center;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .sd-hero::before {
        content: '';
        position: absolute; inset: 0;
        background: radial-gradient(ellipse at top right, rgba(37,99,235,0.3) 0%, transparent 60%),
                    radial-gradient(ellipse at bottom left, rgba(220,38,38,0.2) 0%, transparent 60%);
    }
    .sd-hero .container { position: relative; z-index: 2; }
    .sd-hero h1 { font-size: 2.8rem; font-weight: 900; margin-bottom: 8px; }
    .sd-hero p { font-size: 1.1rem; opacity: 0.88; }

    .dashboard-section { padding: 50px 0; background: #f8fafc; min-height: 600px; }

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

    .dashboard-sidebar {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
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
    .user-card h3 { font-size: 1.1rem; color: #1e3a5f; margin-bottom: 4px; word-wrap: break-word; }
    .user-card .reg-number { font-size: 0.85rem; color: #64748b; margin-bottom: 8px; font-weight: 600; }
    .user-card .user-email { 
        font-size: 0.8rem; 
        color: #475569; 
        margin-bottom: 15px; 
        word-break: break-all; 
        overflow-wrap: break-word; 
    }
    .logout-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #dc2626;
        font-weight: 700;
        font-size: 0.9rem;
        cursor: pointer;
        padding: 10px 16px;
        border-radius: 10px;
        border: 1px solid #fecaca;
        background: #fef2f2;
        transition: all 0.3s;
        width: 100%;
        justify-content: center;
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
        color: #1e3a5f;
        margin-bottom: 15px;
        font-weight: 700;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .menu-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }
    @media (max-width: 480px) {
        .menu-grid { grid-template-columns: 1fr; }
    }
    .menu-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        gap: 6px;
        padding: 12px 5px;
        border-radius: 12px;
        text-decoration: none;
        color: #334155;
        font-size: 0.75rem;
        font-weight: 700;
        transition: all 0.3s;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        word-wrap: break-word;
        overflow-wrap: break-word;
        hyphens: auto;
    }
    .menu-btn:hover {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(37,99,235,0.3);
    }
    .menu-btn i {
        font-size: 1.25rem;
    }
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

    .status-card { text-align: center; padding: 40px 20px; }
    .status-icon { font-size: 4rem; margin-bottom: 20px; }
    .status-success { color: #059669; }
    .status-pending { color: #d97706; }
    .status-card h2 { font-size: 1.8rem; color: #1e3a5f; margin-bottom: 12px; }
    .status-card p { font-size: 1.1rem; color: #64748b; line-height: 1.6; max-width: 500px; margin: 0 auto 25px; }

    .status-details {
        background: #f8fafc;
        border-radius: 16px;
        padding: 25px;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        text-align: left;
        border: 1px solid #e2e8f0;
        margin-top: 30px;
    }
    .detail-item h4 { font-size: 0.85rem; color: #94a3b8; text-transform: uppercase; margin-bottom: 4px; letter-spacing: 0.5px; }
    .detail-item p { font-size: 1rem; color: #1e3a5f; font-weight: 700; margin: 0; }

    .registration-form .form-row { display: flex; gap: 20px; margin-bottom: 15px; }
    .registration-form .form-group { flex: 1; }
    .registration-form label { display: block; margin-bottom: 8px; font-weight: 600; color: #1e3a5f; font-size: 0.9rem; }
    .registration-form input, .registration-form select, .registration-form textarea {
        width: 100%; padding: 12px 15px; border: 2px solid #e2e8f0; border-radius: 10px; font-family: 'Poppins', sans-serif;
    }
    .registration-form input:focus { border-color: #2563eb; outline: none; }
    .btn-submit {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #fff; padding: 15px 30px; border: none; border-radius: 10px; font-weight: 700; cursor: pointer;
        width: 100%; margin-top: 10px; transition: all 0.3s;
    }
    .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(37,99,235,0.3); }

    .form-header { margin-bottom: 30px; border-bottom: 2px solid #f1f5f9; padding-bottom: 20px; }
    .form-header h2 { font-size: 1.6rem; color: #1e3a5f; margin-bottom: 5px; }
    .form-header p { color: #64748b; font-size: 0.95rem; }

    @media (max-width: 600px) {
        .registration-form .form-row { flex-direction: column; gap: 0; }
    }
</style>

<!-- Hero -->
<div class="sd-hero">
    <div class="container">
        <h1><i class="fas fa-user-circle" style="margin-right:12px;"></i>Student Portal</h1>
        <p>Manage your application and academic journey.</p>
    </div>
</div>

<div class="dashboard-section">
    <div class="dashboard-layout">
        <!-- Sidebar -->
        <div class="dashboard-sidebar">
            <div class="user-card">
                <div class="user-avatar" style="overflow: hidden; border: 3px solid #f1f5f9; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                    @if(isset($userRegistration) && !empty($userRegistration->profile_photo))
                        <img src="{{ asset('storage/' . $userRegistration->profile_photo) }}" alt="Profile" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        {{ substr(auth()->user()->name, 0, 1) }}
                    @endif
                </div>
                <h3>{{ auth()->user()->name }}</h3>
                <p class="reg-number">ST-{{ str_pad($userRegistration->id ?? 00000, 5, '0', STR_PAD_LEFT) }}</p>
                <p class="user-email">{{ auth()->user()->email }}</p>
                <form action="{{ route('student.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>

            <!-- Menu for Registered Students -->
            @if(isset($userRegistration))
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
                        <i class="fas fa-money-bill-wave"></i>Fees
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
            @else
            <div class="menu-card">
                <h4>Quick Links</h4>
                <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 10px;">
                    <li><a href="{{ route('home') }}" style="color: #64748b; text-decoration: none; font-size: 0.9rem; display: flex; align-items: center; gap: 10px;"><i class="fas fa-home" style="width: 20px;"></i> Home Page</a></li>
                    <li><a href="{{ route('registration.print') }}" target="_blank" style="color: #64748b; text-decoration: none; font-size: 0.9rem; display: flex; align-items: center; gap: 10px;"><i class="fas fa-file-download" style="width: 20px;"></i> Registration Form</a></li>
                    <li><a href="{{ route('campus-service') }}" style="color: #64748b; text-decoration: none; font-size: 0.9rem; display: flex; align-items: center; gap: 10px;"><i class="fas fa-concierge-bell" style="width: 20px;"></i> Campus Services</a></li>
                    <li><a href="{{ route('about') }}#contact" style="color: #64748b; text-decoration: none; font-size: 0.9rem; display: flex; align-items: center; gap: 10px;"><i class="fas fa-headset" style="width: 20px;"></i> Help Support</a></li>
                </ul>
            </div>
            @endif
        </div>

        <!-- Main Content -->
        <div class="dashboard-content">
            @if(isset($userRegistration) && $userRegistration->status === 'accepted')
                @yield('student_content')
            @elseif(isset($userRegistration))
                <!-- Show status to registered students (pending/rejected) -->
            @elseif(isset($userRegistration))
                <!-- Registered View -->
                <div class="status-card">
                    @if($userRegistration->status === 'accepted')
                        <div class="status-icon status-success"><i class="fas fa-check-circle"></i></div>
                        <h2>Admission Accepted!</h2>
                        <p>Congratulations! You have been officially accepted to St. Daniel. Please complete the following steps to finalize your enrollment.</p>
                        
                        <!-- Departmental Quick Status -->
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin: 30px 0; text-align: left;">
                            <!-- Finance Hub (Accountant Link) -->
                            <div style="background: #fff; border-radius: 20px; padding: 25px; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0,0,0,0.05); position: relative; overflow: hidden;">
                                <div style="position: absolute; top: -10px; right: -10px; opacity: 0.05; font-size: 5rem; color: #059669;">
                                    <i class="fas fa-file-invoice-dollar"></i>
                                </div>
                                <h4 style="font-size: 0.75rem; font-weight: 800; text-transform: uppercase; color: #059669; margin-bottom: 12px; letter-spacing: 1px;">
                                    <i class="fas fa-shield-alt" style="margin-right: 6px;"></i> Finance Hub Status
                                </h4>
                                <div style="display: flex; flex-direction: column; gap: 8px;">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <span style="font-size: 0.85rem; color: #64748b; font-weight: 600;">Payment Status:</span>
                                        <span style="font-size: 0.85rem; font-weight: 800; color: {{ ($paidInvoices ?? 0) > 0 ? '#059669' : '#d97706' }}">
                                            {{ ($paidInvoices ?? 0) > 0 ? 'PARTIAL/FULL PAID' : 'NOT PAID' }}
                                        </span>
                                    </div>
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <span style="font-size: 0.85rem; color: #64748b; font-weight: 600;">Active Invoices:</span>
                                        <span style="font-size: 0.85rem; font-weight: 800; color: #1e3a5f;">{{ $totalInvoices ?? 0 }}</span>
                                    </div>
                                    <a href="{{ route('student.fees') }}" style="margin-top: 10px; font-size: 0.8rem; font-weight: 800; color: #2563eb; text-decoration: none; display: flex; align-items: center; gap: 6px;">
                                        Manage Finances <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>
                                    </a>
                                </div>
                            </div>

                            <!-- Academic Hub (Exam Officer Link) -->
                            <div style="background: #fff; border-radius: 20px; padding: 25px; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0,0,0,0.05); position: relative; overflow: hidden;">
                                <div style="position: absolute; top: -10px; right: -10px; opacity: 0.05; font-size: 5rem; color: #2563eb;">
                                    <i class="fas fa-graduation-cap"></i>
                                </div>
                                <h4 style="font-size: 0.75rem; font-weight: 800; text-transform: uppercase; color: #2563eb; margin-bottom: 12px; letter-spacing: 1px;">
                                    <i class="fas fa-clipboard-check" style="margin-right: 6px;"></i> Academic Hub Status
                                </h4>
                                <div style="display: flex; flex-direction: column; gap: 8px;">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <span style="font-size: 0.85rem; color: #64748b; font-weight: 600;">Upcoming Exams:</span>
                                        <span style="font-size: 0.85rem; font-weight: 800; color: #1e3a5f;">{{ $upcomingExamsCount ?? 0 }}</span>
                                    </div>
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <span style="font-size: 0.85rem; color: #64748b; font-weight: 600;">Last Result:</span>
                                        <span style="font-size: 0.85rem; font-weight: 800; color: #64748b;">N/A</span>
                                    </div>
                                    <a href="{{ route('student.exams') }}" style="margin-top: 10px; font-size: 0.8rem; font-weight: 800; color: #2563eb; text-decoration: none; display: flex; align-items: center; gap: 6px;">
                                        View Examination Hub <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Next Steps Checklist -->
                        <div style="max-width: 500px; margin: 30px auto; background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 25px; text-align: left;">
                            <h4 style="font-size: 0.9rem; font-weight: 800; text-transform: uppercase; color: #1e3a5f; margin-bottom: 20px; border-bottom: 2px solid #f8fafc; padding-bottom: 10px;">Enrollment Checklist</h4>
                            
                            <div style="display: flex; flex-direction: column; gap: 15px;">
                                <div style="display: flex; align-items: flex-start; gap: 12px;">
                                    <div style="width: 24px; height: 24px; border-radius: 50%; background: #059669; color: white; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 0.7rem;"><i class="fas fa-check"></i></div>
                                    <div>
                                        <p style="font-weight: 700; color: #1e3a5f; font-size: 0.95rem; margin-bottom: 2px;">Admission Decision</p>
                                        <p style="font-size: 0.8rem; color: #64748b;">Completed by Admission Office</p>
                                    </div>
                                </div>

                                <div style="display: flex; align-items: flex-start; gap: 12px;">
                                    <div style="width: 24px; height: 24px; border-radius: 50%; background: #2563eb; color: white; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 0.7rem; font-weight: 800;">2</div>
                                    <div>
                                        <p style="font-weight: 700; color: #1e3a5f; font-size: 0.95rem; margin-bottom: 2px;">Pay Admission/Form Fee</p>
                                        <p style="font-size: 0.8rem; color: #64748b;">Visit the <a href="{{ route('student.fees') }}" style="color: #2563eb; font-weight: 700;">Finance Hub</a> to pay your generated invoice.</p>
                                    </div>
                                </div>

                                <div style="display: flex; align-items: flex-start; gap: 12px;">
                                    <div style="width: 24px; height: 24px; border-radius: 50%; background: #f1f5f9; color: #94a3b8; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 0.7rem; font-weight: 800;">3</div>
                                    <div>
                                        <p style="font-weight: 700; color: #94a3b8; font-size: 0.95rem; margin-bottom: 2px;">Download Enrollment Packet</p>
                                        <p style="font-size: 0.8rem; color: #94a3b8;">Locked until payment is verified by Accountant</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div style="display: flex; justify-content: center; gap: 15px; margin-bottom: 30px;">
                            <a href="{{ route('student.fees') }}" style="background: #2563eb; color: white; padding: 15px 30px; border-radius: 12px; text-decoration: none; font-weight: 700; display: flex; align-items: center; gap: 12px; transition: all 0.3s; box-shadow: 0 4px 15px rgba(37,99,235,0.3);">
                                <i class="fas fa-money-bill-transfer"></i> Go to Finance Hub
                            </a>
                        </div>
                    @elseif($userRegistration->status === 'rejected')
                        <div class="status-icon" style="color: #dc2626;"><i class="fas fa-times-circle"></i></div>
                        <h2>Application Update</h2>
                        <p>We are unable to offer you admission at this time. We wish you the best.</p>
                    @else
                        <div class="status-icon status-pending" style="color: #d97706;"><i class="fas fa-clock"></i></div>
                        <h2>Application Under Review</h2>
                        <p>Your application is being reviewed. You will be notified once a decision is made.</p>
                    @endif

                    <div class="status-details">
                        <div class="detail-item">
                            <h4>Program</h4>
                            <p>{{ $userRegistration->program }}</p>
                        </div>
                        <div class="detail-item">
                            <h4>Registration ID</h4>
                            <p>ST-{{ str_pad($userRegistration->id, 5, '0', STR_PAD_LEFT) }}</p>
                        </div>
                        <div class="detail-item">
                            <h4>Status</h4>
                            <p>
                                @if($userRegistration->status === 'accepted')
                                    <span style="color: #059669;"><i class="fas fa-check"></i> Accepted</span>
                                @elseif($userRegistration->status === 'rejected')
                                    <span style="color: #dc2626;"><i class="fas fa-times"></i> Not Accepted</span>
                                @else
                                    <span style="color: #d97706;"><i class="fas fa-clock"></i> Pending</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            @else
                <!-- Form View -->
                <div class="form-header">
                    <h2>Complete Your Application</h2>
                    <p>Please fill in all the required details to begin your journey with us.</p>
                </div>

                <form id="registrationForm" class="registration-form">
                    @csrf
                    
                    <!-- Section I: Personal Details -->
                    <div style="margin-bottom: 30px; border-bottom: 1px solid #f1f5f9; padding-bottom: 20px;">
                        <h4 style="color: #2563eb; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 20px;"><i class="fas fa-user"></i> Personal Details</h4>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="first_name">First Name *</label>
                                <input type="text" id="first_name" name="first_name" required value="{{ explode(' ', auth()->user()->name)[0] }}">
                            </div>
                            <div class="form-group">
                                <label for="last_name">Last Name *</label>
                                <input type="text" id="last_name" name="last_name" required value="{{ explode(' ', auth()->user()->name)[1] ?? '' }}">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" value="{{ auth()->user()->email }}" readonly style="background: #f1f5f9;">
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number *</label>
                                <input type="tel" id="phone" name="phone" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="date_of_birth">Date of Birth *</label>
                                <input type="date" id="date_of_birth" name="date_of_birth" required>
                            </div>
                            <div class="form-group">
                                <label for="gender">Gender *</label>
                                <select id="gender" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="place_of_birth">Place of Birth</label>
                                <input type="text" id="place_of_birth" name="place_of_birth">
                            </div>
                            <div class="form-group">
                                <label for="religion">Religion</label>
                                <input type="text" id="religion" name="religion">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="residential_area">Residential Area *</label>
                                <input type="text" id="residential_area" name="residential_area" required>
                            </div>
                            <div class="form-group">
                                <label for="previous_education">Education Level *</label>
                                <input type="text" id="previous_education" name="previous_education" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="sponsor">Who pays fees? (Sponsor)</label>
                                <input type="text" id="sponsor" name="sponsor" placeholder="e.g. Mzazi, Mlezi">
                            </div>
                            <div class="form-group">
                                <label for="joining_date">Date of Joining</label>
                                <input type="date" id="joining_date" name="joining_date">
                            </div>
                        </div>
                    </div>

                    <!-- Program Selection -->
                    <div style="margin-bottom: 30px; border-bottom: 1px solid #f1f5f9; padding-bottom: 20px;">
                        <h4 style="color: #2563eb; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 20px;"><i class="fas fa-graduation-cap"></i> Program of Interest</h4>
                        <div class="form-group">
                            <label for="program">Select Program *</label>
                            <select id="program" name="program" data-course-select required>
                                <option value="">Select Program</option>
                                @if(isset($coursesByCategory))
                                    @foreach($coursesByCategory as $category => $categoryCourses)
                                        <optgroup label="{{ $category }}">
                                            @foreach($categoryCourses as $course)
                                                <option value="{{ $course->name }}" data-course-id="{{ $course->id }}" data-course-code="{{ $course->code }}" data-duration="{{ $course->duration }}">
                                                    {{ $course->code }} - {{ $course->name }} ({{ $course->duration }})
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                @endif
                            </select>
                            <input type="hidden" id="course_id" name="course_id" value="">
                        </div>
                    </div>

                    <!-- Section II: Parent Details -->
                    <div style="margin-bottom: 30px; border-bottom: 1px solid #f1f5f9; padding-bottom: 20px;">
                        <h4 style="color: #2563eb; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 20px;"><i class="fas fa-users"></i> Parent / Guardian Details</h4>
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label for="parent_name">Full Name *</label>
                            <input type="text" id="parent_name" name="parent_name" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="parent_phone">Phone Number *</label>
                                <input type="tel" id="parent_phone" name="parent_phone" required>
                            </div>
                            <div class="form-group">
                                <label for="parent_residential_area">Residential Area</label>
                                <input type="text" id="parent_residential_area" name="parent_residential_area">
                            </div>
                        </div>
                    </div>

                    <!-- Section III: Health & Disability -->
                    <div style="margin-bottom: 30px;">
                        <h4 style="color: #2563eb; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 20px;"><i class="fas fa-notes-medical"></i> Health & Disability</h4>
                        
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label>Persistence health matter? *</label>
                            <div style="display: flex; gap: 20px;">
                                <label style="display: flex; align-items: center; gap: 5px; cursor: pointer; font-weight: normal;">
                                    <input type="radio" name="health_persistence_matter" value="1" style="width: auto;"> Yes
                                </label>
                                <label style="display: flex; align-items: center; gap: 5px; cursor: pointer; font-weight: normal;">
                                    <input type="radio" name="health_persistence_matter" value="0" checked style="width: auto;"> No
                                </label>
                            </div>
                        </div>

                        <div id="dashboard_health_explanation" style="display: none; margin-bottom: 20px;">
                            <label for="health_explanation">If yes, please explain</label>
                            <textarea id="health_explanation" name="health_explanation" rows="2"></textarea>
                        </div>

                        <div class="form-group" style="margin-bottom: 20px;">
                            <label>Do you have any disability? *</label>
                            <div style="display: flex; gap: 20px;">
                                <label style="display: flex; align-items: center; gap: 5px; cursor: pointer; font-weight: normal;">
                                    <input type="radio" name="has_disability" value="1" style="width: auto;"> Yes
                                </label>
                                <label style="display: flex; align-items: center; gap: 5px; cursor: pointer; font-weight: normal;">
                                    <input type="radio" name="has_disability" value="0" checked style="width: auto;"> No
                                </label>
                            </div>
                        </div>

                        <div id="dashboard_disability_wrapper" style="display: none;">
                            <label for="disability_type">Select Disability Type *</label>
                            <select id="disability_type" name="disability_type">
                                <option value="">-- Select --</option>
                                <option value="Physical">Physical</option>
                                <option value="Visual">Visual</option>
                                <option value="Hearing">Hearing</option>
                                <option value="Speech">Speech</option>
                                <option value="Mental">Mental</option>
                                <option value="Albinism">Albinism</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>

                    <!-- Section IV: Document Uploads -->
                    <div style="margin-bottom: 30px; border-top: 1px solid #f1f5f9; padding-top: 25px;">
                        <h4 style="color: #2563eb; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 10px;"><i class="fas fa-file-upload"></i> Required Documents</h4>
                        <p style="color: #64748b; font-size: 0.85rem; margin-bottom: 20px;">Please upload clear copies of your documents (PDF, JPG, or PNG, max 2MB each).</p>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="doc_birth">Birth Certificate *</label>
                                <input type="file" id="doc_birth" name="documents[birth_certificate]" accept=".pdf,.jpg,.jpeg,.png" required style="padding: 8px;">
                            </div>
                            <div class="form-group">
                                <label for="doc_transcript">Academic Transcript/Certificate *</label>
                                <input type="file" id="doc_transcript" name="documents[academic_transcript]" accept=".pdf,.jpg,.jpeg,.png" required style="padding: 8px;">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="doc_photo">Passport size photo *</label>
                                <input type="file" id="doc_photo" name="documents[passport_photo]" accept=".jpg,.jpeg,.png" required style="padding: 8px;">
                            </div>
                            <div class="form-group">
                                <label for="doc_id">National ID / Voter ID (Optional)</label>
                                <input type="file" id="doc_id" name="documents[national_id]" accept=".pdf,.jpg,.jpeg,.png" style="padding: 8px;">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">
                        <span class="btn-text">Submit Final Application</span>
                        <span class="btn-loader" style="display: none;">
                            <i class="fas fa-spinner fa-spin"></i>
                        </span>
                    </button>

                    <div id="formMessage" class="form-message" style="margin-top: 20px; text-align: center; font-weight: 600;"></div>
                </form>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const regForm = document.getElementById('registrationForm');
    const programSelect = document.querySelector('[data-course-select]');
    const courseIdInput = document.getElementById('course_id');
    const courseInfo = document.querySelector('.course-info');
    const courseDetails = document.getElementById('course-details');

    if (programSelect) {
        programSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const courseId = selectedOption.getAttribute('data-course-id');
            const courseCode = selectedOption.getAttribute('data-course-code');
            const duration = selectedOption.getAttribute('data-duration');

            if (courseId) {
                courseIdInput.value = courseId;
            } else {
                courseIdInput.value = '';
            }
        });
    }

    // Health toggle
    const healthRadios = document.querySelectorAll('input[name="health_persistence_matter"]');
    const healthWrapper = document.getElementById('dashboard_health_explanation');
    
    healthRadios.forEach(radio => {
        radio.addEventListener('change', (e) => {
            healthWrapper.style.display = e.target.value === '1' ? 'block' : 'none';
        });
    });

    // Disability toggle
    const disabilityRadios = document.querySelectorAll('input[name="has_disability"]');
    const disabilityWrapper = document.getElementById('dashboard_disability_wrapper');
    
    disabilityRadios.forEach(radio => {
        radio.addEventListener('change', (e) => {
            disabilityWrapper.style.display = e.target.value === '1' ? 'block' : 'none';
        });
    });

    if (regForm) {
        regForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('.btn-submit');
            const btnText = submitBtn.querySelector('.btn-text');
            const btnLoader = submitBtn.querySelector('.btn-loader');
            const formMessage = document.getElementById('formMessage');
            
            // UI State
            submitBtn.disabled = true;
            btnText.style.display = 'none';
            btnLoader.style.display = 'inline-block';
            
            const formData = new FormData(this);
            
            fetch("{{ route('registration.store') }}", {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    formMessage.style.color = '#059669';
                    formMessage.innerHTML = `<i class="fas fa-check-circle"></i> ${data.message}`;
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                } else {
                    throw new Error(data.message || 'Something went wrong');
                }
            })
            .catch(error => {
                formMessage.style.color = '#dc2626';
                formMessage.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${error.message}`;
                submitBtn.disabled = false;
                btnText.style.display = 'inline-block';
                btnLoader.style.display = 'none';
            });
        });
    }
});
</script>
@endsection
