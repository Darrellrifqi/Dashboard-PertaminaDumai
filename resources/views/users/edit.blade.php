@extends('layouts.app')

@section('title', 'Edit User - Dashboard Monitoring Preventive Maintenance')

@section('content')
<div class="bg-white border-2 border-black rounded-2xl p-6 sm:p-8 shadow-xl max-w-2xl mx-auto">
    <h2 class="text-2xl font-black text-slate-900 mb-6">User - Edit</h2>

    <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Employee Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full border-2 border-black rounded-lg px-3 py-2">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">NIP</label>
                <input type="text" name="nip" value="{{ old('nip', $user->nip) }}" required class="w-full border-2 border-black rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full border-2 border-black rounded-lg px-3 py-2">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Nomor Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full border-2 border-black rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Reset Password (Opsional)</label>
                <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full border-2 border-black rounded-lg px-3 py-2">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Role</label>
                <select name="role" class="w-full border-2 border-black rounded-lg px-3 py-2 bg-white">
                    <option value="operator" {{ old('role', $user->role) === 'operator' ? 'selected' : '' }}>Operator</option>
                    <option value="manager" {{ old('role', $user->role) === 'manager' ? 'selected' : '' }}>Manager</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Status</label>
                <select name="status" class="w-full border-2 border-black rounded-lg px-3 py-2 bg-white">
                    <option value="active" {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $user->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="pending" {{ old('status', $user->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                </select>
            </div>
        </div>
        <div class="flex items-center justify-between pt-4">
            <a href="{{ route('users.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-900 font-bold px-6 py-2 rounded-lg">Back</a>
            <button type="submit" class="bg-[#383eee] hover:bg-blue-700 text-white font-bold px-6 py-2 rounded-lg cursor-pointer">Submit</button>
        </div>
    </form>
</div>
@endsection
