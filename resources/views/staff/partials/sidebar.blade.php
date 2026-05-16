<nav class="w-full bg-white border-b border-slate-200 sticky top-0 z-50 shadow-sm" style="font-family: 'Plus Jakarta Sans', sans-serif;">
    <div class="px-8 py-4 flex items-center justify-between border-b border-slate-100">
        <div class="flex items-center gap-4">
            <div class="w-10 h-10 bg-sky-500 rounded-xl flex items-center justify-center text-white shadow-lg shadow-sky-500/30">
                <i class="fas fa-shield-alt text-xl"></i>
            </div>
            <div>
                <h1 class="text-lg font-black text-slate-800 leading-none tracking-tight">ST. DANIEL</h1>
                <p class="text-[10px] font-bold text-sky-600 uppercase tracking-widest mt-1">Staff Portal</p>
            </div>
        </div>
        <div class="flex items-center gap-6">
            <div class="text-right hidden sm:block">
                <div class="text-sm font-black text-slate-800">{{ session('staff_name', 'Staff Member') }}</div>
                <div class="text-[10px] text-slate-500 font-bold uppercase tracking-widest">{{ session('staff_role', 'Admin') }}</div>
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
    <div class="px-8 py-3 flex gap-3 overflow-x-auto custom-scrollbar items-center bg-slate-50/50 border-b border-slate-200">
        <a href="{{ route('staff.dashboard') }}" class="nav-pill {{ request()->routeIs('staff.dashboard') ? 'nav-pill-active' : '' }}">
            <i class="fas fa-tachometer-alt"></i> Command Hub
        </a>

        <a href="{{ route('staff.registrations') }}" class="nav-pill {{ request()->routeIs('staff.registrations*') ? 'nav-pill-active' : '' }}">
            <i class="fas fa-id-card"></i> Registrations
        </a>

        <div class="h-6 w-px bg-slate-300 mx-2"></div>

        <a href="{{ route('staff.dashboard') }}#analytics" class="nav-pill">
            <i class="fas fa-chart-line"></i> Analytics
        </a>

        <a href="{{ route('staff.registrations') }}?status=pending" class="nav-pill">
            <i class="fas fa-clipboard-check"></i> Evaluation Panel
        </a>

        <div class="h-6 w-px bg-slate-300 mx-2"></div>

        @if(session('staff_role') == 'admission' || session('staff_role') == 'admin')
        <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest whitespace-nowrap mr-2">Staff &amp; Teachers</span>

        <a href="{{ route('staff.admission.staff.index') }}" class="nav-pill {{ request()->routeIs('staff.admission.staff.*') ? 'nav-pill-active' : '' }}">
            <i class="fas fa-users"></i> Staff Members
        </a>

        <a href="{{ route('staff.admission.teachers.index') }}" class="nav-pill {{ request()->routeIs('staff.admission.teachers.*') ? 'nav-pill-active' : '' }}">
            <i class="fas fa-chalkboard-teacher"></i> Teacher Registry
        </a>

        <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest whitespace-nowrap mr-2">Policies &amp; Batches</span>

        <a href="{{ route('staff.admission.policies') }}" class="nav-pill {{ request()->routeIs('staff.admission.policies*') ? 'nav-pill-active' : '' }}">
            <i class="fas fa-file-contract"></i> Admission Policies
        </a>

        <a href="{{ route('staff.admission.batches') }}" class="nav-pill {{ request()->routeIs('staff.admission.batches*') ? 'nav-pill-active' : '' }}">
            <i class="fas fa-layer-group"></i> Intake Batches
        </a>

        <div class="h-6 w-px bg-slate-300 mx-2"></div>
        @endif

        @if(session('staff_role') == 'secretary' || session('staff_role') == 'admin')
        <a href="{{ route('staff.secretary.dashboard') }}" class="nav-pill">
            <i class="fas fa-desktop"></i> Secretary Office
        </a>
        @endif

        @if(session('staff_role') == 'chancellor' || session('staff_role') == 'admin')
        <a href="{{ route('staff.chancellor.dashboard') }}" class="nav-pill" style="background: #0f172a; color: white;">
            <i class="fas fa-crown" style="color: #fbbf24;"></i> Chancellor Hub
        </a>
        @endif

        @if(session('staff_role') == 'admin')
        <a href="{{ route('staff.settings.index') }}" class="nav-pill">
            <i class="fas fa-cog"></i> Settings
        </a>
        @endif

        @if(session('staff_role') == 'secretary')
        <a href="mailto:stdanielvtc@gmail.com" class="nav-pill" style="background: #ea4335; color: white;">
            <i class="fas fa-envelope"></i> College Emails
        </a>
        @endif

        <a href="{{ route('staff.mail.index') }}" class="nav-pill {{ request()->routeIs('staff.mail.index') ? 'nav-pill-active' : '' }}" style="color: #2563EB;">
            <i class="fas fa-comments"></i> Internal Messages
        </a>

        @if(session('staff_role') == 'admission' || session('staff_role') == 'admin')
        <a href="{{ route('staff.admission.queries') }}" class="nav-pill {{ request()->routeIs('staff.admission.queries') ? 'nav-pill-active' : '' }}" style="background: #8b5cf6; color: white;">
            <i class="fas fa-question-circle"></i> Open Queries
            @php
                $unreadQueries = \App\Models\AdmissionMessage::where('sender_type', '!=', 'staff')->where('is_read', false)->count();
            @endphp
            @if($unreadQueries > 0)
                <span class="ml-1 px-1.5 py-0.5 bg-white text-brand rounded-full text-[10px] font-black">{{ $unreadQueries }}</span>
            @endif
        </a>
        @endif

        @if(!in_array(session('staff_role'), ['admission', 'admin']))
        <a href="{{ route('staff.referred.queries') }}" class="nav-pill {{ request()->routeIs('staff.referred.queries') ? 'nav-pill-active' : '' }}" style="background: #eff6ff; color: #2563eb;">
            <i class="fas fa-forward"></i> Referred to Me
            @php
                $referredCount = \App\Models\AdmissionMessage::where('assigned_office', session('staff_role'))->where('is_read', false)->count();
            @endphp
            @if($referredCount > 0)
                <span class="ml-1 px-1.5 py-0.5 bg-white text-amber-600 rounded-full text-[10px] font-black">{{ $referredCount }}</span>
            @endif
        </a>
        @endif

        <div class="h-6 w-px bg-slate-300 mx-2 flex-shrink-0"></div>

        <a href="{{ route('home') }}" class="nav-pill" style="background: #dc2626; color: white; border: none; box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3);" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
            <i class="fas fa-home"></i> Back to Homepage
        </a>
    </div>
</nav>

<style>
.custom-scrollbar::-webkit-scrollbar { height: 6px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 6px; }
.custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
</style>