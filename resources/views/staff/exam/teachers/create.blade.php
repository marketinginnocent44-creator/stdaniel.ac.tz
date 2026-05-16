@extends('staff.layouts.exam-layout')

@section('header_title', 'Register New Teacher')

@section('exam_content')
<div class="animate-fade-in max-w-4xl">
    <div class="mb-10">
        <h2 class="text-3xl font-black text-slate-900 tracking-tight">Add New Teacher</h2>
        <p class="text-slate-500 font-medium mt-1">Create a teacher account with full profile details.</p>
    </div>

    <form action="{{ route('staff.exam.teachers.store') }}" method="POST" class="space-y-8">
        @csrf
        
        <div class="bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Employee ID -->
                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Employee ID / Staff Number</label>
                    <input type="text" name="employee_id" required value="{{ old('employee_id') }}" class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl px-6 py-4 font-bold text-slate-700 outline-none focus:border-indigo-600 focus:bg-white transition-all" placeholder="e.g. TCH/2026/001">
                    @error('employee_id') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <!-- Full Name -->
                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Full Name</label>
                    <input type="text" name="name" required value="{{ old('name') }}" class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl px-6 py-4 font-bold text-slate-700 outline-none focus:border-indigo-600 focus:bg-white transition-all" placeholder="Enter teacher's full name">
                    @error('name') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <!-- Email -->
                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Official Email (@stdaniel.ac.tz)</label>
                    <input type="email" name="email" required value="{{ old('email') }}" class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl px-6 py-4 font-bold text-slate-700 outline-none focus:border-indigo-600 focus:bg-white transition-all" placeholder="email@stdaniel.ac.tz">
                    @error('email') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <!-- Phone -->
                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Phone Number</label>
                    <input type="text" name="phone" required value="{{ old('phone') }}" class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl px-6 py-4 font-bold text-slate-700 outline-none focus:border-indigo-600 focus:bg-white transition-all" placeholder="+255 ...">
                    @error('phone') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <!-- Specialization -->
                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Specialization / Department</label>
                    <input type="text" name="specialization" required value="{{ old('specialization') }}" class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl px-6 py-4 font-bold text-slate-700 outline-none focus:border-indigo-600 focus:bg-white transition-all" placeholder="e.g. Electrical Engineering">
                    @error('specialization') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <!-- Joining Date -->
                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Joining Date</label>
                    <input type="date" name="joining_date" required value="{{ old('joining_date') }}" class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl px-6 py-4 font-bold text-slate-700 outline-none focus:border-indigo-600 focus:bg-white transition-all">
                    @error('joining_date') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Address -->
            <div class="space-y-3">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Residential Address</label>
                <textarea name="address" rows="3" class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl px-6 py-4 font-bold text-slate-700 outline-none focus:border-indigo-600 focus:bg-white transition-all" placeholder="Enter teacher's home address...">{{ old('address') }}</textarea>
            </div>
        </div>

        <div class="bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-8">
            <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest flex items-center gap-3">
                <i class="fas fa-lock text-indigo-600"></i>
                Security & Authentication
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Password -->
                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Password</label>
                    <input type="password" name="password" required class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl px-6 py-4 font-bold text-slate-700 outline-none focus:border-indigo-600 focus:bg-white transition-all" placeholder="Min 8 characters">
                    @error('password') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <!-- Confirm Password -->
                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" required class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl px-6 py-4 font-bold text-slate-700 outline-none focus:border-indigo-600 focus:bg-white transition-all" placeholder="Repeat password">
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('staff.exam.teachers.index') }}" class="px-10 py-5 rounded-2xl font-black uppercase tracking-widest text-xs text-slate-400 hover:bg-slate-100 transition-all">Cancel</a>
            <button type="submit" class="bg-indigo-600 text-white px-12 py-5 rounded-2xl font-black uppercase tracking-widest text-xs hover:shadow-xl transition-all">Register Teacher Account</button>
        </div>
    </form>
</div>
@endsection
