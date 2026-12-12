<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Dashboard Monitoring Preventive Maintenance</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cover bg-center bg-fixed flex flex-col justify-between p-6"
      style="background-image: url('{{ asset('images/bg-jetty.png') }}');">

    <div class="flex items-center justify-between max-w-6xl w-full mx-auto">
        <a href="{{ route('login') }}"
           class="bg-white/95 border-2 border-black rounded-xl px-4 py-2 font-bold text-black hover:bg-slate-100 shadow">
            &larr; Kembali ke Login
        </a>
        <img src="{{ asset('images/logo-pertamina.png') }}" alt="Pertamina" class="h-16 w-auto object-contain">
    </div>

    <div class="max-w-xl w-full mx-auto my-6 bg-[#3d3737]/90 backdrop-blur-sm rounded-2xl p-8 shadow-2xl border border-white/10">
        <h1 class="text-3xl font-black text-[#e0ddca] text-center">REGISTER AKUN</h1>
        <p class="text-sm text-[#e0ddca]/90 text-center mb-6">Dashboard Monitoring Preventive Maintenance</p>

        @if($errors->any())
            <div class="mb-4 bg-red-100 border-2 border-red-600 text-red-900 px-4 py-3 rounded-xl text-sm font-semibold">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="registerForm" action="{{ route('register.submit') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-bold text-[#e0ddca] mb-1">NIP (Nomor Induk Pegawai)</label>
                <input type="text" name="nip" value="{{ old('nip') }}" required placeholder="Contoh: 19950101"
                       class="w-full bg-white border-2 border-black rounded-xl px-4 py-2.5 text-black">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-[#e0ddca] mb-1">Nama Depan</label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}" required placeholder="Nama Depan"
                           class="w-full bg-white border-2 border-black rounded-xl px-4 py-2.5 text-black">
                </div>
                <div>
                    <label class="block text-sm font-bold text-[#e0ddca] mb-1">Nama Belakang</label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}" required placeholder="Nama Belakang"
                           class="w-full bg-white border-2 border-black rounded-xl px-4 py-2.5 text-black">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-[#e0ddca] mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="email@pertamina.test"
                           class="w-full bg-white border-2 border-black rounded-xl px-4 py-2.5 text-black">
                </div>
                <div>
                    <label class="block text-sm font-bold text-[#e0ddca] mb-1">Nomor Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="0812xxxx"
                           class="w-full bg-white border-2 border-black rounded-xl px-4 py-2.5 text-black">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-[#e0ddca] mb-1">Password</label>
                    <div class="relative">
                        <input id="regPassword" type="password" name="password" required placeholder="Minimal 6 karakter"
                               class="w-full bg-white border-2 border-black rounded-xl pl-4 pr-11 py-2.5 text-black">
                        <button type="button" onclick="togglePassword('regPassword', this)" aria-label="Lihat Password"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-600 hover:text-black cursor-pointer">
                            <svg class="w-5 h-5 eye-open" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg class="w-5 h-5 eye-closed hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-[#e0ddca] mb-1">Konfirmasi Password</label>
                    <div class="relative">
                        <input id="regPasswordConfirm" type="password" name="password_confirmation" required placeholder="Ulangi Password"
                               class="w-full bg-white border-2 border-black rounded-xl pl-4 pr-11 py-2.5 text-black">
                        <button type="button" onclick="togglePassword('regPasswordConfirm', this)" aria-label="Lihat Konfirmasi Password"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-600 hover:text-black cursor-pointer">
                            <svg class="w-5 h-5 eye-open" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg class="w-5 h-5 eye-closed hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Kotak kecil pertanyaan: Apakah kamu operator? --}}
            <div class="bg-white/95 border-2 border-black rounded-xl p-3.5 flex items-center gap-3">
                <input type="checkbox" id="isOperatorCheckbox" name="is_operator" value="1"
                       {{ old('is_operator') ? 'checked' : '' }}
                       class="w-5 h-5 accent-[#383eee] cursor-pointer rounded">
                <label for="isOperatorCheckbox" class="text-sm font-bold text-slate-900 cursor-pointer select-none">
                    Apakah kamu operator?
                    <span class="block text-xs font-normal text-slate-600">
                        Centang jika Anda mendaftar sebagai Operator (akun aktif setelah disetujui Manager).
                    </span>
                </label>
            </div>

            <button type="submit"
                    class="w-full bg-[#383eee] hover:bg-blue-700 text-[#e0ddca] font-bold text-lg py-3 rounded-xl transition cursor-pointer shadow-lg">
                Daftar Akun
            </button>
        </form>

        <p class="mt-4 text-center text-sm text-slate-200">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-amber-300 hover:underline">Login di sini</a>
        </p>
    </div>

    <div></div>

    {{-- Pop-up "akun gagal dibuat" jika bukan operator --}}
    <div id="registerFailedModal"
         class="{{ session('register_failed_popup') ? '' : 'hidden' }} fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
        <div class="bg-white border-2 border-black rounded-2xl max-w-sm w-full p-6 text-center shadow-2xl">
            <div class="w-12 h-12 rounded-full bg-red-100 text-red-600 flex items-center justify-center mx-auto mb-3 text-2xl font-black">!</div>
            <h2 class="text-xl font-extrabold text-red-600 mb-2">akun gagal dibuat</h2>
            <p class="text-sm text-slate-600 mb-5">
                Pendaftaran hanya diperuntukkan bagi Operator yang disetujui oleh Manager.
            </p>
            <button type="button" onclick="document.getElementById('registerFailedModal').classList.add('hidden')"
                    class="px-6 py-2 bg-red-600 text-white font-bold rounded-lg hover:bg-red-700 cursor-pointer">
                Tutup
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

        document.getElementById('registerForm').addEventListener('submit', function (e) {
            const isOperator = document.getElementById('isOperatorCheckbox').checked;
            if (!isOperator) {
                e.preventDefault();
                document.getElementById('registerFailedModal').classList.remove('hidden');
            }
        });
    </script>
</body>
</html>
