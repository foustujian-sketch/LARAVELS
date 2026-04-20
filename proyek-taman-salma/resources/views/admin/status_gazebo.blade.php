@extends('layouts.app')

@section('title', 'Manajemen Status Gazebo - Taman Salma Shofa')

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
            <a href="{{ route('admin.status_gazebo') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/10 text-white font-bold transition-all border border-white/5 shadow-sm">
                <i class="fa-solid fa-house-chimney text-[#E88D57]"></i> Status Gazebo
            </a>
            <a href="{{ route('admin.kelola_harga') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 transition-all">
                <i class="fa-solid fa-tags"></i> Kelola Harga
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
            <div class="flex items-center gap-4">
                <h1 class="text-xl font-bold text-[#2B2B43]">Manajemen Status Gazebo</h1>
            </div>

            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="bg-gray-100 text-[#2B2B43] px-4 py-2 rounded-lg text-xs font-bold flex items-center gap-2 hover:bg-gray-200">
                    <i class="fa-solid fa-globe"></i> Lihat Website
                </a>
                <div class="flex items-center gap-3 border-l pl-6 border-gray-100">
                    <div class="text-right">
                        <p class="font-bold text-[#2B2B43] text-[13px]">Admin Salma</p>
                        <p class="text-[10px] text-gray-400 uppercase font-black">Super Admin</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-[#2B2B43] flex items-center justify-center text-white text-xs font-bold border-2 border-gray-100">AS</div>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-10 space-y-8 custom-scrollbar">
            
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="space-y-1">
                    <h2 class="text-2xl font-black text-[#2B2B43]">Manajemen Status Gazebo</h2>
                    <p class="text-gray-400 text-sm">Pantau dan kelola ketersediaan 21 gazebo secara real-time.</p>
                </div>
                
                <div class="flex flex-wrap items-center gap-6 text-[10px] font-bold uppercase tracking-widest">
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-[#10B981]"></span> Tersedia</div>
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-[#3B82F6]"></span> Sewa di Tempat</div>
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-[#E88D57]"></span> Booking</div>
                </div>
            </div>

            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="bg-gray-100/50 p-1 rounded-xl flex items-center gap-1 border border-gray-100">
                    <button class="px-6 py-2.5 rounded-lg bg-[#2B2B43] text-white text-xs font-bold shadow-sm">Semua</button>
                    <button class="px-6 py-2.5 rounded-lg text-gray-500 text-xs font-bold hover:bg-white transition-all">Tersedia</button>
                    <button class="px-6 py-2.5 rounded-lg text-gray-500 text-xs font-bold hover:bg-white transition-all">Sewa < 4 Jam</button>
                    <button class="px-6 py-2.5 rounded-lg text-gray-500 text-xs font-bold hover:bg-white transition-all">Booking Seharian</button>
                </div>

                <div class="bg-white px-5 py-3 rounded-xl border border-gray-100 shadow-sm flex items-center gap-4 min-w-[240px]">
                    <i class="fa-regular fa-calendar text-[#E88D57]"></i>
                    <div class="flex-grow">
                        <p class="text-[9px] text-gray-400 font-bold uppercase leading-none mb-1">Pilih Tanggal</p>
                        <p class="text-xs font-black text-[#2B2B43]">Jumat, 17 April 2026</p>
                    </div>
                    <i class="fa-solid fa-chevron-down text-gray-300 text-xs"></i>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6 pb-10">
                
                @php
                    $gazebos = [
                        ['id' => 'G21', 'cap' => '20 ORANG'], ['id' => '01', 'cap' => '10 ORANG'],
                        ['id' => '02', 'cap' => '10 ORANG'], ['id' => '03', 'cap' => '10 ORANG'],
                        ['id' => '04', 'cap' => '12 ORANG'], ['id' => '05', 'cap' => '12 ORANG'],
                        ['id' => '06', 'cap' => '8 ORANG'], ['id' => '07', 'cap' => '8 ORANG'],
                        ['id' => '08', 'cap' => '6 ORANG'], ['id' => '09', 'cap' => '6 ORANG'],
                        ['id' => '10', 'cap' => '6 ORANG'], ['id' => '11', 'cap' => '6 ORANG'],
                        ['id' => '12', 'cap' => '4 ORANG'], ['id' => '13', 'cap' => '4 ORANG'],
                        ['id' => '14', 'cap' => '4 ORANG'], ['id' => '15', 'cap' => '4 ORANG'],
                        ['id' => '16', 'cap' => '4 ORANG'], ['id' => '17', 'cap' => '4 ORANG'],
                        ['id' => '18', 'cap' => '4 ORANG'], ['id' => '19', 'cap' => '4 ORANG'],
                        ['id' => '20', 'cap' => '4 ORANG'],
                    ];
                @endphp

                @foreach($gazebos as $g)
                <div class="bg-white rounded-[24px] p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all group">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg font-black text-[#2B2B43]">Gazebo - {{ $g['id'] }}</h3>
                    </div>
                    
                    <div class="bg-gray-50 text-[9px] font-black text-gray-400 px-3 py-1.5 rounded-md inline-block mb-6 uppercase tracking-widest">
                        {{ $g['cap'] }}
                    </div>

                    <div class="space-y-1 mb-8">
                        <p class="text-sm font-black text-[#10B981]">Tersedia</p>
                        <p class="text-[11px] text-gray-400 font-medium">Siap digunakan</p>
                    </div>

                    <button class="w-full py-3 bg-gray-50 text-gray-400 rounded-xl text-xs font-bold border border-gray-100 group-hover:bg-[#2B2B43] group-hover:text-white group-hover:border-[#2B2B43] transition-all">
                        Atur Status
                    </button>
                </div>
                @endforeach
            </div>

        </div>
    </main>
</div>

<style>
    /* Styling Scrollbar biar estetik */
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #e5e7eb;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #d1d5db;
    }
    
    /* Hilangkan scroll default body agar h-screen berfungsi */
    body { overflow: hidden; }
</style>
@endsection