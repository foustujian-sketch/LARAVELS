<aside id="sidebar" class="w-[260px] bg-[#2B2B43] h-full flex flex-col shrink-0 absolute lg:relative z-[60] shadow-2xl lg:shadow-xl transition-transform duration-300 -translate-x-full lg:translate-x-0">
    
    <div class="h-[80px] flex items-center justify-between px-8 border-b border-white/10 shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold text-white leading-tight">
            Taman Salma<br><span class="text-[#E88D57]">Shofa</span>
        </a>
        <button id="closeSidebarBtn" class="lg:hidden text-gray-400 hover:text-white transition-colors focus:outline-none">
            <i class="fa-solid fa-xmark text-2xl"></i>
        </button>
    </div>

    <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-2 no-scrollbar">
        <p class="px-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-3">Menu Utama</p>
        
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-[13.5px] transition-colors {{ request()->routeIs('admin.dashboard') ? 'text-white bg-white/10' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
            <i class="fa-solid fa-border-all w-5 text-center {{ request()->routeIs('admin.dashboard') ? 'text-[#E88D57]' : '' }}"></i> Dashboard
        </a>
        
        <a href="{{ route('admin.status_gazebo') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-[13.5px] transition-colors {{ request()->routeIs('admin.status_gazebo') ? 'text-white bg-white/10' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
            <i class="fa-solid fa-house-chimney w-5 text-center {{ request()->routeIs('admin.status_gazebo') ? 'text-[#E88D57]' : '' }}"></i> Status Gazebo
        </a>
        
        <a href="{{ route('admin.kelola_harga') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-[13.5px] transition-colors {{ request()->routeIs('admin.kelola_harga') ? 'text-white bg-white/10' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
            <i class="fa-solid fa-money-bill-wave w-5 text-center {{ request()->routeIs('admin.kelola_harga') ? 'text-[#E88D57]' : '' }}"></i> Kelola Harga
        </a>

        <a href="{{ route('admin.kelola_fasilitas') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-[13.5px] transition-colors {{ request()->routeIs('admin.kelola_fasilitas') ? 'text-white bg-white/10' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
            <i class="fa-solid fa-box-open w-5 text-center {{ request()->routeIs('admin.kelola_fasilitas') ? 'text-[#E88D57]' : '' }}"></i> Kelola Fasilitas
        </a>
    </nav>

    <div class="p-4 border-t border-white/10 space-y-1">
        
        {{-- Link ke Pengaturan Akun (Asumsi rute sudah dibuat) --}}
        <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-[13.5px] transition-colors text-gray-400 hover:text-white hover:bg-white/5">
            <i class="fa-solid fa-gear w-5 text-center"></i> Pengaturan Akun
        </a>
        
        {{-- Logout di Laravel biasanya menggunakan POST untuk keamanan, tapi ini versi sederhananya --}}
        <form action="{{ route('login') }}" method="GET">
            <button type="submit" class="w-full flex items-center gap-3 text-[#F87171] hover:text-white hover:bg-red-500/20 px-4 py-3 rounded-xl transition-colors font-bold text-[13.5px]">
                <i class="fa-solid fa-arrow-right-from-bracket w-5 text-center"></i> Keluar System
            </button>
        </form>
        
    </div>
</aside>

<div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-[50] hidden lg:hidden transition-opacity duration-300 opacity-0"></div> 