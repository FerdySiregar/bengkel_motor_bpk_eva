@extends('layouts.app')

@section('title', 'Beranda - Toko Mitra Motor Ende')

@section('content')
<div class="space-y-6">
    <!-- Hero Section -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm text-center md:text-left flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            <span class="inline-block bg-emerald-100 text-emerald-800 text-xs font-bold px-3 py-1 rounded-full mb-2">
                ● BUKA SETIAP HARI: 08.00 – 21.00 WITA
            </span>
            <h1 class="text-2xl md:text-3xl font-bold text-slate-900">Toko Mitra Motor (Bengkel Bp. Eva)</h1>
            <p class="text-sm text-slate-600 mt-1">Pusat penjualan suku cadang (sparepart), perlengkapan motor, dan layanan servis terpercaya di Ende sejak 2011.</p>
        </div>
        <div class="shrink-0">
            <a href="{{ route('login') }}" class="inline-block bg-slate-900 hover:bg-slate-800 text-white font-semibold px-5 py-3 rounded-xl text-sm">
                Masuk Sistem Kasir / Mekanik →
            </a>
        </div>
    </div>

    <!-- Info Layanan & Lokasi -->
    <div class="grid md:grid-cols-3 gap-4 text-sm">
        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <h2 class="font-bold text-slate-900 mb-1">📍 Alamat Bengkel</h2>
            <p class="text-slate-600">Jl. Kelimutu, Kel. Kelimutu, Kec. Ende Tengah, Kabupaten Ende, Nusa Tenggara Timur.</p>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <h2 class="font-bold text-slate-900 mb-1">🔧 4 Mekanik Siaga</h2>
            <p class="text-slate-600">Dilayani langsung oleh 4 mekanik berpengalaman dengan sistem fokus 1 motor per 1 mekanik.</p>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <h2 class="font-bold text-slate-900 mb-1">📦 Suku Cadang Lengkap</h2>
            <p class="text-slate-600">Tersedia kampas rem, oli mesin, ban luar/dalam, bearing, shock, hingga velg berbagai tipe motor.</p>
        </div>
    </div>
</div>
@endsection
