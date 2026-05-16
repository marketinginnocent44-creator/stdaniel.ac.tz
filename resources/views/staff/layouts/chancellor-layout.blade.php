<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chancellor Executive Dashboard - St. Daniel Vocational Training Center</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        executive: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#475569',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#0f172a',
                        },
                        brand: '#dc2626'
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    
    <style>
        .glass-nav {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }
        .executive-card {
            background: white;
            border-radius: 24px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .executive-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
            border-color: #dc262633;
        }
        .animate-slide-up {
            animation: slideUp 0.6s ease-out forwards;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body class="bg-executive-50 font-sans text-executive-800 custom-scrollbar">

    <!-- Top Navigation -->
    <nav class="glass-nav sticky top-0 z-50 px-8 py-4 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-10 h-10 bg-brand rounded-xl flex items-center justify-center text-white shadow-lg shadow-brand/20">
                <i class="fas fa-crown text-xl"></i>
            </div>
            <div>
                <h1 class="text-lg font-black text-executive-900 leading-none tracking-tight uppercase">
                    {{ str_replace('_', ' ', session('staff_role', 'CHANCELLOR')) }}
                </h1>
                <p class="text-[10px] font-bold text-executive-500 uppercase tracking-widest mt-1">Executive Decision Hub</p>
            </div>
            <div class="h-8 w-px bg-executive-200 mx-2"></div>
            <a href="{{ route('staff.mail.index') }}" class="px-4 py-2 bg-slate-800 text-white text-[10px] font-black uppercase tracking-widest rounded-full shadow-lg hover:translate-y-[-2px] transition-all flex items-center gap-2">
                <i class="fas fa-envelope"></i> Internal Mail
            </a>
            <a href="{{ route('staff.referred.queries') }}" class="px-4 py-2 bg-amber-500 text-white text-[10px] font-black uppercase tracking-widest rounded-full shadow-lg hover:translate-y-[-2px] transition-all flex items-center gap-2">
                <i class="fas fa-forward"></i> Referred to Me
                @php
                    $referredCount = \App\Models\AdmissionMessage::where('assigned_office', session('staff_role'))->where('is_read', false)->count();
                @endphp
                @if($referredCount > 0)
                    <span class="ml-1 px-1.5 py-0.5 bg-white text-amber-600 rounded-full text-[10px] font-black">{{ $referredCount }}</span>
                @endif
            </a>
            <a href="{{ route('home') }}" class="px-4 py-2 bg-brand text-white text-[10px] font-black uppercase tracking-widest rounded-full shadow-lg shadow-brand/20 hover:translate-y-[-2px] transition-all flex items-center gap-2">
                <i class="fas fa-home"></i> Back to Homepage
            </a>
        </div>

        <div class="flex items-center gap-8">
            <!-- Global Date Filter -->
            <div class="hidden lg:flex items-center bg-white border border-executive-200 rounded-full px-4 py-1.5 gap-3">
                <i class="far fa-calendar text-executive-400 text-xs"></i>
                <select class="text-xs font-bold text-executive-600 bg-transparent border-none focus:ring-0 cursor-pointer">
                    <option>Academic Year 2026/2027</option>
                    <option>Academic Year 2025/2026</option>
                </select>
            </div>

            <div class="flex items-center gap-5">
                @php
                    $unreadMails = \App\Models\StaffMessage::where('receiver_id', session('staff_id'))->where('is_read', false)->count();
                @endphp
                <a href="{{ route('staff.mail.index') }}" class="relative w-10 h-10 flex items-center justify-center text-executive-500 hover:text-brand transition-colors group" title="Internal Staff Mail">
                    <i class="far fa-envelope text-xl group-hover:scale-110 transition-transform"></i>
                    @if($unreadMails > 0)
                    <span class="absolute top-2 right-2 w-4 h-4 bg-brand text-white text-[8px] font-black rounded-full flex items-center justify-center border-2 border-white">{{ $unreadMails }}</span>
                    @endif
                </a>
                
                <div class="h-8 w-px bg-executive-200"></div>

                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <p class="text-xs font-black text-executive-900 leading-none">{{ session('staff_name', 'Executive Office') }}</p>
                        <p class="text-[10px] font-bold text-executive-400 uppercase mt-1 tracking-widest">{{ str_replace('_', ' ', session('staff_role', 'Admin')) }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-executive-900 flex items-center justify-center text-white font-bold text-sm">
                        {{ strtoupper(substr(session('staff_name', 'E'), 0, 1)) }}
                    </div>
                </div>

                <form action="{{ route('staff.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-10 h-10 flex items-center justify-center bg-executive-100 hover:bg-brand hover:text-white text-executive-600 rounded-xl transition-all">
                        <i class="fas fa-power-off"></i>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-[1600px] mx-auto px-8 py-10">
        @yield('chancellor_content')
    </main>

    @stack('scripts')
</body>
</html>
