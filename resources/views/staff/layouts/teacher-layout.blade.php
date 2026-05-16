<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Portal - St. Daniel College</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .sidebar-pill { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .sidebar-pill.active { background: #4f46e5; color: white; box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.4); }
    </style>
</head>
<body class="bg-[#F8FAFC]">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-72 bg-white border-r border-slate-200 flex flex-col fixed h-full z-50">
            <div class="p-8">
                <div class="flex items-center gap-3 mb-10">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white">
                        <i class="fas fa-chalkboard-teacher text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-black text-slate-900 leading-none">Teacher</h1>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">St. Daniel College</p>
                    </div>
                </div>

                <nav class="space-y-2">
                    <a href="{{ route('staff.teacher.dashboard') }}" class="sidebar-pill flex items-center gap-4 px-6 py-4 rounded-2xl text-sm font-bold {{ request()->routeIs('staff.teacher.dashboard') ? 'active text-white' : 'text-slate-500 hover:bg-slate-50' }}">
                        <i class="fas fa-th-large w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('staff.teacher.students') }}" class="sidebar-pill flex items-center gap-4 px-6 py-4 rounded-2xl text-sm font-bold {{ request()->routeIs('staff.teacher.students*') ? 'active text-white' : 'text-slate-500 hover:bg-slate-50' }}">
                        <i class="fas fa-users w-5"></i>
                        <span>My Students</span>
                    </a>
                    <a href="{{ route('staff.teacher.results') }}" class="sidebar-pill flex items-center gap-4 px-6 py-4 rounded-2xl text-sm font-bold {{ request()->routeIs('staff.teacher.results*') ? 'active text-white' : 'text-slate-500 hover:bg-slate-50' }}">
                        <i class="fas fa-file-signature w-5"></i>
                        <span>Submit Results</span>
                    </a>
                    <a href="{{ route('staff.referred.queries') }}" class="sidebar-pill flex items-center gap-4 px-6 py-4 rounded-2xl text-sm font-bold {{ request()->routeIs('staff.referred.queries') ? 'active text-white' : 'text-slate-500 hover:bg-slate-50' }}">
                        <i class="fas fa-forward w-5"></i>
                        <span>Referred Queries</span>
                        @php
                            $referredCount = \App\Models\AdmissionMessage::where('assigned_office', session('staff_role'))->where('is_read', false)->count();
                        @endphp
                        @if($referredCount > 0)
                            <span class="ml-auto px-2 py-0.5 bg-rose-500 text-white rounded-full text-[10px] font-black">{{ $referredCount }}</span>
                        @endif
                    </a>
                </nav>
            </div>

            <div class="mt-auto p-8">
                <div class="bg-slate-900 rounded-[2rem] p-6 text-white relative overflow-hidden group">
                    <div class="relative z-10">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Logged in as</p>
                        <p class="text-sm font-bold truncate">{{ session('staff_name') }}</p>
                        <a href="{{ route('staff.logout') }}" class="mt-4 flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-rose-400 hover:text-rose-300 transition-colors">
                            <i class="fas fa-power-off"></i>
                            Logout Session
                        </a>
                    </div>
                    <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-white/5 rounded-full blur-2xl group-hover:bg-white/10 transition-all"></div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-72">
            <!-- Header -->
            <header class="bg-white/80 backdrop-blur-md border-b border-slate-200 sticky top-0 z-40 px-10 py-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-2xl font-black text-slate-900 tracking-tight">@yield('header_title', 'Welcome Back')</h2>
                        <p class="text-slate-500 text-sm font-medium mt-0.5">Teacher Portal & Grading System</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <button class="w-12 h-12 rounded-2xl bg-slate-50 text-slate-400 flex items-center justify-center hover:bg-slate-100 transition-all relative">
                            <i class="fas fa-bell"></i>
                            <span class="absolute top-3 right-3 w-2 h-2 bg-rose-500 rounded-full border-2 border-white"></span>
                        </button>
                        <div class="w-12 h-12 rounded-2xl bg-indigo-600 flex items-center justify-center text-white font-bold">
                            {{ substr(session('staff_name'), 0, 1) }}
                        </div>
                    </div>
                </div>
            </header>

            <div class="p-10">
                @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-100 text-emerald-600 px-6 py-4 rounded-2xl font-bold mb-8 flex items-center gap-3 animate-bounce-in">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
                @endif

                @if(session('error'))
                <div class="bg-rose-50 border border-rose-100 text-rose-600 px-6 py-4 rounded-2xl font-bold mb-8 flex items-center gap-3 animate-bounce-in">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                </div>
                @endif

                @yield('teacher_content')
            </div>
        </main>
    </div>
</body>
</html>
