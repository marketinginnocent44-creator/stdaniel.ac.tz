@extends('staff.layouts.accountant-layout')

@section('header_title', 'Fee Structure Management')

@section('accountant_content')
<div class="animate-fade-in">
    <!-- Header Section -->
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Institutional Billing</h2>
            <p class="text-slate-500 font-medium mt-1">Configure global fee structures for all vocational programs</p>
        </div>
    </div>

    <!-- Fee Configuration Grid -->
    <div class="space-y-6">
        @foreach($courses->groupBy('category.name') as $category => $categoryCourses)
            <div class="mb-12">
                <div class="flex items-center gap-4 mb-6">
                    <div class="h-[2px] flex-1 bg-slate-100"></div>
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] flex items-center gap-2">
                        <i class="fas fa-folder-open text-sky-500"></i> {{ $category ?: 'General Programs' }}
                    </span>
                    <div class="h-[2px] flex-1 bg-slate-100"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                    @foreach($categoryCourses as $course)
                        <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden group hover:shadow-xl hover:shadow-sky-500/5 transition-all duration-500 flex flex-col">
                            <div class="p-8 border-b border-slate-50 bg-slate-50/30">
                                <div class="flex justify-between items-start mb-4">
                                    <div class="w-12 h-12 rounded-2xl bg-white shadow-sm flex items-center justify-center text-sky-600 border border-slate-100 overflow-hidden">
                                        @if($course->image)
                                            <img src="{{ asset('storage/'.$course->image) }}" class="w-full h-full object-cover">
                                        @else
                                            <i class="fas fa-graduation-cap"></i>
                                        @endif
                                    </div>
                                    <span class="text-[10px] font-black bg-white/80 border border-slate-100 px-3 py-1 rounded-full uppercase tracking-widest text-slate-400">
                                        {{ $course->code }}
                                    </span>
                                </div>
                                <h3 class="text-lg font-black text-slate-900 leading-tight mb-1">{{ $course->name }}</h3>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Global Fee Configuration</p>
                            </div>

                            <div class="p-8 flex-1">
                                <form action="{{ route('staff.accountant.fees.update', $course->id) }}" method="POST" class="space-y-5">
                                    @csrf
                                    <!-- Tuition Fee -->
                                    <div class="relative group/field">
                                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block ml-1 group-focus-within/field:text-sky-600 transition-colors">Tuition Fee (TZS)</label>
                                        <div class="relative items-center flex">
                                            <span class="absolute left-4 text-slate-300 font-black text-sm">TZS</span>
                                            <input type="number" name="fee" value="{{ (int)$course->fee }}" class="w-full pl-14 pr-4 py-3.5 bg-slate-50 border border-slate-100 rounded-2xl text-sm font-black text-slate-900 focus:outline-none focus:ring-4 focus:ring-sky-500/5 focus:border-sky-500 transition-all" required>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <!-- Uniform -->
                                        <div class="relative group/field">
                                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block ml-1">Uniform</label>
                                            <input type="number" name="uniform_fee" value="{{ (int)$course->uniform_fee }}" class="w-full px-4 py-3.5 bg-slate-50 border border-slate-100 rounded-2xl text-sm font-black text-slate-900 focus:outline-none focus:ring-4 focus:ring-sky-500/5 focus:border-sky-500 transition-all">
                                        </div>
                                        <!-- Stationery -->
                                        <div class="relative group/field">
                                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block ml-1">Stationery</label>
                                            <input type="number" name="stationery_fee" value="{{ (int)$course->stationery_fee }}" class="w-full px-4 py-3.5 bg-slate-50 border border-slate-100 rounded-2xl text-sm font-black text-slate-900 focus:outline-none focus:ring-4 focus:ring-sky-500/5 focus:border-sky-500 transition-all">
                                        </div>
                                    </div>

                                    <div class="relative group/field">
                                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block ml-1">Application Form</label>
                                        <input type="number" name="form_fee" value="{{ (int)$course->form_fee }}" class="w-full px-4 py-3.5 bg-slate-50 border border-slate-100 rounded-2xl text-sm font-black text-slate-900 focus:outline-none focus:ring-4 focus:ring-sky-500/5 focus:border-sky-500 transition-all">
                                    </div>

                                    <button type="submit" class="w-full py-4 bg-slate-900 text-white rounded-2xl shadow-xl shadow-slate-900/10 text-[10px] font-black uppercase tracking-[0.2em] hover:bg-sky-600 hover:shadow-sky-500/20 transition-all flex items-center justify-center gap-2 group">
                                        <i class="fas fa-save opacity-50 group-hover:scale-110 transition-transform"></i> Commit Changes
                                    </button>
                                </form>
                            </div>

                            <!-- Summary Footer -->
                            <div class="px-8 py-5 bg-slate-50/50 border-t border-slate-50">
                                <div class="flex justify-between items-center">
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Total Baseline</span>
                                    <span class="text-md font-black text-slate-900">
                                        {{ number_format($course->fee + $course->uniform_fee + $course->stationery_fee + $course->form_fee) }} <span class="text-[10px] opacity-50">TZS</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
