<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Dashboard Monitoring Preventive Maintenance</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cover bg-center bg-fixed flex flex-col justify-between p-6"
      style="background-image: url('{{ asset('images/bg-jetty.png') }}');">

    {{-- Top Bar --}}
    <div class="flex items-center justify-end max-w-6xl w-full mx-auto">
        <img src="{{ asset('images/logo-pertamina.png') }}" alt="Pertamina" class="h-16 w-auto object-contain">
    </div>

    {{-- Login Card (Matches Figma Login Frame) --}}
    <div class="max-w-2xl w-full mx-auto my-auto bg-[#3d3737]/85 backdrop-blur-sm rounded-2xl p-8 sm:p-12 shadow-2xl border border-white/10 text-center">
        <h1 class="text-4xl sm:text-5xl font-black tracking-wide text-[#e0ddca]">DASHBOARD</h1>
        <p class="text-2xl text-[#e0ddca] mt-1">Monitoring</p>
        <p class="text-lg font-semibold text-[#e0ddca] mb-8">Preventive Maintenance</p>

        @if(session('success'))
            <div class="mb-4 bg-emerald-100 border-2 border-emerald-600 text-emerald-900 px-4 py-3 rounded-xl text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 bg-red-100 border-2 border-red-600 text-red-900 px-4 py-3 rounded-xl text-sm font-semibold">
                {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="mb-4 bg-red-100 border-2 border-red-600 text-red-900 px-4 py-3 rounded-xl text-sm font-semibold">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST" class="space-y-4 max-w-md mx-auto">
            @csrf
            <input type="text" name="nip" value="{{ old('nip') }}" required placeholder="Enter NIP"
                   class="w-full bg-white border-2 border-black rounded-xl px-4 py-3 text-lg text-black placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500">

            <div class="relative">
                <input id="loginPassword" type="password" name="password" required placeholder="Password"
                       class="w-full bg-white border-2 border-black rounded-xl pl-4 pr-12 py-3 text-lg text-black placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="button" onclick="togglePassword('loginPassword', this)" aria-label="Lihat Password"
                        class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-600 hover:text-black cursor-pointer">
                    <svg class="w-6 h-6 eye-open" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                    <svg class="w-6 h-6 eye-closed hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                </button>
            </div>

            <button type="submit"
                    class="w-full bg-[#383eee] hover:bg-blue-700 text-[#e0ddca] font-bold text-xl py-3 rounded-xl transition cursor-pointer shadow-lg">
                Login
            </button>
        </form>

        <div class="mt-5 flex flex-col items-center gap-2 text-[#e0ddca]">
            <button type="button" onclick="document.getElementById('forgetModal').classList.remove('hidden')"
                    class="text-base hover:underline cursor-pointer">
                Forget Password?
            </button>
            <p class="text-sm text-slate-200">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-bold text-amber-300 hover:underline">Register di sini</a>
            </p>
        </div>
    </div>

    <div class="text-center text-xs text-white/80">
        PPN RU Dumai — Preventive Maintenance System
    </div>

    {{-- Forget Password Info Modal --}}
    <div id="forgetModal" class="hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
        <div class="bg-white border-2 border-black rounded-2xl max-w-md w-full p-6 text-center shadow-2xl">
            <h2 class="text-xl font-bold text-slate-900 mb-2">Lupa Password?</h2>
            <p class="text-slate-700 text-sm mb-6">
                Silakan hubungi <strong>Manager</strong> melalui menu Manage User untuk melakukan reset password akun NIP Anda.
            </p>
            <button type="button" onclick="document.getElementById('forgetModal').classList.add('hidden')"
                    class="px-6 py-2 bg-[#383eee] text-white font-bold rounded-lg hover:bg-blue-700 cursor-pointer">
                Mengerti
            </button>
        </div>
    </div>

    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.querySelector('.eye-open').classList.toggle('hidden', show);
            btn.querySelector('.eye-closed').classList.toggle('hidden', !show);
        }
    </script>
</body>
</html>
