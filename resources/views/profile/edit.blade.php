@extends('layouts.app')

@section('title', 'Edit Profile - Dashboard Monitoring Preventive Maintenance')

@section('content')
<div class="bg-white border-2 border-black rounded-2xl p-6 sm:p-10 shadow-xl max-w-5xl mx-auto">
    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="flex flex-col md:flex-row gap-8 items-start">
            <div class="w-full md:w-1/3 flex flex-col items-center text-center">
                <h2 class="text-2xl font-black text-slate-900 mb-6">My Profile</h2>
                @if($user->avatar_path)
                    <img src="{{ asset('storage/' . $user->avatar_path) }}" alt="{{ $user->name }}"
                         class="w-40 h-40 rounded-full object-cover border-4 border-slate-300 shadow mb-4">
                @else
                    <div class="w-40 h-40 rounded-full bg-slate-200 border-4 border-slate-300 flex items-center justify-center text-5xl font-black text-slate-700 shadow mb-4">
                        {{ $user->initials }}
                    </div>
                @endif
                <label class="cursor-pointer bg-slate-100 hover:bg-slate-200 border border-black rounded-lg px-4 py-2 text-xs font-bold">
                    Upload New Picture
                    <input type="file" name="avatar" accept="image/*" class="hidden">
                </label>
            </div>

            <div class="w-full md:w-2/3 border-2 border-black rounded-2xl p-6 space-y-4">
                <h3 class="text-xl font-extrabold text-slate-900 mb-2">Account Detail</h3>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">NIP</label>
                    <input type="text" value="{{ $user->nip }}" disabled
                           class="w-full bg-slate-100 border border-slate-400 rounded-lg px-3 py-2 text-slate-600">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Nama Depan</label>
                        <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" required
                               class="w-full border border-black rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Nama Belakang</label>
                        <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}" required
                               class="w-full border border-black rounded-lg px-3 py-2">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Email Address</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="w-full border border-black rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Nomor Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                               class="w-full border border-black rounded-lg px-3 py-2">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-200">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Password Baru (Opsional)</label>
                        <input type="password" name="password" placeholder="Kosongkan jika tidak diubah"
                               class="w-full border border-black rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" placeholder="Ulangi password baru"
                               class="w-full border border-black rounded-lg px-3 py-2">
                    </div>
                </div>

                <div class="flex items-center justify-between pt-4">
                    <a href="{{ route('profile.show') }}"
                       class="bg-slate-200 hover:bg-slate-300 text-slate-900 font-bold px-6 py-2 rounded-lg">
                        Back
                    </a>
                    <button type="submit"
                            class="bg-[#383eee] hover:bg-blue-700 text-white font-bold px-6 py-2 rounded-lg cursor-pointer">
                        Save Changes
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
