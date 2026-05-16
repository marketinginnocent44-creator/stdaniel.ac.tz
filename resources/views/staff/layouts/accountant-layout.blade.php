<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Accountant Office - St. Daniel Vocational Training Center</title>
    
    <!-- Premium Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailored Styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        finance: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                            950: '#082f49',
                        },
                        success: '#10b981',
                        warning: '#f59e0b',
                        danger: '#ef4444'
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
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .sidebar-gradient {
            background: linear-gradient(180deg, #0c4a6e 0%, #082f49 100%);
        }
        
        .nav-link-active {
            background: rgba(255, 255, 255, 0.1);
            border-left: 4px solid #38bdf8;
            color: white;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }
    </style>
</head>
<body class="bg-[#f8fafc] font-sans text-slate-900 custom-scrollbar">
    <div class="flex flex-col min-h-screen">
        <!-- Top Navigation -->
        <nav class="w-full bg-white border-b border-slate-200 sticky top-0 z-50 shadow-sm">
            <div class="px-10 py-4 flex items-center justify-between border-b border-slate-100">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-sky-500 rounded-xl flex items-center justify-center text-white shadow-lg shadow-sky-500/30">
                        <i class="fas fa-coins text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-black text-slate-800 leading-none tracking-tight">ST. DANIEL</h1>
                        <p class="text-[10px] font-bold text-sky-600 uppercase tracking-widest mt-1">Accountant Office</p>
                    </div>
                </div>
                <div class="flex items-center gap-6">
                    <div class="text-right hidden sm:block">
                        <div class="text-sm font-black text-slate-800">{{ session('staff_name', 'Accountant') }}</div>
                        <div class="text-[10px] text-slate-500 font-bold uppercase tracking-widest">Department Head</div>
                    </div>
                    <form action="{{ route('staff.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-xl bg-red-50 text-red-600 hover:bg-red-500 hover:text-white transition-all text-xs font-bold uppercase tracking-widest flex items-center gap-2">
                            <i class="fas fa-power-off"></i> Logout
                        </button>
                    </form>
                </div>
            </div>

            <!-- Horizontal Buttons -->
            <div class="px-10 py-3 flex gap-3 overflow-x-auto custom-scrollbar items-center bg-slate-50/50 border-b border-slate-200">
                <a href="{{ route('staff.accountant.dashboard') }}" class="nav-pill {{ request()->routeIs('staff.accountant.dashboard') ? 'nav-pill-active' : '' }}">
                    <i class="fas fa-chart-pie"></i> Executive Summary
                </a>

                <a href="{{ route('staff.accountant.ledger') }}" class="nav-pill {{ request()->routeIs('staff.accountant.ledger') ? 'nav-pill-active' : '' }}">
                    <i class="fas fa-receipt"></i> Financial Ledger
                </a>

                <a href="{{ route('staff.accountant.students') }}" class="nav-pill {{ request()->routeIs('staff.accountant.students') ? 'nav-pill-active' : '' }}">
                    <i class="fas fa-user-graduate"></i> Student Accounts
                </a>

                <div class="h-6 w-px bg-slate-300 mx-2"></div>

                <a href="{{ route('staff.accountant.fees') }}" class="nav-pill {{ request()->routeIs('staff.accountant.fees') ? 'nav-pill-active' : '' }}">
                    <i class="fas fa-sliders"></i> Fee Management
                </a>

                <a href="{{ route('staff.mail.index') }}" class="nav-pill {{ request()->routeIs('staff.mail.index') ? 'nav-pill-active' : '' }}">
                    <i class="fas fa-envelope"></i> Messages
                </a>

                <a href="{{ route('staff.referred.queries') }}" class="nav-pill {{ request()->routeIs('staff.referred.queries') ? 'nav-pill-active' : '' }}" style="background: #f59e0b; color: white;">
                    <i class="fas fa-forward"></i> Referred to Me
                    @php
                        $referredCount = \App\Models\AdmissionMessage::where('assigned_office', session('staff_role'))->where('is_read', false)->count();
                    @endphp
                    @if($referredCount > 0)
                        <span class="ml-1 px-1.5 py-0.5 bg-white text-amber-600 rounded-full text-[10px] font-black">{{ $referredCount }}</span>
                    @endif
                </a>

                <div class="h-6 w-px bg-slate-300 mx-2"></div>

                <a href="#" class="nav-pill" style="opacity: 0.5; cursor: not-allowed;">
                    <i class="fas fa-file-invoice-dollar"></i> Reporting Suite
                </a>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="flex-1 w-full max-w-[1600px] mx-auto">
            <!-- Top Header -->
            <header class="h-16 glass-effect flex items-center justify-between border-b border-slate-200/50 px-10">
                <div class="flex items-center gap-4">
                    <h2 class="text-sm font-black text-slate-400 uppercase tracking-widest">
                        @yield('header_title', 'Finance Control Panel')
                    </h2>
                </div>
                
                <div class="flex items-center gap-6">
                    @php
                        $unreadMails = \App\Models\StaffMessage::where('receiver_id', session('staff_id'))->where('is_read', false)->count();
                    @endphp
                    <a href="{{ route('staff.mail.index') }}" class="relative w-10 h-10 flex items-center justify-center text-slate-400 hover:text-sky-600 transition-colors group" title="Internal Staff Mail">
                        <i class="far fa-envelope text-xl group-hover:scale-110 transition-transform"></i>
                        @if($unreadMails > 0)
                        <span class="absolute top-2 right-2 w-4 h-4 bg-sky-500 text-white text-[8px] font-black rounded-full flex items-center justify-center border-2 border-white">{{ $unreadMails }}</span>
                        @endif
                    </a>

                    <div class="flex items-center gap-2 px-4 py-2 bg-emerald-50 text-emerald-700 rounded-full border border-emerald-100">
                        <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                        <span class="text-[10px] font-black uppercase tracking-widest">System Online</span>
                    </div>
                </div>
            </header>

            <div class="p-10">
                @if(session('success'))
                    <div class="mb-8 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl flex items-center gap-3 animate-fade-in">
                        <i class="fas fa-check-circle"></i>
                        <span class="text-sm font-bold">{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-8 p-4 bg-red-50 border border-red-100 text-red-700 rounded-2xl flex items-center gap-3 animate-fade-in">
                        <i class="fas fa-exclamation-circle"></i>
                        <span class="text-sm font-bold">{{ session('error') }}</span>
                    </div>
                @endif

                @yield('accountant_content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>
