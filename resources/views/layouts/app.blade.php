<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Monitoring Preventive Maintenance')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
</head>
<body class="min-h-screen bg-cover bg-center bg-fixed font-sans text-slate-900"
      style="background-image: url('{{ asset('images/bg-jetty.png') }}');">

    {{-- Top Navigation Header --}}
    <header class="sticky top-0 z-40 w-full bg-[#ccc4c2]/90 backdrop-blur-sm border-b-2 border-black/30 shadow-md">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 h-20 flex items-center justify-between gap-4">
            {{-- Menu Dropdown Button --}}
            <div class="relative">
                <button id="menuToggleBtn" type="button"
                    class="flex items-center gap-3 bg-white border-2 border-black rounded-xl px-4 py-2 text-lg sm:text-xl font-bold text-black hover:bg-slate-100 transition cursor-pointer shadow-sm">
                    <span>Menu</span>
                    <svg class="w-5 h-5 transition-transform" id="menuChevron" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                {{-- Dropdown Panel --}}
                <div id="menuDropdown"
                     class="hidden absolute left-0 mt-2 w-72 bg-white border-2 border-black rounded-xl shadow-2xl overflow-hidden z-50">
                    @auth
                        <div class="px-4 py-3 bg-slate-100 border-b border-slate-300">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                                {{ strtoupper(auth()->user()->role) }}
                            </p>
                            <p class="font-bold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-600">NIP: {{ auth()->user()->nip }}</p>
                        </div>
                    @endauth

                    <nav class="py-1 divide-y divide-slate-100 text-sm font-semibold">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-blue-50 {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700' : 'text-slate-800' }}">
                            <span>Dashboard</span>
                        </a>

                        @auth
                            <a href="{{ route('ews.index') }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-blue-50 {{ request()->routeIs('ews.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-800' }}">
                                <span>Early Warning System</span>
                            </a>
                            <a href="{{ route('logs.index') }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-blue-50 {{ request()->routeIs('logs.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-800' }}">
                                <span>Log Data</span>
                            </a>
                            @if(auth()->user()->isManager())
                                <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-blue-50 {{ request()->routeIs('users.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-800' }}">
                                    <span>Manage User</span>
                                </a>
                            @endif
                        @else
                            <a href="{{ route('kpi.mttr') }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-blue-50 text-slate-800">
                                <span>MTTR</span>
                            </a>
                            <a href="{{ route('kpi.mtbf') }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-blue-50 text-slate-800">
                                <span>MTBF</span>
                            </a>
                            <a href="{{ route('kpi.availability') }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-blue-50 text-slate-800">
                                <span>Availability</span>
                            </a>
                            <a href="{{ route('kpi.pm-compliance') }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-blue-50 text-slate-800">
                                <span>PM Compliance</span>
                            </a>
                            <a href="{{ route('kpi.priority') }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-blue-50 text-slate-800">
                                <span>Maintenance Priority</span>
                            </a>
                        @endauth

                        <a href="{{ route('about') }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-blue-50 {{ request()->routeIs('about') ? 'bg-blue-50 text-blue-700' : 'text-slate-800' }}">
                            <span>About</span>
                        </a>

                        @auth
                            <a href="{{ route('profile.show') }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-blue-50 {{ request()->routeIs('profile.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-800' }}">
                                <span>Profile</span>
                            </a>
                            <button type="button" onclick="openLogoutModal()"
                                class="w-full text-left flex items-center gap-3 px-4 py-2.5 text-red-600 hover:bg-red-50 cursor-pointer">
                                <span>Logout</span>
                            </button>
                        @else
                            <a href="{{ route('login') }}" class="flex items-center gap-3 px-4 py-2.5 text-blue-700 hover:bg-blue-50 font-bold">
                                <span>Login</span>
                            </a>
                            <a href="{{ route('register') }}" class="flex items-center gap-3 px-4 py-2.5 text-emerald-700 hover:bg-emerald-50 font-bold">
                                <span>Register Operator</span>
                            </a>
                        @endauth
                    </nav>
                </div>
            </div>

            {{-- Center Title --}}
            <h1 class="text-base sm:text-xl md:text-2xl font-extrabold text-black text-center truncate">
                Dashboard Monitoring Preventive Maintenance
            </h1>

            {{-- Right Logo + Quick Auth Badge --}}
            <div class="flex items-center gap-3">
                @guest
                    <a href="{{ route('login') }}"
                       class="hidden md:inline-flex items-center px-3 py-1.5 rounded-lg bg-[#383eee] text-white text-sm font-bold hover:bg-blue-700 transition">
                        Login
                    </a>
                @endguest
                <img src="{{ asset('images/logo-pertamina.png') }}" alt="Pertamina Patra Niaga" class="h-12 sm:h-14 w-auto object-contain">
            </div>
        </div>
    </header>

    {{-- Flash Messages --}}
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 pt-4">
        @if(session('success'))
            <div class="mb-3 bg-emerald-100 border-2 border-emerald-600 text-emerald-900 px-4 py-3 rounded-xl font-semibold shadow">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-3 bg-red-100 border-2 border-red-600 text-red-900 px-4 py-3 rounded-xl font-semibold shadow">
                {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="mb-3 bg-red-100 border-2 border-red-600 text-red-900 px-4 py-3 rounded-xl shadow">
                <ul class="list-disc list-inside text-sm font-semibold">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    {{-- Main Content --}}
    <main class="max-w-[1440px] mx-auto px-4 sm:px-6 py-4 pb-12">
        @yield('content')
    </main>

    {{-- Logout Confirmation Modal (Matches Figma Logout Frame) --}}
    @auth
    <div id="logoutModal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white border-2 border-black rounded-2xl max-w-md w-full p-8 text-center shadow-2xl">
            <h2 class="text-2xl font-bold text-slate-900 mb-6">Are you sure you want to logout?</h2>
            <div class="flex items-center justify-center gap-4">
                <button type="button" onclick="closeLogoutModal()"
                    class="px-6 py-2.5 rounded-lg border-2 border-slate-400 bg-slate-100 text-slate-800 font-bold hover:bg-slate-200 cursor-pointer">
                    Cancel
                </button>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="px-6 py-2.5 rounded-lg bg-[#383eee] text-white font-bold hover:bg-blue-700 cursor-pointer">
                        Yes, Close
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endauth

    <script>
        const menuBtn = document.getElementById('menuToggleBtn');
        const menuDropdown = document.getElementById('menuDropdown');
        const menuChevron = document.getElementById('menuChevron');

        if (menuBtn && menuDropdown) {
            menuBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                menuDropdown.classList.toggle('hidden');
                menuChevron?.classList.toggle('rotate-180');
            });

            document.addEventListener('click', (e) => {
                if (!menuDropdown.contains(e.target) && !menuBtn.contains(e.target)) {
                    menuDropdown.classList.add('hidden');
                    menuChevron?.classList.remove('rotate-180');
                }
            });
        }

        function openLogoutModal() {
            menuDropdown?.classList.add('hidden');
            document.getElementById('logoutModal')?.classList.remove('hidden');
        }

        function closeLogoutModal() {
            document.getElementById('logoutModal')?.classList.add('hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>
