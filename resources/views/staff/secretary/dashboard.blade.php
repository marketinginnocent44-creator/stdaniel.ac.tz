@extends('staff.layouts.secretary-layout')

@section('header_title', 'Secretary Command Center')

@section('secretary_content')
<div class="animate-fade-in space-y-6">
    <!-- Welcome Banner -->
    <div class="relative bg-primary dark:bg-slate-800 rounded-3xl p-8 overflow-hidden shadow-2xl shadow-primary/20 border border-slate-800 dark:border-slate-700">
        <!-- Abstract Shapes -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-secondary/20 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-10 w-48 h-48 bg-accent/20 rounded-full blur-3xl translate-y-1/2"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <span class="inline-block px-3 py-1 bg-white/10 border border-white/20 rounded-lg text-[10px] font-black text-secondary uppercase tracking-widest mb-3 backdrop-blur-sm">System Update Available</span>
                <h2 class="text-3xl font-black text-white tracking-tight mb-2">Welcome back, {{ auth()->user()->name ?? 'Secretary' }}!</h2>
                <p class="text-slate-400 font-medium max-w-xl">You have <strong class="text-white">{{ $stats['pending_requests'] ?? 0 }} pending document requests</strong> and <strong class="text-white">{{ $stats['today_appointments'] ?? 0 }} scheduled meetings</strong> today. Let's get started.</p>
            </div>
            
            <div class="flex items-center gap-3">
                <a href="{{ route('staff.secretary.documents') }}" class="px-5 py-2.5 bg-white text-primary rounded-xl font-bold hover:bg-slate-100 transition-colors shadow-lg flex items-center gap-2 text-sm">
                    <i class="fas fa-file-signature"></i> Draft Letter
                </a>
                <a href="{{ route('staff.secretary.appointments') }}" class="px-5 py-2.5 bg-secondary text-white rounded-xl font-bold hover:bg-emerald-600 transition-colors shadow-lg shadow-secondary/30 flex items-center gap-2 text-sm">
                    <i class="fas fa-plus"></i> New Meeting
                </a>
            </div>
        </div>
    </div>

    <!-- Key Metrics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Students -->
        <a href="{{ route('staff.secretary.students') }}" class="block bg-white dark:bg-slate-800 rounded-2xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm relative overflow-hidden group hover:border-secondary hover:shadow-lg transition-all cursor-pointer">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700 flex items-center justify-center group-hover:bg-secondary group-hover:text-white group-hover:border-secondary transition-all">
                    <i class="fas fa-user-graduate text-slate-400 group-hover:text-white text-xl"></i>
                </div>
                <span class="flex items-center gap-1 text-[10px] font-bold text-emerald-600 bg-emerald-50 dark:bg-emerald-900/30 px-2 py-1 rounded-md"><i class="fas fa-arrow-up"></i> Active</span>
            </div>
            <h3 class="text-3xl font-black text-primary dark:text-white mb-1">{{ $stats['total_students'] ?? 0 }}</h3>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Enrolled Students</p>
        </a>

        <!-- Total Staff -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm relative overflow-hidden group hover:border-blue-500 hover:shadow-lg transition-all cursor-pointer">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700 flex items-center justify-center group-hover:bg-blue-500 group-hover:text-white group-hover:border-blue-500 transition-all">
                    <i class="fas fa-chalkboard-teacher text-slate-400 group-hover:text-white text-xl"></i>
                </div>
                <span class="flex items-center gap-1 text-[10px] font-bold text-slate-500 bg-slate-100 dark:bg-slate-700 px-2 py-1 rounded-md">Stable</span>
            </div>
            <h3 class="text-3xl font-black text-primary dark:text-white mb-1">{{ \App\Models\Staff::count() }}</h3>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Active Staff Members</p>
        </div>

        <!-- Pending Letters -->
        <a href="{{ route('staff.secretary.documents') }}" class="block bg-white dark:bg-slate-800 rounded-2xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm relative overflow-hidden group hover:border-accent hover:shadow-lg transition-all cursor-pointer">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700 flex items-center justify-center group-hover:bg-accent group-hover:text-white group-hover:border-accent transition-all">
                    <i class="fas fa-envelope-open-text text-slate-400 group-hover:text-white text-xl"></i>
                </div>
                @if(($stats['pending_requests'] ?? 0) > 0)
                <span class="flex items-center gap-1 text-[10px] font-bold text-red-600 bg-red-50 dark:bg-red-900/30 px-2 py-1 rounded-md"><i class="fas fa-exclamation-circle"></i> Action Needed</span>
                @else
                <span class="flex items-center gap-1 text-[10px] font-bold text-emerald-600 bg-emerald-50 dark:bg-emerald-900/30 px-2 py-1 rounded-md"><i class="fas fa-check-circle"></i> Cleared</span>
                @endif
            </div>
            <h3 class="text-3xl font-black text-primary dark:text-white mb-1">{{ $stats['pending_requests'] ?? 0 }}</h3>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Pending Requests</p>
        </a>

        <!-- Upcoming Meetings -->
        <a href="{{ route('staff.secretary.appointments') }}" class="block bg-white dark:bg-slate-800 rounded-2xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm relative overflow-hidden group hover:border-indigo-500 hover:shadow-lg transition-all cursor-pointer">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700 flex items-center justify-center group-hover:bg-indigo-500 group-hover:text-white group-hover:border-indigo-500 transition-all">
                    <i class="fas fa-handshake text-slate-400 group-hover:text-white text-xl"></i>
                </div>
            </div>
            <h3 class="text-3xl font-black text-primary dark:text-white mb-1">{{ $stats['today_appointments'] ?? 0 }}</h3>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Meetings Today</p>
        </a>
    </div>

    <!-- Main Content Split -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Document Management & Letters (Col Span 2) -->
        <div class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col">
            <div class="p-6 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center bg-slate-50/50 dark:bg-slate-800/50">
                <h3 class="font-black text-slate-800 dark:text-white flex items-center gap-3 uppercase text-xs tracking-widest">
                    <i class="fas fa-file-invoice text-secondary"></i> Letter & Document Management
                </h3>
                <div class="flex gap-2">
                    <a href="{{ route('staff.secretary.documents') }}" class="text-[10px] font-black text-primary dark:text-white uppercase tracking-widest bg-white dark:bg-slate-700 px-4 py-2 rounded-lg border border-slate-200 dark:border-slate-600 hover:bg-slate-50 transition-all shadow-sm flex items-center gap-2">
                        <i class="fas fa-folder-open"></i> View Archive
                    </a>
                </div>
            </div>
            
            <div class="p-6 flex-1">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 dark:border-slate-700">
                            <th class="pb-3 text-[10px] font-black uppercase tracking-widest text-slate-400">Document Name</th>
                            <th class="pb-3 text-[10px] font-black uppercase tracking-widest text-slate-400">Owner</th>
                            <th class="pb-3 text-[10px] font-black uppercase tracking-widest text-slate-400">Date Uploaded</th>
                            <th class="pb-3 text-[10px] font-black uppercase tracking-widest text-slate-400">Status</th>
                            <th class="pb-3 text-[10px] font-black uppercase tracking-widest text-slate-400 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 dark:divide-slate-700/50">
                        @php
                            $recentDocs = \App\Models\RegistrationDocument::with('registration')->latest()->take(4)->get();
                        @endphp
                        @forelse($recentDocs as $doc)
                        <tr class="group hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors">
                            <td class="py-4">
                                <div class="font-bold text-sm text-primary dark:text-white">{{ ucwords(str_replace('_', ' ', $doc->document_type)) }}</div>
                                <div class="text-[10px] text-slate-500 uppercase tracking-widest">Type: {{ strtoupper(pathinfo($doc->file_path, PATHINFO_EXTENSION)) }}</div>
                            </td>
                            <td class="py-4">
                                <div class="font-bold text-sm text-slate-800 dark:text-slate-200">{{ $doc->registration->first_name ?? 'Unknown' }} {{ $doc->registration->last_name ?? '' }}</div>
                                <div class="text-[10px] text-slate-500 uppercase tracking-widest">ID: #{{ $doc->registration_id }}</div>
                            </td>
                            <td class="py-4 text-xs font-bold text-slate-500 dark:text-slate-400">{{ $doc->created_at->format('M d, Y') }}</td>
                            <td class="py-4">
                                @if($doc->status == 'verified')
                                    <span class="px-2 py-1 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 border border-emerald-100 dark:border-emerald-800 rounded-md text-[10px] font-black uppercase tracking-widest">Verified</span>
                                @elseif($doc->status == 'rejected')
                                    <span class="px-2 py-1 bg-red-50 dark:bg-red-900/30 text-red-600 border border-red-100 dark:border-red-800 rounded-md text-[10px] font-black uppercase tracking-widest">Rejected</span>
                                @else
                                    <span class="px-2 py-1 bg-amber-50 dark:bg-amber-900/30 text-amber-600 border border-amber-100 dark:border-amber-800 rounded-md text-[10px] font-black uppercase tracking-widest">Pending</span>
                                @endif
                            </td>
                            <td class="py-4 text-right">
                                <a href="{{ route('staff.secretary.documents') }}" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-500 hover:text-secondary hover:bg-slate-200 dark:hover:bg-slate-600 transition-colors text-xs font-bold">Review</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400 font-bold">
                                No recent documents uploaded.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- System Announcements / Communication Center -->
        <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col">
            <div class="p-6 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center bg-slate-50/50 dark:bg-slate-800/50">
                <h3 class="font-black text-slate-800 dark:text-white flex items-center gap-3 uppercase text-xs tracking-widest">
                    <i class="fas fa-broadcast-tower text-indigo-500"></i> Active Broadcasts
                </h3>
            </div>
            
            <div class="p-6 space-y-4 flex-1">
                @php
                    $recentAnnouncements = \App\Models\Announcement::latest()->take(4)->get();
                @endphp
                @forelse($recentAnnouncements as $announcement)
                <div class="p-4 rounded-2xl border border-slate-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 relative group">
                    <div class="absolute left-0 top-0 bottom-0 w-1 rounded-l-2xl {{ $announcement->is_active ? 'bg-secondary' : 'bg-slate-300' }}"></div>
                    <div class="flex justify-between items-start pl-2">
                        <div>
                            <div class="font-bold text-slate-800 dark:text-white text-xs mb-1 line-clamp-2 leading-relaxed">{{ $announcement->message }}</div>
                            <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $announcement->sender_office }}</div>
                        </div>
                        <div class="shrink-0 text-[10px] font-bold text-slate-400 ml-2">{{ $announcement->created_at->format('M d') }}</div>
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-slate-400 font-bold">
                    No active announcements.
                </div>
                @endforelse
            </div>
            <div class="p-4 border-t border-slate-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50 text-center">
                <a href="{{ route('staff.secretary.announcements') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 transition-colors">Manage Communication Center <i class="fas fa-arrow-right ml-1"></i></a>
            </div>
        </div>
    </div>
</div>
@endsection