@extends('layouts.app')

@section('title', 'My Profile - Dashboard Monitoring Preventive Maintenance')

@section('content')
<div class="bg-white border-2 border-black rounded-2xl p-6 sm:p-10 shadow-xl max-w-5xl mx-auto">
    <div class="flex flex-col md:flex-row gap-8 items-start">
        {{-- Left Avatar Card --}}
        <div class="w-full md:w-1/3 flex flex-col items-center text-center">
            <h2 class="text-2xl font-black text-slate-900 mb-6">My Profile</h2>
            @if($user->avatar_path)
                <img src="{{ asset('storage/' . $user->avatar_path) }}" alt="{{ $user->name }}"
                     class="w-40 h-40 rounded-full object-cover border-4 border-slate-300 shadow">
            @else
                <div class="w-40 h-40 rounded-full bg-slate-200 border-4 border-slate-300 flex items-center justify-center text-5xl font-black text-slate-700 shadow">
                    {{ $user->initials }}
                </div>
            @endif
        </div>

        {{-- Right Account Detail --}}
        <div class="w-full md:w-2/3 border-2 border-black rounded-2xl p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-extrabold text-slate-900">Account Detail</h3>
                <a href="{{ route('profile.edit') }}"
                   class="bg-[#383eee] hover:bg-blue-700 text-white font-bold px-5 py-1.5 rounded-lg text-sm">
                    Edit
                </a>
            </div>

            <div class="space-y-4 text-sm">
                <div>
                    <p class="font-bold text-slate-600">NIP (Nomor Induk Pegawai)</p>
                    <p class="text-base font-semibold text-slate-900 border-b border-slate-300 pb-1">{{ $user->nip }}</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="font-bold text-slate-600">Nama Depan</p>
                        <p class="text-base font-semibold text-slate-900 border-b border-slate-300 pb-1">{{ $user->first_name ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="font-bold text-slate-600">Nama Belakang</p>
                        <p class="text-base font-semibold text-slate-900 border-b border-slate-300 pb-1">{{ $user->last_name ?: '-' }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="font-bold text-slate-600">Email Address</p>
                        <p class="text-base font-semibold text-slate-900 border-b border-slate-300 pb-1">{{ $user->email }}</p>
                    </div>
                    <div>
                        <p class="font-bold text-slate-600">Nomor Telepon</p>
                        <p class="text-base font-semibold text-slate-900 border-b border-slate-300 pb-1">{{ $user->phone ?: '-' }}</p>
                    </div>
                </div>

                <div>
                    <p class="font-bold text-slate-600">Role / Jabatan</p>
                    <p class="text-base font-semibold text-slate-900 uppercase border-b border-slate-300 pb-1">{{ $user->role }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
