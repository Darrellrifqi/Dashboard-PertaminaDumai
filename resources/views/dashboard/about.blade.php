@extends('layouts.app')

@section('title', 'About - Dashboard Monitoring Preventive Maintenance')

@section('content')
<div class="bg-white border-2 border-black rounded-2xl p-8 sm:p-12 shadow-xl max-w-5xl mx-auto mt-4">
    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-3">
        Dashboard Monitoring Preventive Maintenance
    </h2>
    <p class="text-lg font-semibold text-slate-600 mb-6">Versi: 1.1.0</p>
    <p class="text-lg leading-relaxed text-slate-800">
        Dashboard Monitoring Preventive Maintenance ini dirancang sebagai sistem informasi untuk memantau, mengevaluasi, dan mengelola keandalan fasilitas Jetty yang terdapat di PPN RU Dumai. Sistem ini bertujuan untuk mendukung keunggulan operasional melalui fitur Early Warning System untuk pencegahan gangguan tak terduga, manajemen prioritas pemeliharaan yang terstruktur, pemantauan metrik kinerja keandalan seperti MTBF, MTTR, Availability, dan PM Compliance, serta pencatatan riwayat kerusakan terpusat.
    </p>

    <div class="mt-8">
        <a href="{{ route('dashboard') }}" class="inline-block bg-[#383eee] text-white font-bold px-6 py-2.5 rounded-xl hover:bg-blue-700">
            Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection
