@extends('layouts.app')

@section('title', 'Manage User - Dashboard Monitoring Preventive Maintenance')

@section('content')
<div class="bg-white border-2 border-black rounded-2xl p-6 shadow-xl">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-black text-slate-900">Manage User</h2>
        </div>
        <a href="{{ route('users.create') }}"
           class="bg-[#383eee] hover:bg-blue-700 text-white font-bold px-5 py-2 rounded-lg text-sm">
            + Add User
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-black text-sm">
            <thead class="bg-slate-100">
                <tr>
                    <th class="border border-black px-3 py-2.5 text-left">Employee Name</th>
                    <th class="border border-black px-3 py-2.5 text-center">NIP</th>
                    <th class="border border-black px-3 py-2.5 text-center">Role</th>
                    <th class="border border-black px-3 py-2.5 text-center">Status</th>
                    <th class="border border-black px-3 py-2.5 text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr class="hover:bg-slate-50 {{ $user->status === 'pending' ? 'bg-amber-50/70' : '' }}">
                        <td class="border border-black px-3 py-2.5 font-semibold">
                            {{ $user->name }}
                            <span class="block text-xs text-slate-500 font-normal">{{ $user->email }}</span>
                        </td>
                        <td class="border border-black px-3 py-2.5 text-center font-mono">{{ $user->nip }}</td>
                        <td class="border border-black px-3 py-2.5 text-center uppercase font-bold">{{ $user->role }}</td>
                        <td class="border border-black px-3 py-2.5 text-center">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold
                                {{ $user->status === 'active' ? 'bg-emerald-100 text-emerald-800' : ($user->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800') }}">
                                {{ ucfirst($user->status) }}
                            </span>
                        </td>
                        <td class="border border-black px-3 py-2.5 text-center">
                            <div class="flex items-center justify-center gap-2 flex-wrap">
                                @if($user->status === 'pending')
                                    <form action="{{ route('users.approve', $user) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-3 py-1 rounded text-xs cursor-pointer">
                                            Approve
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('users.edit', $user) }}"
                                   class="bg-[#383eee] hover:bg-blue-700 text-white font-bold px-3 py-1 rounded text-xs">
                                    Edit
                                </a>
                                @if($user->id !== auth()->id())
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus akun {{ $user->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-600 hover:bg-red-700 text-white font-bold px-3 py-1 rounded text-xs cursor-pointer">
                                            Delete
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="border border-black px-3 py-4 text-center text-slate-500">Belum ada user.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
