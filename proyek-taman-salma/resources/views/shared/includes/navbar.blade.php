<nav class="bg-[#2B2B43] w-full z-[100] shadow-md relative">
    <div class="w-full max-w-[1440px] h-[72px] mx-auto px-4 md:px-12 flex justify-between items-center box-border">

        <a href="{{ route('home') }}" class="flex items-center shrink-0">
            {{-- Pastikan file logo ada di public/assets/logo.png --}}
            <img src="{{ asset('assets/logo.png') }}" alt="Logo Salma Shofa" class="h-8 md:h-10 w-auto object-contain">
        </a>

        <div class="hidden lg:flex items-center gap-8">
            <a href="{{ route('home') }}" class="text-[14px] font-semibold tracking-wide {{ request()->routeIs('home') ? 'text-[#E88D57]' : 'text-white hover:text-[#E88D57]' }} transition-colors">Beranda</a>
            <a href="{{ route('informasi') }}" class="text-[14px] font-semibold tracking-wide {{ request()->routeIs('informasi') ? 'text-[#E88D57]' : 'text-white hover:text-[#E88D57]' }} transition-colors">Informasi Umum</a>
            <a href="{{ route('fasilitas') }}" class="text-[14px] font-semibold tracking-wide {{ request()->routeIs('fasilitas') ? 'text-[#E88D57]' : 'text-white hover:text-[#E88D57]' }} transition-colors">Fasilitas & Layanan</a>
            <a href="{{ route('gazebo') }}" class="text-[14px] font-semibold tracking-wide {{ request()->routeIs('gazebo') ? 'text-[#E88D57]' : 'text-white hover:text-[#E88D57]' }} transition-colors">Gazebo</a>
            <a href="{{ route('pricelist') }}" class="text-[14px] font-semibold tracking-wide {{ request()->routeIs('pricelist') ? 'text-[#E88D57]' : 'text-white hover:text-[#E88D57]' }} transition-colors">Penawaran</a>
            <a href="{{ route('faq') }}" class="text-[14px] font-semibold tracking-wide {{ request()->routeIs('faq') ? 'text-[#E88D57]' : 'text-white hover:text-[#E88D57]' }} transition-colors">FAQ</a>
        </div>

        <div class="flex items-center justify-end gap-2 md:gap-5 shrink-0">
            {{-- Icon Profile / Login --}}
            <a href="{{ route('login') }}" class="text-white hover:text-[#E88D57] transition-colors p-2">
                <i class="fa-regular fa-circle-user text-[24px] md:text-[32px]"></i>
            </a>

            <button id="menu-toggle-btn" class="lg:hidden text-white hover:text-[#E88D57] focus:outline-none transition-colors p-2 flex items-center justify-center">
                <i id="menu-icon" class="fa-solid fa-bars text-[24px]"></i>
            </button>
        </div>
    </div>

    <div id="mobile-nav-content" class="hidden lg:hidden absolute top-[72px] left-0 w-full bg-[#2B2B43] border-t border-white/10 shadow-2xl flex flex-col py-6 px-6 gap-6 z-[110]">
        <a href="{{ route('home') }}" class="text-[14px] font-semibold tracking-wide {{ request()->routeIs('home') ? 'text-[#E88D57]' : 'text-white' }}">Beranda</a>
        <a href="{{ route('informasi') }}" class="text-[14px] font-semibold tracking-wide {{ request()->routeIs('informasi') ? 'text-[#E88D57]' : 'text-white' }}">Informasi Umum</a>
        <a href="{{ route('fasilitas') }}" class="text-[14px] font-semibold tracking-wide {{ request()->routeIs('fasilitas') ? 'text-[#E88D57]' : 'text-white' }}">Fasilitas & Layanan</a>
        <a href="{{ route('gazebo') }}" class="text-[14px] font-semibold tracking-wide {{ request()->routeIs('gazebo') ? 'text-[#E88D57]' : 'text-white' }}">Gazebo</a>
        <a href="{{ route('pricelist') }}" class="text-[14px] font-semibold tracking-wide {{ request()->routeIs('pricelist') ? 'text-[#E88D57]' : 'text-white' }}">Penawaran</a>
        <a href="{{ route('faq') }}" class="text-[14px] font-semibold tracking-wide {{ request()->routeIs('faq') ? 'text-[#E88D57]' : 'text-white' }}">FAQ</a>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('menu-toggle-btn');
        const mobileMenu = document.getElementById('mobile-nav-content');
        const menuIcon = document.getElementById('menu-icon');

        toggleBtn.addEventListener('click', function() {
            // Toggle menu muncul/sembunyi
            const isHidden = mobileMenu.classList.contains('hidden');
            
            if (isHidden) {
                mobileMenu.classList.remove('hidden');
                menuIcon.classList.replace('fa-bars', 'fa-xmark');
            } else {
                mobileMenu.classList.add('hidden');
                menuIcon.classList.replace('fa-xmark', 'fa-bars');
            }
        });
    });
</script>