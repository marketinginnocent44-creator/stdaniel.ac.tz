<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admissions Office - St. Daniel Management System</title>
    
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
                        brand: '#8b5cf6',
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
            background: rgba(30, 41, 59, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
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
            background: linear-gradient(90deg, rgba(139, 92, 246, 0.15) 0%, transparent 100%);
            border-left: 3px solid #8b5cf6;
            color: #8b5cf6;
            font-weight: 700;
        }

        @keyframes fadeInScale {
            0% { opacity: 0; transform: scale(0.98) translateY(10px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        .animate-fade-in { animation: fadeInScale 0.4s ease-out forwards; }
    </style>
    @stack('styles')
</head>
<body class="bg-background dark:bg-slate-900 font-sans text-slate-800 dark:text-slate-200 antialiased overflow-hidden selection:bg-brand selection:text-white transition-colors duration-300">
    <div class="flex h-screen w-full">
        
        <!-- Left Collapsible Sidebar -->
        <aside id="sidebar" class="w-72 bg-primary text-slate-300 flex flex-col transition-all duration-300 border-r border-transparent relative z-20 shadow-2xl">
            <!-- Brand Logo -->
            <div class="h-20 flex items-center px-6 border-b border-slate-800/50 bg-slate-900/50">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand to-purple-700 flex items-center justify-center text-white font-black text-xl shadow-lg shadow-brand/20 mr-3 shrink-0">
                    A
                </div>
                <div class="overflow-hidden transition-all duration-300 sidebar-text">
                    <h1 class="text-white font-black text-lg tracking-tight leading-none">ST. DANIEL</h1>
                    <p class="text-xs text-brand font-bold tracking-widest uppercase mt-0.5">Admissions Office</p>
                </div>
            </div>

            <!-- User Profile Quick Actions -->
            <div class="p-6 border-b border-slate-800/50 flex items-center gap-3 sidebar-text">
                <div class="w-12 h-12 rounded-full bg-slate-800 flex items-center justify-center text-lg text-slate-300 border border-slate-700 shadow-inner">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div>
                    <h3 class="text-white font-bold text-sm">{{ session('staff_name', 'Admissions Officer') }}</h3>
                    <p class="text-[10px] text-slate-400 font-medium uppercase tracking-wider">{{ str_replace('_', ' ', session('staff_role', 'Admission')) }}</p>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 overflow-y-auto custom-scrollbar py-4 px-3 space-y-1">
                <p class="px-4 text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 mt-2 sidebar-text">Main Menu</p>
                
                <a href="{{ route('staff.admission.suite') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('staff.admission.suite') ? 'active' : '' }}">
                    <i class="fas fa-grid-2 text-lg w-5 text-center"></i> <span class="sidebar-text">Command Hub</span>
                </a>

                <a href="{{ route('staff.registrations') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('staff.registrations*') ? 'active' : '' }}">
                    <i class="fas fa-id-card text-lg w-5 text-center"></i> <span class="sidebar-text">Registrations</span>
                </a>

                <a href="{{ route('staff.registrations') }}?status=pending" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium">
                    <i class="fas fa-clipboard-check text-lg w-5 text-center"></i> <span class="sidebar-text">Evaluation Panel</span>
                </a>

                <p class="px-4 text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 mt-6 sidebar-text">Staff & Teachers</p>

                <a href="{{ route('staff.admission.staff.index') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('staff.admission.staff.*') ? 'active' : '' }}">
                    <i class="fas fa-users text-lg w-5 text-center"></i> <span class="sidebar-text">Staff Members</span>
                </a>

                <a href="{{ route('staff.admission.teachers.index') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('staff.admission.teachers.*') ? 'active' : '' }}">
                    <i class="fas fa-chalkboard-teacher text-lg w-5 text-center"></i> <span class="sidebar-text">Teacher Registry</span>
                </a>

                <p class="px-4 text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 mt-6 sidebar-text">Office & Communication</p>

                <a href="{{ route('staff.admission.queries') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('staff.admission.queries') ? 'active' : '' }}">
                    <i class="fas fa-question-circle text-lg w-5 text-center"></i> <span class="sidebar-text">Open Queries</span>
                </a>

                <a href="{{ route('staff.mail.index') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('staff.mail.index') ? 'active' : '' }}">
                    <i class="fas fa-comments text-lg w-5 text-center"></i> <span class="sidebar-text">Internal Messages</span>
                </a>

                <p class="px-4 text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 mt-6 sidebar-text">Policies & Batches</p>

                <a href="{{ route('staff.admission.policies') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('staff.admission.policies*') ? 'active' : '' }}">
                    <i class="fas fa-file-contract text-lg w-5 text-center"></i> <span class="sidebar-text">Admission Policies</span>
                </a>

                <a href="{{ route('staff.admission.batches') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('staff.admission.batches*') ? 'active' : '' }}">
                    <i class="fas fa-layer-group text-lg w-5 text-center"></i> <span class="sidebar-text">Intake Batches</span>
                </a>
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
                    <button id="toggleSidebar" class="w-10 h-10 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-500 hover:text-brand dark:hover:text-white hover:border-brand transition-all shadow-sm">
                        <i class="fas fa-bars"></i>
                    </button>

                    <div>
                        <h2 class="text-lg font-black text-white leading-none">@yield('header_title', 'Admissions Office')</h2>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <a href="{{ route('home') }}" class="px-4 py-2 rounded-xl bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white transition-all text-xs font-bold uppercase tracking-widest flex items-center gap-2">
                        <i class="fas fa-home"></i> Back to College
                    </a>
                    <a href="{{ route('staff.mail.index') }}" class="w-10 h-10 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-500 hover:text-brand transition-all shadow-sm relative group">
                        <i class="fas fa-envelope group-hover:scale-110 transition-transform"></i>
                    </a>
                    <div class="relative ml-2">
                        <button class="flex items-center gap-3 pl-2 pr-4 py-1.5 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600 transition-all shadow-sm">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(session('staff_name', 'Admissions Officer')) }}&background=8b5cf6&color=fff&rounded=true&bold=true" alt="Profile" class="w-8 h-8 rounded-full border-2 border-white dark:border-slate-700 shadow-sm">
                            <div class="text-left hidden sm:block">
                                <p class="text-xs font-bold text-slate-800 dark:text-white leading-none">{{ session('staff_name', 'Admissions Officer') }}</p>
                                <p class="text-[9px] font-black text-brand uppercase tracking-widest mt-0.5">Admissions Office</p>
                            </div>
                        </button>
                    </div>
                </div>
            </header>

            <!-- Content Scroll Area -->
            <div class="flex-1 overflow-y-auto overflow-x-hidden custom-scrollbar">
                 
                <!-- Breadcrumbs -->
                <div class="px-8 py-4 flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400 border-b border-slate-100 dark:border-slate-800/50 bg-white/50 dark:bg-slate-900/50">
                    <a href="{{ route('home') }}" class="hover:text-brand transition-colors"><i class="fas fa-home"></i> Home</a>
                    <i class="fas fa-chevron-right text-[8px] text-slate-300 dark:text-slate-600"></i>
                    <span>Admissions Office</span>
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

                    @yield('admission_content')
                </div>

                <!-- Footer -->
                <footer class="px-8 py-6 border-t border-slate-200 dark:border-slate-800 mt-auto text-center md:text-left flex flex-col md:flex-row justify-between items-center gap-4 text-xs font-medium text-slate-500 dark:text-slate-400 bg-white/50 dark:bg-slate-900/50">
                    <p>&copy; {{ date('Y') }} St. Daniel Management System. Admissions Office v2.4.</p>
                    <div class="flex items-center gap-4">
                        <span class="flex items-center gap-1.5"><div class="w-2 h-2 rounded-full bg-brand animate-pulse"></div> Admissions Staff Access</span>
                        <a href="{{ route('home') }}" class="hover:text-brand dark:hover:text-white transition-colors">Public Homepage</a>
                    </div>
                </footer>
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script>
        // Sidebar Toggle
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('toggleSidebar');
        const sidebarTexts = document.querySelectorAll('.sidebar-text');
        let sidebarOpen = true;

        if (toggleBtn) {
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
        }
    </script>
    @stack('scripts')
</body>
</html>
