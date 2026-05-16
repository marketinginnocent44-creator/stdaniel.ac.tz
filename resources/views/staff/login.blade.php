<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Staff Login - St. Daniel VTC</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] },
                    colors: { brand: '#dc2626' }
                }
            }
        }
    </script>
    <style>
        .login-card { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        .login-card:hover { transform: translateY(-8px); }
        .glass-effect { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); }
        .bg-pattern { background-image: radial-gradient(#dc262622 1px, transparent 1px); background-size: 20px 20px; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body class="bg-slate-50 font-sans min-h-screen flex items-center justify-center p-6 bg-pattern">

    <div class="max-w-6xl w-full">
        <!-- Logo and Title -->
        <div class="text-center mb-10">
            <div class="w-16 h-16 bg-brand rounded-2xl mx-auto flex items-center justify-center text-white text-2xl shadow-2xl shadow-brand/20 mb-4">
                <i class="fas fa-university"></i>
            </div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Staff Management Portal</h1>
            <p class="text-slate-500 font-medium mt-1 text-sm uppercase tracking-widest mb-6">Select your office to continue</p>
            
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-6 py-2.5 bg-slate-900 text-white rounded-full text-xs font-black uppercase tracking-widest hover:bg-brand transition-all shadow-lg hover:shadow-brand/20">
                <i class="fas fa-arrow-left"></i> Back to Homepage
            </a>
        </div>

        @if(session('error'))
        <div class="max-w-md mx-auto mb-8 p-4 bg-red-50 border border-red-100 text-red-700 rounded-2xl flex items-center gap-3 animate-bounce">
            <i class="fas fa-exclamation-circle"></i>
            <span class="text-sm font-bold">{{ session('error') }}</span>
        </div>
        @endif

        <!-- Login Form Container -->
        <div class="max-w-md mx-auto">
            <div class="glass-effect rounded-[40px] p-10 relative z-10 shadow-2xl border border-white">
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-black text-slate-900">Secure Access</h2>
                    <p class="text-slate-500 text-sm font-medium mt-2">Enter your official credentials</p>
                </div>

                <form action="{{ route('staff.login.submit') }}" method="POST">
                    @csrf
                    <div class="space-y-5">
                        <!-- Email Field -->
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest pl-2">College Email</label>
                            <div class="relative">
                                <i class="fas fa-envelope absolute left-5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                <input type="email" name="email" required autofocus value="{{ old('email') }}"
                                    class="w-full pl-14 pr-6 py-4 bg-slate-100 border-none rounded-2xl focus:ring-2 focus:ring-brand font-bold text-slate-900 placeholder:text-slate-400"
                                    placeholder="your.role@stdaniel.ac.tz">
                            </div>
                        </div>

                        <!-- Password Field -->
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest pl-2">Password</label>
                            <div class="relative">
                                <i class="fas fa-lock absolute left-5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                <input type="password" name="password" required
                                    class="w-full pl-14 pr-6 py-4 bg-slate-100 border-none rounded-2xl focus:ring-2 focus:ring-brand font-bold text-slate-900 placeholder:text-slate-400"
                                    placeholder="Enter secure password">
                            </div>
                        </div>

                        <button type="submit" class="w-full py-4 mt-4 bg-brand text-white rounded-2xl font-black shadow-lg shadow-brand/20 hover:scale-[1.02] transition-all flex items-center justify-center gap-3">
                            <i class="fas fa-sign-in-alt"></i> Access Dashboard
                        </button>
                    </div>
                </form>
                
                <div class="mt-8 pt-6 border-t border-slate-100 text-center">
                    <p class="text-xs text-slate-400 font-medium">
                        <i class="fas fa-shield-alt mr-1"></i> Authorized Personnel Only
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
