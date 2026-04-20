@extends('layouts.app')

@section('title', 'Kelola Harga Fasilitas - Taman Salma Shofa')

@section('content')
<div class="flex h-screen bg-[#F8F9FA] font-sans overflow-hidden">
    
    <aside class="w-[260px] bg-[#2B2B43] text-gray-400 p-6 flex flex-col shrink-0 h-full sticky top-0">
        <div class="mb-10 px-2">
            <h2 class="text-white text-xl font-black italic tracking-tighter uppercase">
                Taman Salma <br><span class="text-[#E88D57]">Shofa</span>
            </h2>
        </div>

        <p class="text-[10px] font-bold uppercase tracking-[0.2em] mb-4 px-2 opacity-50">Menu Utama</p>
        <nav class="flex-grow space-y-2 overflow-y-auto custom-scrollbar">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 transition-all">
                <i class="fa-solid fa-table-cells-large"></i> Dashboard
            </a>
            <a href="{{ route('admin.status_gazebo') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 transition-all">
                <i class="fa-solid fa-house-chimney"></i> Status Gazebo
            </a>
            <a href="{{ route('admin.kelola_harga') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/10 text-white font-bold transition-all border border-white/5 shadow-sm">
                <i class="fa-solid fa-tags text-[#E88D57]"></i> Kelola Harga
            </a>
            <a href="{{ route('admin.kelola_fasilitas') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 transition-all">
                <i class="fa-solid fa-boxes-stacked"></i> Kelola Fasilitas
            </a>
        </nav>

        <div class="mt-auto pt-6 border-t border-white/5 space-y-2">
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] mb-2 px-2 opacity-50">Sistem</p>
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 transition-all text-sm">
                <i class="fa-solid fa-gear"></i> Pengaturan Akun
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-400 hover:bg-red-400/10 transition-all font-bold text-sm">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Keluar System
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-full overflow-hidden">
        
        <header class="bg-white py-4 px-10 flex justify-between items-center z-40 border-b border-gray-100 shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 text-xs font-bold text-gray-400 hover:text-[#2B2B43] transition-all">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard Utama
            </a>

            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="bg-gray-100 text-[#2B2B43] px-4 py-2 rounded-lg text-xs font-bold flex items-center gap-2 hover:bg-gray-200">
                    <i class="fa-solid fa-globe"></i> Lihat Website
                </a>
                <div class="flex items-center gap-3 border-l pl-6 border-gray-100">
                    <div class="text-right">
                        <p class="font-bold text-[#2B2B43] text-[13px]">Admin Salma</p>
                        <p class="text-[10px] text-gray-400 uppercase font-black">Super Admin</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-[#2B2B43] flex items-center justify-center text-white text-xs font-bold border-2 border-gray-100 uppercase">AS</div>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-10 space-y-8 custom-scrollbar">
            
            <div class="space-y-1">
                <h1 class="text-3xl font-black text-[#2B2B43]">Kelola Harga</h1>
                <p class="text-gray-400 text-sm">Atur dan perbarui daftar harga fasilitas.</p>
            </div>

            <div class="bg-white rounded-[30px] shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 border-b border-gray-100 text-[10px] font-black uppercase text-gray-400 tracking-[0.2em]">
                            <th class="px-10 py-6">Nama Layanan</th>
                            <th class="px-6 py-6 text-center">Kategori</th>
                            <th class="px-6 py-6">Detail Harga</th>
                            <th class="px-10 py-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
    @php
        $prices = [
            ['icon' => 'fa-door-open', 'name' => 'Aula', 'cat' => 'UMUM', 'cat_color' => 'bg-gray-100 text-gray-500', 'price' => 'Rp 0'],
            ['icon' => 'fa-house-chimney', 'name' => 'Gazebo 1-6', 'cat' => 'GAZEBO', 'cat_color' => 'bg-orange-50 text-[#E88D57]', 'price' => '<span class="text-gray-400 text-[10px]"> < 4 Jam:</span> Rp 100.000<br><span class="text-gray-400 text-[10px]"> Seharian:</span> Rp 200.000'],
            ['icon' => 'fa-house-chimney', 'name' => 'Gazebo 21', 'cat' => 'GAZEBO', 'cat_color' => 'bg-orange-50 text-[#E88D57]', 'price' => '<span class="text-gray-400 text-[10px]"> < 4 Jam:</span> Rp 300.000<br><span class="text-gray-400 text-[10px]"> Seharian:</span> Rp 400.000'],
            ['icon' => 'fa-house-chimney', 'name' => 'Gazebo 7-20', 'cat' => 'GAZEBO', 'cat_color' => 'bg-orange-50 text-[#E88D57]', 'price' => '<span class="text-gray-400 text-[10px]"> < 4 Jam:</span> Rp 75.000<br><span class="text-gray-400 text-[10px]"> Seharian:</span> Rp 150.000'],
            ['icon' => 'fa-water-ladder', 'name' => 'K.Renang Anak', 'cat' => 'AREA/TIKET', 'cat_color' => 'bg-blue-50 text-blue-500', 'price' => 'Gratis / Belum Diatur'],
            ['icon' => 'fa-water-ladder', 'name' => 'K.Renang Remaja', 'cat' => 'AREA/TIKET', 'cat_color' => 'bg-blue-50 text-blue-500', 'price' => 'Gratis / Belum Diatur'],
            ['icon' => 'fa-utensils', 'name' => 'Kantin', 'cat' => 'FASILITAS', 'cat_color' => 'bg-purple-50 text-purple-500', 'price' => 'Gratis / Belum Diatur'],
            ['icon' => 'fa-water-ladder', 'name' => 'Kolam Renang Balita', 'cat' => 'AREA/TIKET', 'cat_color' => 'bg-blue-50 text-blue-500', 'price' => 'Gratis / Belum Diatur'],
            ['icon' => 'fa-futbol', 'name' => 'Lapangan', 'cat' => 'FASILITAS', 'cat_color' => 'bg-purple-50 text-purple-500', 'price' => 'Gratis / Belum Diatur']
        ];
    @endphp

    @foreach($prices as $p)
    <tr class="hover:bg-gray-50/30 transition-all group">
        <td class="px-10 py-6">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-gray-50 rounded-xl flex items-center justify-center text-gray-400 group-hover:bg-[#E88D57]/10 group-hover:text-[#E88D57] transition-all">
                    <i class="fa-solid {{ $p['icon'] }}"></i>
                </div>
                <span class="font-bold text-[#2B2B43]">{{ $p['name'] }}</span>
            </div>
        </td>
        <td class="px-6 py-6 text-center">
            <span class="{{ $p['cat_color'] }} text-[9px] font-black px-3 py-1.5 rounded-full tracking-widest inline-block">{{ $p['cat'] }}</span>
        </td>
        <td class="px-6 py-6">
            <p class="text-sm font-bold text-[#2B2B43] leading-relaxed">
                {!! $p['price'] !!}
            </p>
        </td>
        <td class="px-10 py-6 text-right">
            <button class="px-6 py-2.5 rounded-xl border border-gray-100 text-xs font-bold text-gray-500 hover:bg-[#2B2B43] hover:text-white hover:border-[#2B2B43] transition-all shadow-sm">
                Ubah Harga
            </button>
        </td>
    </tr>
    @endforeach
</tbody>