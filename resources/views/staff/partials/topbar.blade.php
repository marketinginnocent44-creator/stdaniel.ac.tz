<header class="h-20 sticky top-0 z-40 px-10 flex items-center justify-between border-b border-slate-200/50" style="background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);">
    <div class="flex items-center gap-4">
        <button type="button" onclick="toggleSidebar()" class="md:hidden p-2 rounded-lg bg-white/50 hover:bg-white text-slate-500 shadow-sm border border-slate-200">
            <i class="fas fa-bars"></i>
        </button>
        <h2 class="text-sm font-black text-slate-400 uppercase tracking-widest">
            {{ $title ?? 'Staff Control Panel' }}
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

        @if(!in_array(session('staff_role'), ['admission', 'admin']))
            @php
                $referredCount = \App\Models\AdmissionMessage::where('assigned_office', session('staff_role'))->where('is_read', false)->count();
            @endphp
            <a href="{{ route('staff.referred.queries') }}" class="relative w-10 h-10 flex items-center justify-center text-slate-400 hover:text-amber-500 transition-colors group" title="Referred Queries">
                <i class="fas fa-forward text-xl group-hover:scale-110 transition-transform"></i>
                @if($referredCount > 0)
                <span class="absolute top-2 right-2 w-4 h-4 bg-amber-500 text-white text-[8px] font-black rounded-full flex items-center justify-center border-2 border-white">{{ $referredCount }}</span>
                @endif
            </a>
        @endif

        <div class="flex items-center gap-2 px-4 py-2 bg-emerald-50 text-emerald-700 rounded-full border border-emerald-100 hidden sm:flex">
            <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
            <span class="text-[10px] font-black uppercase tracking-widest">System Online</span>
        </div>
    </div>
</header>
