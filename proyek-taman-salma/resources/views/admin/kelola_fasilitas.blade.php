@extends('layouts.app')

@section('title', 'Kelola Fasilitas - Taman Salma Shofa')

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
            <a href="{{ route('admin.kelola_harga') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 transition-all">
                <i class="fa-solid fa-tags"></i> Kelola Harga
            </a>
            <a href="{{ route('admin.kelola_fasilitas') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/10 text-white font-bold transition-all border border-white/5 shadow-sm">
                <i class="fa-solid fa-boxes-stacked text-[#E88D57]"></i> Kelola Fasilitas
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
            <h1 class="text-xl font-bold text-[#2B2B43]">Kelola Fasilitas</h1>
            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="bg-gray-100 text-[#2B2B43] px-4 py-2 rounded-lg text-xs font-bold flex items-center gap-2 hover:bg-gray-200">
                    <i class="fa-solid fa-globe"></i> Lihat Website
                </a>
                <div class="flex items-center gap-3 border-l pl-6 border-gray-100">
                    <div class="text-right">
                        <p class="font-bold text-[#2B2B43] text-[13px]">Admin Salma</p>
                        <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest leading-none">Super Admin</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-[#2B2B43] flex items-center justify-center text-white text-xs font-bold border-2 border-gray-100">AS</div>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-10 space-y-12 custom-scrollbar pb-20">
            
            <div class="space-y-1">
                <h2 class="text-3xl font-black text-[#2B2B43]">Kelola Fasilitas</h2>
                <p class="text-gray-400 text-sm">Atur aset utama dan amenitas premium Taman Salma Shofa</p>
            </div>

            <div class="space-y-6">
                <h3 class="text-xl font-black text-[#2B2B43]">Fasilitas Utama</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                    @php
                        $utama = [
                            ['name' => 'Aula', 'img' => 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?q=80&w=500'],
                            ['name' => 'Gazebo 1-6', 'img' => 'https://images.unsplash.com/photo-1541973354946-b20558f51a4e?q=80&w=500'],
                            ['name' => 'Gazebo 21', 'img' => 'https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?q=80&w=500'],
                            ['name' => 'Gazebo 7-20', 'img' => 'https://images.unsplash.com/photo-1470770841072-f978cf4d019e?q=80&w=500'],
                            ['name' => 'K.Renang Anak', 'img' => 'https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?q=80&w=500'],
                            ['name' => 'K.Renang Remaja', 'img' => 'https://images.unsplash.com/photo-1565011523534-747a8601f10a?q=80&w=500'],
                            ['name' => 'Kolam Renang Balita', 'img' => 'https://images.unsplash.com/photo-1560090543-e18e952673d3?q=80&w=500'],
                            ['name' => 'Lapangan', 'img' => 'https://images.unsplash.com/photo-1508098682722-e99c43a406b2?q=80&w=500'],
                            ['name' => 'Museum', 'img' => 'https://images.unsplash.com/photo-1566127444979-b3d2b654e3d7?q=80&w=500'],
                            ['name' => 'Taman atas', 'img' => 'https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?q=80&w=500'],
                            ['name' => 'Taman Belakang', 'img' => 'https://images.unsplash.com/photo-1558905619-17254263bc89?q=80&w=500'],
                        ];
                    @endphp

                    @foreach($utama as $f)
                    <div class="bg-white rounded-[28px] overflow-hidden shadow-sm border border-gray-100 group">
                        <div class="relative h-48 overflow-hidden">
                            <img src="{{ $f['img'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent flex items-end p-6">
                                <h4 class="text-white font-black text-lg">{{ $f['name'] }}</h4>
                            </div>
                        </div>
                        <div class="p-4 flex gap-2">
                            <button class="flex-1 bg-gray-50 py-2.5 rounded-xl text-gray-400 hover:bg-[#E88D57]/10 hover:text-[#E88D57] transition-all"><i class="fa-solid fa-pen text-sm"></i></button>
                            <button class="flex-1 bg-gray-50 py-2.5 rounded-xl text-gray-400 hover:bg-red-50 hover:text-red-500 transition-all"><i class="fa-solid fa-trash text-sm"></i></button>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="space-y-6">
                <h3 class="text-xl font-black text-[#2B2B43]">Fasilitas Lainnya</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @php
                        $lainnya = [
                            ['name' => 'Kantin', 'desc' => 'Taman Salma Shofa...', 'img' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=300'],
                            ['name' => 'Mushola', 'desc' => 'Mushola bersih dan...', 'img' => 'https://images.unsplash.com/photo-1591522810850-58128c5fb089?q=80&w=300'],
                            ['name' => 'Toilet Pria', 'desc' => 'Toilet bersih dan cukup...', 'img' => 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?q=80&w=300'],
                            ['name' => 'Toilet Wanita', 'desc' => 'Toilet bersih dan cukup...', 'img' => 'https://images.unsplash.com/photo-1600566752355-397921139bcd?q=80&w=300'],
                        ];
                    @endphp

                    @foreach($lainnya as $l)
                    <div class="bg-white p-4 rounded-3xl shadow-sm border border-gray-100 group">
                        <img src="{{ $l['img'] }}" class="w-full h-32 object-cover rounded-2xl mb-4">
                        <h4 class="font-bold text-[#2B2B43] mb-1">{{ $l['name'] }}</h4>
                        <p class="text-[10px] text-gray-400 mb-4 line-clamp-1">{{ $l['desc'] }}</p>
                        <button class="w-10 h-10 bg-gray-50 rounded-xl text-gray-300 hover:bg-[#E88D57] hover:text-white transition-all"><i class="fa-solid fa-pen text-xs"></i></button>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-[1fr,320px] gap-8 pt-10 border-t border-gray-100">
                <div class="bg-white p-10 rounded-[40px] shadow-sm border border-gray-100 space-y-8">
                    <div>
                        <h3 class="text-xl font-black text-[#2B2B43]">Input Fasilitas Baru</h3>
                        <p class="text-gray-400 text-sm mt-1">Lengkapi data untuk publikasi di halaman pengunjung</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase tracking-widest text-[#2B2B43]">Nama Fasilitas</label>
                            <input type="text" placeholder="Contoh: Kolam Arus Anak" class="w-full bg-gray-50 border-none rounded-xl py-4 px-6 text-sm focus:ring-2 focus:ring-[#E88D57]/20 outline-none">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase tracking-widest text-[#2B2B43]">Kategori</label>
                            <select class="w-full bg-gray-50 border-none rounded-xl py-4 px-6 text-sm focus:ring-2 focus:ring-[#E88D57]/20 outline-none appearance-none">
                                <option>Utama</option>
                                <option>Lainnya</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-[#2B2B43]">Deskripsi Fasilitas</label>
                        <textarea rows="5" placeholder="Jelaskan keunggulan dan detail fasilitas ini..." class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 text-sm focus:ring-2 focus:ring-[#E88D57]/20 outline-none resize-none"></textarea>
                        <p class="text-[10px] text-right text-gray-3