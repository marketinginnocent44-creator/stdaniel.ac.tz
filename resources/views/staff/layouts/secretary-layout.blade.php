<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Secretary Office - St. Daniel Management System</title>
    
    <!-- Premium Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind Styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#0F172A',
                        secondary: '#10B981',
                        accent: '#F59E0B',
                        danger: '#EF4444',
                        background: '#F8FAFC',
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    
    <style>
        .glass-effect {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }
        .dark .glass-effect {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 10px; }
        .dark .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; }
        
        .sidebar-item {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .sidebar-item:hover {
            background-color: rgba(255, 255, 255, 0.05);
            color: #fff;
            transform: translateX(4px);
        }
        .sidebar-item.active {
            background: linear-gradient(90deg, rgba(16, 185, 129, 0.15) 0%, transparent 100%);
            border-left: 3px solid #10B981;
            color: #10B981;
            font-weight: 700;
        }

        /* Loading Skeleton Animation */
        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }
        .skeleton {
            background: #f6f7f8;
            background-image: linear-gradient(to right, #f6f7f8 0%, #edeef1 20%, #f6f7f8 40%, #f6f7f8 100%);
            background-repeat: no-repeat;
            background-size: 1000px 100%;
            animation-duration: 1.5s;
            animation-fill-mode: forwards;
            animation-iteration-count: infinite;
            animation-name: shimmer;
            animation-timing-function: linear;
        }
        
        @keyframes fadeInScale {
            0% { opacity: 0; transform: scale(0.98) translateY(10px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        .animate-fade-in { animation: fadeInScale 0.4s ease-out forwards; }
    </style>
    @stack('styles')
</head>
<body class="bg-background dark:bg-slate-900 font-sans text-slate-800 dark:text-slate-200 antialiased overflow-hidden selection:bg-secondary selection:text-white transition-colors duration-300">
    <div class="flex h-screen w-full">
        
        <!-- Left Collapsible Sidebar -->
        <aside id="sidebar" class="w-72 bg-primary text-slate-300 flex flex-col transition-all duration-300 border-r border-transparent relative z-20 shadow-2xl">
            <!-- Brand Logo -->
            <div class="h-20 flex items-center px-6 border-b border-slate-800/50 bg-slate-900/50">
                @if(session('staff_role') == 'secretary')
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-secondary to-emerald-700 flex items-center justify-center text-white font-black text-xl shadow-lg shadow-secondary/20 mr-3 shrink-0">
                    S
                </div>
                <div class="overflow-hidden transition-all duration-300 sidebar-text">
                    <h1 class="text-white font-black text-lg tracking-tight leading-none">ST. DANIEL</h1>
                    <p class="text-xs text-secondary font-bold tracking-widest uppercase mt-0.5">Secretary ERP</p>
                </div>
                @else
                <div class="w-10 h-10 rounded-xl bg-slate-700 flex items-center justify-center text-slate-300 mr-3 shrink-0">
                    <i class="fas fa-shield-alt text-xl"></i>
                </div>
                <div class="overflow-hidden transition-all duration-300 sidebar-text">
                    <h1 class="text-white font-black text-lg tracking-tight leading-none">ST. DANIEL</h1>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">Staff Portal</p>
                </div>
                @endif
            </div>

            <!-- User Profile Quick Actions -->
            <div class="p-6 border-b border-slate-800/50 flex items-center gap-3 sidebar-text">
                <div class="w-12 h-12 rounded-full bg-slate-800 flex items-center justify-center text-lg text-slate-300 border border-slate-700 shadow-inner">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div>
                    <h3 class="text-white font-bold text-sm">{{ session('staff_name', 'Secretary Member') }}</h3>
                    <p class="text-[10px] text-slate-400 font-medium uppercase tracking-wider">{{ str_replace('_', ' ', session('staff_role', 'Secretary')) }}</p>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 overflow-y-auto custom-scrollbar py-4 px-3 space-y-1">
                @if(session('staff_role') == 'secretary')
                <p class="px-4 text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 mt-2 sidebar-text">Main Menu</p>
                
                <a href="{{ route('staff.secretary.dashboard') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('staff.secretary.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-grid-2 text-lg w-5 text-center"></i> <span class="sidebar-text">Dashboard</span>
                </a>
                
                <a href="{{ route('staff.secretary.staff') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('staff.secretary.staff') ? 'active' : '' }}">
                     <i class="fas fa-user-tie text-lg w-5 text-center"></i> <span class="sidebar-text">Active Staff Members</span>
                 </a>

                 <p class="px-4 text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 mt-6 sidebar-text">Office & Comm.</p>

                <a href="{{ route('staff.secretary.documents') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('staff.secretary.documents') ? 'active' : '' }}">
                    <i class="fas fa-envelope-open-text text-lg w-5 text-center"></i> <span class="sidebar-text">Letters &amp; Documents</span>
                </a>

                <a href="{{ route('staff.secretary.council-decisions') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('staff.secretary.council-decisions') ? 'active' : '' }}">
                    <i class="fas fa-handshake text-lg w-5 text-center"></i> <span class="sidebar-text">Meetings</span>
                </a>

                <a href="{{ route('staff.secretary.appointments') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('staff.secretary.appointments') ? 'active' : '' }}">
                    <i class="fas fa-calendar-alt text-lg w-5 text-center"></i> <span class="sidebar-text">Appointments</span>
                </a>

                <a href="{{ route('staff.secretary.announcements') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('staff.secretary.announcements') ? 'active' : '' }}">
                    <i class="fas fa-broadcast-tower text-lg w-5 text-center"></i> <span class="sidebar-text">Communication Center</span>
                </a>

                <a href="#" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium">
                    <i class="fas fa-id-badge text-lg w-5 text-center"></i> <span class="sidebar-text">Visitor Management</span>
                </a>

                <p class="px-4 text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 mt-6 sidebar-text">System</p>

                <a href="{{ route('staff.secretary.reports') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('staff.secretary.reports') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie text-lg w-5 text-center"></i> <span class="sidebar-text">Reports &amp; Analytics</span>
                </a>

                <a href="#" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium">
                    <i class="fas fa-tasks text-lg w-5 text-center"></i> <span class="sidebar-text">Tasks &amp; Workflow</span>
                </a>

                <a href="#" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium">
                    <i class="fas fa-archive text-lg w-5 text-center"></i> <span class="sidebar-text">Archive</span>
                </a>

                <a href="#" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium">
                    <i class="fas fa-cog text-lg w-5 text-center"></i> <span class="sidebar-text">Settings</span>
                </a>
                @endif

                @if(session('staff_role') == 'admin')
                <p class="px-4 text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 mt-2 sidebar-text">Views &amp; Access</p>

                <a href="{{ route('staff.dashboard') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt text-lg w-5 text-center"></i> <span class="sidebar-text">General Staff Hub</span>
                </a>

                <a href="{{ route('staff.admission.staff.index') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('staff.admission.staff.*') ? 'active' : '' }}">
                    <i class="fas fa-users text-lg w-5 text-center"></i> <span class="sidebar-text">Manage Admissions Staff</span>
                </a>

                <a href="{{ route('staff.admission.teachers.index') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('staff.admission.teachers.*') ? 'active' : '' }}">
                    <i class="fas fa-chalkboard-teacher text-lg w-5 text-center"></i> <span class="sidebar-text">Teacher Registry</span>
                </a>

                <a href="{{ route('staff.admission.queries') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('staff.admission.queries') ? 'active' : '' }}">
                    <i class="fas fa-question-circle text-lg w-5 text-center"></i> <span class="sidebar-text">Admission Queries</span>
                </a>
                @endif
            </nav>

            <!-- Bottom Actions -->
            <div class="p-4 border-t border-slate-800 bg-slate-900/80">
                <form action="{{ route('staff.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-danger hover:bg-danger/10 transition-colors">
                        <i class="fas fa-sign-out-alt text-lg w-5 text-center"></i> <span class="sidebar-text">Logout System</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 flex flex-col h-screen overflow-hidden bg-slate-50 dark:bg-slate-900 relative">
            
            <!-- Top Navigation Bar -->
            <header class="h-20 glass-effect border-b border-slate-200 dark:border-slate-800 flex items-center justify-between px-8 z-10">
                <div class="flex items-center gap-6">
                    <button id="toggleSidebar" class="w-10 h-10 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-500 hover:text-primary dark:hover:text-white hover:border-secondary transition-all shadow-sm">
                        <i class="fas fa-bars"></i>
                    </button>

                    <!-- Global Search -->
                    <div class="hidden md:flex items-center relative group">
                        <i class="fas fa-search absolute left-4 text-slate-400 group-focus-within:text-secondary transition-colors"></i>
                        <input type="text" placeholder="Search students, documents, or staff (Ctrl+K)" class="w-[400px] bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl pl-11 pr-4 py-2.5 text-sm font-medium focus:outline-none focus:border-secondary focus:ring-4 focus:ring-secondary/10 transition-all shadow-sm dark:text-white placeholder-slate-400">
                        <div class="absolute right-3 flex items-center gap-1">
                            <span class="px-1.5 py-0.5 rounded border border-slate-200 dark:border-slate-700 text-[10px] font-bold text-slate-400 bg-slate-50 dark:bg-slate-900">⌘</span>
                            <span class="px-1.5 py-0.5 rounded border border-slate-200 dark:border-slate-700 text-[10px] font-bold text-slate-400 bg-slate-50 dark:bg-slate-900">K</span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-4">
<div class="h-8 w-px bg-slate-200 dark:bg-slate-700 mx-2 hidden sm:block"></div>

                    <!-- Action Icons -->
                    <button id="themeToggle" class="w-10 h-10 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-500 hover:text-accent transition-all shadow-sm group">
                        <i class="fas fa-moon dark:hidden group-hover:rotate-12 transition-transform"></i>
                        <i class="fas fa-sun hidden dark:block text-accent group-hover:rotate-90 transition-transform"></i>
                    </button>

                    @php
                        $unreadMails = \App\Models\StaffMessage::where('receiver_id', session('staff_id'))->where('is_read', false)->count();
                    @endphp
                    <a href="{{ route('staff.mail.index') }}" class="w-10 h-10 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-500 hover:text-secondary transition-all shadow-sm relative group cursor-pointer">
                        <i class="fas fa-envelope group-hover:scale-110 transition-transform"></i>
                        @if($unreadMails > 0)
                        <span class="absolute -top-1 -right-1 w-4 h-4 bg-secondary text-white text-[9px] font-black rounded-full flex items-center justify-center border-2 border-white dark:border-slate-800">{{ $unreadMails }}</span>
                        @endif
                    </a>

                    <button onclick="alert('No new notifications')" class="w-10 h-10 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-500 hover:text-danger transition-all shadow-sm relative group">
                        <i class="fas fa-bell group-hover:scale-110 transition-transform origin-top"></i>
                    </button>

                    <!-- Profile Dropdown -->
                    <div class="relative ml-2">
                        <button class="flex items-center gap-3 pl-2 pr-4 py-1.5 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600 transition-all shadow-sm">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(session('staff_name', 'Secretary')) }}&background=0F172A&color=fff&rounded=true&bold=true" alt="Profile" class="w-8 h-8 rounded-full border-2 border-white dark:border-slate-700 shadow-sm">
                            <div class="text-left hidden sm:block">
                                <p class="text-xs font-bold text-slate-800 dark:text-white leading-none">{{ session('staff_name', 'Secretary Office') }}</p>
                                <p class="text-[9px] font-black text-secondary uppercase tracking-widest mt-0.5">Online</p>
                            </div>
                            <i class="fas fa-chevron-down text-[10px] text-slate-400 ml-1"></i>
                        </button>
                    </div>
                </div>
            </header>

            <!-- Content Scroll Area -->
            <div class="flex-1 overflow-y-auto overflow-x-hidden custom-scrollbar">
                
                <!-- Breadcrumbs -->
                <div class="px-8 py-4 flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400 border-b border-slate-100 dark:border-slate-800/50 bg-white/50 dark:bg-slate-900/50">
                    <a href="{{ route('home') }}" class="hover:text-secondary transition-colors"><i class="fas fa-home"></i> Home</a>
                    <i class="fas fa-chevron-right text-[8px] text-slate-300 dark:text-slate-600"></i>
                    <span>Secretary ERP</span>
                    <i class="fas fa-chevron-right text-[8px] text-slate-300 dark:text-slate-600"></i>
                    <span class="font-bold text-primary dark:text-white">@yield('header_title', 'Dashboard')</span>
                </div>

                <div class="p-8">
                    @if(session('success'))
                        <div class="mb-8 p-4 bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 text-emerald-700 dark:text-emerald-400 rounded-2xl flex items-center gap-3 animate-fade-in shadow-sm">
                            <div class="w-8 h-8 rounded-full bg-emerald-100 dark:bg-emerald-500/20 flex items-center justify-center shrink-0">
                                <i class="fas fa-check"></i>
                            </div>
                            <span class="text-sm font-bold">{{ session('success') }}</span>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-8 p-4 bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 text-red-700 dark:text-red-400 rounded-2xl flex items-center gap-3 animate-fade-in shadow-sm">
                            <div class="w-8 h-8 rounded-full bg-red-100 dark:bg-red-500/20 flex items-center justify-center shrink-0">
                                <i class="fas fa-exclamation"></i>
                            </div>
                            <span class="text-sm font-bold">{{ session('error') }}</span>
                        </div>
                    @endif

                    @yield('secretary_content')
                </div>

                <!-- Footer -->
                <footer class="px-8 py-6 border-t border-slate-200 dark:border-slate-800 mt-auto text-center md:text-left flex flex-col md:flex-row justify-between items-center gap-4 text-xs font-medium text-slate-500 dark:text-slate-400 bg-white/50 dark:bg-slate-900/50">
                    <p>&copy; {{ date('Y') }} St. Daniel Management System. Enterprise Edition v2.4.</p>
                    <div class="flex items-center gap-4">
                        <span class="flex items-center gap-1.5"><div class="w-2 h-2 rounded-full bg-secondary animate-pulse"></div> All Systems Operational</span>
                        <a href="#" class="hover:text-primary dark:hover:text-white transition-colors">Support Center</a>
                        <a href="#" class="hover:text-primary dark:hover:text-white transition-colors">Documentation</a>
                    </div>
                </footer>
            </div>
        </main>
        
        <!-- Right Quick Activity Panel -->
        <aside id="activityPanel" class="w-80 bg-white dark:bg-slate-800 border-l border-slate-200 dark:border-slate-700 hidden xl:flex flex-col z-10 shadow-xl relative transition-transform duration-300">
            <div class="p-6 border-b border-slate-200 dark:border-slate-700 flex justify-between items-center">
                <h3 class="font-black text-slate-800 dark:text-white text-sm uppercase tracking-widest">Live Activity</h3>
                <span class="px-2 py-1 bg-slate-100 dark:bg-slate-700 rounded text-[10px] font-bold text-slate-500 dark:text-slate-300">Real-time</span>
            </div>
            <div class="flex-1 overflow-y-auto custom-scrollbar p-6 space-y-6">
                <!-- Activity Item -->
                <div class="relative pl-6 pb-6 border-l-2 border-slate-100 dark:border-slate-700 last:pb-0 last:border-0">
                    <div class="absolute -left-1.5 top-0 w-3 h-3 rounded-full bg-secondary ring-4 ring-white dark:ring-slate-800"></div>
                    <div class="text-[10px] font-black text-secondary uppercase tracking-widest mb-1">Just Now</div>
                    <div class="text-sm font-bold text-slate-800 dark:text-white">New Document Uploaded</div>
                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Admission letter for John Doe generated.</div>
                </div>
                <!-- Activity Item -->
                <div class="relative pl-6 pb-6 border-l-2 border-slate-100 dark:border-slate-700 last:pb-0 last:border-0">
                    <div class="absolute -left-1.5 top-0 w-3 h-3 rounded-full bg-accent ring-4 ring-white dark:ring-slate-800"></div>
                    <div class="text-[10px] font-black text-accent uppercase tracking-widest mb-1">2 hours ago</div>
                    <div class="text-sm font-bold text-slate-800 dark:text-white">Meeting Scheduled</div>
                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Academic council meeting set for Friday.</div>
                </div>
                <!-- Activity Item -->
                <div class="relative pl-6 pb-6 border-l-2 border-slate-100 dark:border-slate-700 last:pb-0 last:border-0">
                    <div class="absolute -left-1.5 top-0 w-3 h-3 rounded-full bg-indigo-500 ring-4 ring-white dark:ring-slate-800"></div>
                    <div class="text-[10px] font-black text-indigo-500 uppercase tracking-widest mb-1">Yesterday</div>
                    <div class="text-sm font-bold text-slate-800 dark:text-white">System Backup</div>
                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Automated database backup completed.</div>
                </div>
            </div>
        </aside>
    </div>

    <!-- Scripts -->
    <script>
        // Sidebar Toggle
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('toggleSidebar');
        const sidebarTexts = document.querySelectorAll('.sidebar-text');
        let sidebarOpen = true;

        toggleBtn.addEventListener('click', () => {
            sidebarOpen = !sidebarOpen;
            if(sidebarOpen) {
                sidebar.classList.remove('w-20');
                sidebar.classList.add('w-72');
                sidebarTexts.forEach(el => {
                    el.style.opacity = '1';
                    setTimeout(() => el.style.display = 'block', 150);
                });
            } else {
                sidebar.classList.remove('w-72');
                sidebar.classList.add('w-20');
                sidebarTexts.forEach(el => {
                    el.style.opacity = '0';
                    setTimeout(() => el.style.display = 'none', 150);
                });
            }
        });

        // Dark Mode Toggle
        const themeToggle = document.getElementById('themeToggle');
        const html = document.documentElement;
        
        // Check local storage
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            html.classList.add('dark');
        } else {
            html.classList.remove('dark');
        }

        themeToggle.addEventListener('click', () => {
            html.classList.toggle('dark');
            if (html.classList.contains('dark')) {
                localStorage.theme = 'dark';
            } else {
                localStorage.theme = 'light';
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
