@extends('layouts.app')

@section('title', 'Dashboard Admin - Taman Salma Shofa')

@section('content')
<div class="flex min-h-screen bg-[#F8F9FA] font-sans">
    
    <aside class="w-[260px] bg-[#2B2B43] text-gray-400 p-6 flex flex-col shrink-0 h-screen sticky top-0">
        <div class="mb-10 px-2">
            <h2 class="text-white text-xl font-black italic tracking-tighter uppercase">
                Taman Salma <br><span class="text-[#E88D57]">Shofa</span>
            </h2>
        </div>

        <p class="text-[10px] font-bold uppercase tracking-[0.2em] mb-4 px-2 opacity-50">Menu Utama</p>
        
        <nav class="flex-grow space-y-2 overflow-y-auto custom-scrollbar">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/10 text-white font-bold transition-all border border-white/5 shadow-sm">
                <i class="fa-solid fa-table-cells-large text-[#E88D57]"></i> Dashboard
            </a>
            <a href="{{ route('admin.status_gazebo') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 transition-all">
                <i class="fa-solid fa-house-chimney"></i> Status Gazebo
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
            
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 transition-all group text-sm">
                <i class="fa-solid fa-gear group-hover:rotate-90 transition-transform"></i> Pengaturan Akun
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-400 hover:bg-red-400/10 transition-all font-bold text-sm">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Keluar System
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto">
        
        <header class="bg-white py-4 px-10 flex justify-between items-center sticky top-0 z-40 shadow-sm border-b border-gray-50">
            <div class="relative w-[350px]">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-300"></i>
                <input type="text" placeholder="Cari nama tamu..." class="w-full bg-gray-50 border-none rounded-lg py-2.5 pl-12 text-sm focus:ring-2 focus:ring-[#E88D57]/20 outline-none">
            </div>

            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="bg-gray-100 text-[#2B2B43] px-4 py-2 rounded-lg text-xs font-bold flex items-center gap-2 hover:bg-gray-200 transition-all">
                    <i class="fa-solid fa-globe"></i> Lihat Website
                </a>
                <button class="bg-[#E88D57] text-white px-4 py-2 rounded-lg text-xs font-bold flex items-center gap-2 hover:bg-[#D97C45] transition-all shadow-md shadow-[#E88D57]/20">
                    <i class="fa-solid fa-rotate"></i> Sinkronkan
                </button>
                <i class="fa-regular fa-bell text-gray-400 text-lg cursor-pointer"></i>
                <div class="flex items-center gap-3 border-l pl-6 border-gray-100">
                    <div class="text-right">
                        <p class="font-bold text-[#2B2B43] text-[13px]">Admin Salma</p>
                        <p class="text-[10px] text-gray-400 tracking-widest font-black uppercase">Super Admin</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-[#2B2B43] flex items-center justify-center text-white text-xs font-bold border-2 border-gray-100 uppercase">AS</div>
                </div>
            </div>
        </header>

        <div class="p-10 space-y-8">
            
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-black text-[#2B2B43]">Selamat Pagi, Salma!</h1>
                    <p class="text-gray-400 text-sm mt-1">Berikut ringkasan operasional Taman Salma Shofa hari ini.</p>
                </div>
                <div class="bg-white px-6 py-4 rounded-xl shadow-sm border border-gray-100 flex items-center gap-4">
                    <i class="fa-regular fa-calendar-check text-[#E88D57] text-xl"></i>
                    <div class="flex flex-col">
                        <span id="real-date" class="font-bold text-[#2B2B43] text-sm italic">Memuat tanggal...</span>
                    </div>
                    <div class="bg-orange-50 px-3 py-1 rounded-md">
                        <span id="real-time" class="font-black text-[#E88D57] text-sm tracking-widest">00:00:00</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-7 rounded-2xl shadow-sm border border-gray-100 flex justify-between items-start group">
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Total Gazebo</p>
                        <h3 class="text-5xl font-black text-[#2B2B43]">21</h3>
                        <p class="text-[10px] text-gray-400 mt-2">Kapasitas Maksimal Unit</p>
                    </div>
                    <div class="w-12 h-12 bg-gray-50 rounded-xl flex items-center justify-center text-gray-400 group-hover:text-[#E88D57] transition-all">
                        <i class="fa-solid fa-house"></i>
                    </div>
                </div>

                <div class="bg-white p-7 rounded-2xl shadow-sm border border-l-4 border-l-[#E88D57] border-gray-100 flex justify-between items-start group">
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Gazebo Terisi</p>
                        <h3 class="text-5xl font-black text-[#E88D57]">00</h3>
                        <p class="text-[10px] text-gray-400 mt-2">0% Okupansi Hari Ini</p>
                    </div>
                    <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center text-[#E88D57]">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                </div>

                <div class="bg-[#E9F4F9] p-7 rounded-2xl border border-[#D5E6EE] flex justify-between items-start group">
                    <div>
                        <p class="text-[10px] font-black text-[#3B82F6] uppercase tracking-widest mb-2">Siap Booking</p>
                        <h3 class="text-5xl font-black text-[#2B2B43]">21</h3>
                        <p class="text-[10px] text-gray-500 mt-2">Tersedia untuk walk-in</p>
                    </div>
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center text-[#3B82F6] shadow-sm">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-[1fr,350px] gap-8">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 flex flex-col min-h-[400px]">
                    <div class="p-6 border-b border-gray-50 flex justify-between items-center">
                        <h2 class="font-bold text-[#2B2B43]">Jadwal Gazebo Hari Ini</h2>
                        <a href="#" class="text-[10px] font-black text-[#E88D57] uppercase tracking-widest">Lihat Semua Jadwal</a>
                    </div>
                    <div class="flex-grow flex flex-col items-center justify-center text-center p-10 opacity-30">
                        <i class="fa-solid fa-magnifying-glass text-5xl mb-4"></i>
                        <p class="text-sm font-medium">Belum ada jadwal hari ini.</p>
                    </div>
                </div>

                <div class="space-y-6">
                    <h2 class="font-bold text-[#2B2B43]">Info Fasilitas</h2>
                    <div class="bg-[#2B2B43] rounded-3xl p-8 text-white relative overflow-hidden shadow-xl">
                        <i class="fa-solid fa-boxes-stacked absolute -right-4 -bottom-4 text-9xl text-white/5"></i>
                        
                        <div class="relative z-10">
                            <p class="text-[10px] font-black text-white/40 uppercase tracking-[0.3em] mb-4">Total Terdaftar</p>
                            <div class="flex items-baseline gap-2">
                                <h3 class="text-7xl font-black italic tracking-tighter">{{ $total_fasilitas ?? 0 }}</h3>
                                <span class="text-sm font-bold opacity-40">Item</span>
                            </div>

                            <div class="grid grid-cols-2 gap-4 mt-10">
                                <div class="bg-white/5 border border-white/5 p-4 rounded-2xl">
                                    <p class="text-[9px] font-black text-white/30 uppercase tracking-widest mb-1">Utama</p>
                                    <p class="text-xl font-bold">{{ $total_utama ?? 0 }} <span class="text-[10px] opacity-40 font-medium">Item</span></p>
                                </div>
                                <div class="bg-white/5 border border-white/5 p-4 rounded-2xl">
                                    <p class="text-[9px] font-black text-white/30 uppercase tracking-widest mb-1">Pendukung</p>
                                    <p class="text-xl font-bold">{{ $total_pendukung ?? 0 }} <span class="text-[10px] opacity-40 font-medium">Item</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    function updateDateTime() {
        const now = new Date();
        const optionsDate = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
        
        // Update Tanggal
        const dateEl = document.getElementById('real-date');
        if(dateEl) dateEl.innerText = now.toLocaleDateString('id-ID', optionsDate);
        
        // Update Waktu
        const timeEl = document.getElementById('real-time');
        if(timeEl) {
            const time = now.getHours().toString().padStart(2, '0') + ":" + 
                         now.getMinutes().toString().padStart(2, '0') + ":" + 
                         now.getSeconds().toString().padStart(2, '0');
            timeEl.innerText = time;
        }
    }

    setInterval(updateDateTime, 1000);
    updateDateTime();
</script>

<style>
    /* Hilangkan nav dan footer default dari layout lama */
    nav.bg-white, footer { display: none !important; }
    
    /* Custom scrollbar styling */
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
</style>
@endsection