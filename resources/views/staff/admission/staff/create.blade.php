@extends('staff.layouts.admission-layout')

@section('header_title', 'Register New Staff')

@section('admission_content')
<div class="animate-fade-in max-w-4xl">
    <div class="mb-10">
        <h2 class="text-3xl font-black text-slate-900 tracking-tight">Register New Staff or Teacher</h2>
        <p class="text-slate-500 font-medium mt-1">Setup authentication and profile for any staff member. Login email must belong to the domain <strong class="text-brand">@stdaniel.ac.tz</strong>.</p>
    </div>

    <form action="{{ route('staff.admission.staff.store') }}" method="POST" class="space-y-8">
        @csrf
        
        <div class="bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-8">
            <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest flex items-center gap-3">
                <i class="fas fa-id-card text-brand"></i>
                Personal &amp; Employment Details
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Employee ID -->
                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Employee ID <span class="text-rose-500">*</span></label>
                    <input type="text" name="employee_id" required value="{{ old('employee_id') }}" class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl px-6 py-4 font-bold text-slate-700 outline-none focus:border-brand focus:bg-white transition-all" placeholder="e.g. STD/S/001">
                    @error('employee_id') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <!-- Full Name -->
                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Full Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" required value="{{ old('name') }}" class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl px-6 py-4 font-bold text-slate-700 outline-none focus:border-brand focus:bg-white transition-all" placeholder="Enter full name">
                    @error('name') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <!-- College Email -->
                <div class="space-y-3 md:col-span-2">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">College Email <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <input type="email" name="email" required value="{{ old('email') }}" class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl px-6 py-4 font-bold text-slate-700 outline-none focus:border-brand focus:bg-white transition-all" placeholder="username@stdaniel.ac.tz">
                        <div class="absolute right-4 top-1/2 -translate-y-1/2">
                            <span class="px-3 py-1 rounded-lg bg-brand/10 text-brand text-[10px] font-black uppercase tracking-widest">@stdaniel.ac.tz</span>
                        </div>
                    </div>
                    @error('email') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                    <p class="text-[10px] text-slate-400 font-bold ml-1">The staff member will use this email to log in.</p>
                </div>

                <!-- Phone -->
                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Phone Number <span class="text-rose-500">*</span></label>
                    <input type="text" name="phone" required value="{{ old('phone') }}" class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl px-6 py-4 font-bold text-slate-700 outline-none focus:border-brand focus:bg-white transition-all" placeholder="+255 XXX XXX XXX">
                    @error('phone') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <!-- Role -->
                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Role <span class="text-rose-500">*</span></label>
                    <select name="role" required class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl px-6 py-4 font-bold text-slate-700 outline-none focus:border-brand focus:bg-white transition-all appearance-none cursor-pointer">
                        <option value="">Select role…</option>
                        <option value="admin" @if(old('role') == 'admin') selected @endif>Administrator</option>
                        <option value="admission" @if(old('role') == 'admission') selected @endif>Admissions Officer</option>
                        <option value="secretary" @if(old('role') == 'secretary') selected @endif>Secretary</option>
                        <option value="teacher" @if(old('role') == 'teacher') selected @endif>Teacher</option>
                        <option value="exam" @if(old('role') == 'exam') selected @endif>Examination Officer</option>
                        <option value="exam_officer" @if(old('role') == 'exam_officer') selected @endif>Exam Officer</option>
                        <option value="bursar" @if(old('role') == 'bursar') selected @endif>Bursar</option>
                        <option value="warden" @if(old('role') == 'warden') selected @endif>Warden</option>
                        <option value="library" @if(old('role') == 'library') selected @endif>Librarian</option>
                        <option value="computer_lab" @if(old('role') == 'computer_lab') selected @endif>Computer Lab</option>
                        <option value="workshop" @if(old('role') == 'workshop') selected @endif>Workshop</option>
                        <option value="chancellor" @if(old('role') == 'chancellor') selected @endif>Chancellor</option>
                        <option value="vice_chancellor" @if(old('role') == 'vice_chancellor') selected @endif>Vice Chancellor</option>
                        <option value="staff" @if(old('role') == 'staff') selected @endif>General Staff</option>
                    </select>
                    @error('role') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <!-- Specialization -->
                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Specialization / Department</label>
                    <input type="text" name="specialization" value="{{ old('specialization') }}" class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl px-6 py-4 font-bold text-slate-700 outline-none focus:border-brand focus:bg-white transition-all" placeholder="e.g. Electrical Engineering">
                    @error('specialization') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <!-- Joining Date -->
                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Joining Date</label>
                    <input type="date" name="joining_date" value="{{ old('joining_date', date('Y-m-d')) }}" class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl px-6 py-4 font-bold text-slate-700 outline-none focus:border-brand focus:bg-white transition-all">
                    @error('joining_date') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Address -->
            <div class="space-y-3">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Residential Address</label>
                <textarea name="address" rows="3" class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl px-6 py-4 font-bold text-slate-700 outline-none focus:border-brand focus:bg-white transition-all">{{ old('address') }}</textarea>
                @error('address') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-8">
            <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest flex items-center gap-3">
                <i class="fas fa-key text-brand"></i>
                Login Credentials
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Password -->
                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Initial Password <span class="text-rose-500">*</span></label>
                    <input type="password" name="password" required minlength="8" class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl px-6 py-4 font-bold text-slate-700 outline-none focus:border-brand focus:bg-white transition-all" placeholder="Min. 8 characters">
                    @error('password') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <!-- Confirm Password -->
                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Confirm Password <span class="text-rose-500">*</span></label>
                    <input type="password" name="password_confirmation" required minlength="8" class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl px-6 py-4 font-bold text-slate-700 outline-none focus:border-brand focus:bg-white transition-all" placeholder="Re-enter password">
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('staff.admission.staff.index') }}" class="px-10 py-5 rounded-2xl font-black uppercase tracking-widest text-xs text-slate-400 hover:bg-slate-100 transition-all">Back to Staff List</a>
            <button type="submit" class="bg-brand text-white px-12 py-5 rounded-2xl font-black uppercase tracking-widest text-xs hover:shadow-xl transition-all">
                <i class="fas fa-user-plus mr-2"></i> Create Account
            </button>
        </div>
    </form>
</div>
@endsection
