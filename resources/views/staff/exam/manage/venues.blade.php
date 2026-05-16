@extends('staff.layouts.exam-layout')

@section('header_title', 'Examination Venues')

@section('exam_content')
<div class="animate-fade-in">
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Venues & Rooms</h2>
            <p class="text-slate-500 font-medium mt-1">Manage physical locations for examination sessions.</p>
        </div>
        <button onclick="document.getElementById('venueModal').classList.remove('hidden')" class="bg-slate-900 text-white px-6 py-3 rounded-2xl font-bold hover:shadow-lg transition-all flex items-center gap-2">
            <i class="fas fa-plus"></i> Add New Venue
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($venues as $venue)
        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-md transition-all group">
            <div class="flex justify-between items-start mb-6">
                <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i class="fas fa-door-open text-2xl"></i>
                </div>
                <div class="flex gap-2">
                    <button class="p-2 text-slate-400 hover:text-indigo-600 transition-colors"><i class="fas fa-edit"></i></button>
                    <button class="p-2 text-slate-400 hover:text-rose-600 transition-colors"><i class="fas fa-trash-alt"></i></button>
                </div>
            </div>
            <h3 class="text-xl font-black text-slate-900 mb-2">{{ $venue->name }}</h3>
            <p class="text-slate-500 text-sm font-medium mb-6 leading-relaxed">{{ $venue->description ?? 'No description provided.' }}</p>
            
            <div class="flex items-center justify-between pt-6 border-t border-slate-50">
                <div class="flex items-center gap-2">
                    <i class="fas fa-users text-slate-400 text-xs"></i>
                    <span class="text-xs font-black text-slate-400 uppercase tracking-widest">Capacity: {{ $venue->capacity }}</span>
                </div>
                <span class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-[10px] font-black uppercase tracking-tight">Available</span>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-slate-50 border border-dashed border-slate-200 p-20 rounded-[3rem] text-center">
            <div class="flex flex-col items-center opacity-30">
                <i class="fas fa-building text-5xl mb-6"></i>
                <p class="text-sm font-black text-slate-500 uppercase tracking-widest">No venues registered yet</p>
            </div>
        </div>
        @endforelse
    </div>
</div>

<!-- Modal -->
<div id="venueModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
    <div class="bg-white rounded-[2.5rem] w-full max-w-xl overflow-hidden shadow-2xl animate-slide-up">
        <div class="p-8 border-b border-slate-50 flex justify-between items-center">
            <h3 class="text-xl font-black text-slate-900 tracking-tight">Register New Venue</h3>
            <button onclick="document.getElementById('venueModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-900 transition-colors">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('staff.exam.venues.store') }}" method="POST" class="p-8 space-y-6">
            @csrf
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Venue Name</label>
                <input type="text" name="name" required placeholder="e.g. Main Hall" class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-4 focus:ring-indigo-100 transition-all outline-none">
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Seating Capacity</label>
                <input type="number" name="capacity" required placeholder="100" class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-4 focus:ring-indigo-100 transition-all outline-none">
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Description (Optional)</label>
                <textarea name="description" rows="3" placeholder="Additional details..." class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-4 focus:ring-indigo-100 transition-all outline-none resize-none"></textarea>
            </div>
            <div class="pt-4 flex gap-4">
                <button type="submit" class="flex-1 bg-slate-900 text-white font-black py-4 rounded-2xl hover:shadow-xl transition-all uppercase tracking-widest text-xs">
                    Save Venue
                </button>
                <button type="button" onclick="document.getElementById('venueModal').classList.add('hidden')" class="px-8 bg-slate-50 text-slate-400 font-black py-4 rounded-2xl uppercase tracking-widest text-xs">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
