<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Taman Salma Shofa</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;900&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; }
        /* Memastikan konten utama punya tinggi minimal agar footer tidak melayang */
        main { min-height: 60vh; }
    </style>
</head>
<body class="bg-white text-slate-900">

    <nav class="bg-[#2B2B43] w-full z-[100] shadow-md relative">
        <div class="w-full max-w-[1440px] h-[72px] mx-auto px-4 md:px-12 flex justify-between items-center box-border">
            <a href="{{ route('home') }}" class="flex items-center shrink-0">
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
                <a href="{{ route('login') }}" class="text-white hover:text-[#E88D57] transition-colors p-2">
                    <i class="fa-regular fa-circle-user text-[24px] md:text-[32px]"></i>
                </a>
                <button id="menu-toggle-btn" class="lg:hidden text-white hover:text-[#E88D57] focus:outline-none transition-colors p-2">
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

    <main>
        @yield('content')
    </main>

    <footer class="bg-[#2B2B43] pt-20 pb-10 px-6 md:px-24 w-full">
        <div class="max-w-[1400px] mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-16 mb-20">
                <div class="space-y-4">
                    <h4 class="font-bold text-sm uppercase tracking-widest border-b border-[#E88D57]/20 pb-2 w-max text-[#E88D57]">Alamat:</h4>
                    <p class="text-sm leading-relaxed text-white/80">
                        Jl. Mugirejo RT 17 Km 4,5 Desa Lubuk Sawa,<br>
                        Sungai Pinang, Samarinda Utara, Samarinda
                    </p>
                </div>

                <div class="space-y-4">
                    <h4 class="font-bold text-sm uppercase tracking-widest border-b border-[#E88D57]/20 pb-2 w-max text-[#E88D57]">Ikuti Kami di</h4>
                    <div class="flex flex-col gap-3">
                        <a href="#" class="flex items-center gap-3 text-sm text-white/80 hover:text-[#E88D57] transition-all">
                            <i class="fa-brands fa-facebook text-[#E88D57]"></i> Taman Salma Shofa
                        </a>
                        <a href="#" class="flex items-center gap-3 text-sm text-white/80 hover:text-[#E88D57] transition-all">
                            <i class="fa-brands fa-instagram text-[#E88D57]"></i> @salmashofa.smr
                        </a>
                        <a href="#" class="flex items-center gap-3 text-sm text-white/80 hover:text-[#E88D57] transition-all">
                            <i class="fa-brands fa-tiktok text-[#E88D57]"></i> @salmashofa.smr
                        </a>
                    </div>
                </div>

                <div class="space-y-4">
                    <h4 class="font-bold text-sm uppercase tracking-widest border-b border-[#E88D57]/20 pb-2 w-max text-[#E88D57]">Kontak:</h4>
                    <div class="space-y-1 text-white/80 text-sm">
                        <p class="flex items-center gap-2"><i class="fa-solid fa-phone text-[#E88D57] text-[10px]"></i> 0853-4735-2729</p>
                        <p class="flex items-center gap-2"><i class="fa-solid fa-envelope text-[#E88D57] text-[10px]"></i> salmashofasamarinda@gmail.com</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col items-center justify-center py-10 border-t border-white/5">
                <img src="{{ asset('assets/logo.png') }}" alt="Logo Salma Shofa" class="h-20 md:h-24 w-auto object-contain">
            </div>

            <div class="pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-4 text-[10px] uppercase tracking-[0.2em] text-white/30 font-bold text-center">
                <p>© 2026 Taman Salma Shofa. All rights reserved.</p>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-[#E88D57]">Privacy Policy</a>
                    <a href="#" class="hover:text-[#E88D57]">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('menu-toggle-btn');
            const mobileMenu = document.getElementById('mobile-nav-content');
            const menuIcon = document.getElementById('menu-icon');

            toggleBtn.addEventListener('click', function() {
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

</body>
</html>