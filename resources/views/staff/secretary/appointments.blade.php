@extends('staff.layouts.secretary-layout')

@section('secretary_content')
<div class="animate-fade-in">
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Meeting & Agenda Hub</h2>
            <p class="text-slate-500 font-medium mt-1">Institutional Calendar • Office Appointments & Guest Coordination.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Scheduling Form -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden sticky top-10 transition-all hover:shadow-md">
                <div class="p-6 border-b border-slate-50 bg-slate-50/30">
                    <h3 class="font-black text-slate-800 flex items-center gap-3 uppercase text-xs tracking-widest">
                        <i class="fas fa-calendar-plus text-emerald-500"></i> New Protocol
                    </h3>
                </div>
                <div class="p-8">
                    <form method="POST" action="{{ route('staff.secretary.appointment.create') }}" class="space-y-6">
                        @csrf
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Event Title</label>
                            <input type="text" name="title" required placeholder="e.g., Application Review" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-50 focus:border-blue-400 text-sm font-bold text-slate-700 transition-all outline-none">
                        </div>
                        
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Student Link (ST-ID)</label>
                            <div class="relative flex items-center">
                                <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-blue-600 font-black text-xs">
                                    ST-
                                </div>
                                <input type="number" name="student_id" placeholder="00102" class="w-full pl-12 pr-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-50 focus:border-blue-400 text-sm font-bold text-slate-700 transition-all outline-none">
                            </div>
                            <p class="text-[9px] text-slate-400 font-bold mt-2 uppercase tracking-tight">Optional: Leaves as Internal Meeting</p>
                        </div>

                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Date</label>
                                <input type="date" name="date" required class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-50 focus:border-blue-400 text-sm font-bold text-slate-700 transition-all outline-none">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Time</label>
                                <input type="time" name="time" required class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-50 focus:border-blue-400 text-sm font-bold text-slate-700 transition-all outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Agenda Description</label>
                            <textarea name="description" rows="4" placeholder="Briefly state importance..." class="w-full p-5 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-50 focus:border-blue-400 text-sm font-bold text-slate-700 transition-all outline-none resize-none"></textarea>
                        </div>

                        <button type="submit" class="w-full py-4 bg-emerald-600 hover:bg-emerald-700 text-white text-[10px] font-black rounded-2xl transition-all shadow-xl shadow-emerald-200/50 flex items-center justify-center gap-3 uppercase tracking-widest">
                            <i class="fas fa-save"></i> Save Appointment
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Upcoming Agenda -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-10 h-full min-h-[600px] transition-all hover:shadow-md">
                <h3 class="font-black text-slate-900 text-xs uppercase tracking-widest mb-10 flex items-center gap-3">
                    <i class="fas fa-list text-blue-600"></i> Active Agenda Pipeline
                </h3>
                
                <div class="flex flex-col items-center justify-center h-[400px] text-center border-2 border-dashed border-slate-50 rounded-[2.5rem] bg-slate-50/30 p-10">
                    <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center mb-6 text-slate-100 shadow-sm border border-slate-50">
                        <i class="fas fa-calendar-alt text-4xl"></i>
                    </div>
                    <h4 class="text-2xl font-black text-slate-900 mb-3 uppercase tracking-tighter">Agenda Clear</h4>
                    <p class="text-slate-400 font-bold text-sm max-w-xs mx-auto leading-relaxed">System scans show no active upcoming appointments scheduled in the institutional calendar.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection