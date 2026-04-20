@extends('layouts.landing')

@section('title', 'Pricelist - Taman Salma Shofa')

@section('content')
<div class="bg-white min-h-screen">
    
    <section class="max-w-[1200px] mx-auto pt-20 pb-10 px-6">
        <h1 class="text-[#2B2B43] text-5xl font-extrabold mb-4">Pricelist</h1>
        <p class="text-gray-500 max-w-2xl leading-relaxed">
            Rencanakan hari yang sempurna dengan harga yang transparan dan terjangkau. 
            Mulai dari kunjungan santai hingga acara perayaan besar, kami menyediakan tempat untuk Anda.
        </p>
    </section>

    <section class="max-w-[1200px] mx-auto py-10 px-6">
        <h2 class="text-xl font-bold text-[#2B2B43] mb-8 flex items-center gap-3">
            <i class="fa-solid fa-ticket text-[#E88D57]"></i> Tiket Masuk
        </h2>
        
        <div class="bg-[#FFF9F0] border border-[#FEEFD9] p-4 rounded-lg flex items-center gap-3 mb-10 text-[13px] text-[#A6734D]">
            <i class="fa-solid fa-circle-info"></i>
            <p>Pembelian tiket dilakukan secara langsung di loket (On-site only). Kami tidak melayani pemesanan tiket online.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-[#FFF9F0] p-10 rounded-[30px] border border-[#FEEFD9]">
                <span class="text-[10px] font-bold text-[#E88D57] uppercase tracking-widest">Usia 1,5+ Tahun</span>
                <h3 class="text-2xl font-extrabold text-[#2B2B43] mt-2 mb-4">Tiket Masuk Umum</h3>
                <p class="text-gray-500 text-sm leading-relaxed mb-8">Dapatkan akses ke area taman yang indah, fasilitas umum termasuk kolam renang.</p>
                <div class="text-[#E88D57] text-4xl font-black italic">
                    Rp 25.000 <span class="text-xs font-normal text-gray-400 not-italic">/ orang</span>
                </div>
            </div>
            <div class="bg-[#FFF9F0] p-10 rounded-[30px] border border-[#FEEFD9]">
                <span class="text-[10px] font-bold text-[#E88D57] uppercase tracking-widest">Usia 1,5+ Tahun</span>
                <h3 class="text-2xl font-extrabold text-[#2B2B43] mt-2 mb-4">Tiket Masuk Taman + Beranda Salma Shofa</h3>
                <p class="text-gray-500 text-sm leading-relaxed mb-8">Dapatkan akses ke area taman yang indah, fasilitas umum termasuk kolam renang.</p>
                <div class="text-[#E88D57] text-4xl font-black italic">
                    Rp 55.000 <span class="text-xs font-normal text-gray-400 not-italic">/ orang</span>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-[1200px] mx-auto py-20 px-6">
        <h2 class="text-xl font-bold text-[#2B2B43] mb-12 flex items-center gap-3">
            <i class="fa-solid fa-tent text-[#E88D57]"></i> Paket Camping
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch">
            <div class="bg-white p-10 rounded-[30px] border border-gray-100 shadow-sm space-y-8">
                <div>
                    <h4 class="font-bold text-[#2B2B43]">Package 01</h4>
                    <div class="text-[#E88D57] text-4xl font-black mt-1">Rp 60k <span class="text-xs font-normal text-gray-400">/ Orang</span></div>
                </div>
                <ul class="space-y-4 text-xs font-medium text-gray-500">
                    <li class="flex items-center gap-3 text-brand-navy"><i class="fa-solid fa-circle-check text-[#58BC94]"></i> Tiket Masuk</li>
                    <li class="flex items-center gap-3 text-brand-navy"><i class="fa-solid fa-circle-check text-[#58BC94]"></i> Lapangan Camp</li>
                    <li class="flex items-center gap-3 text-brand-navy"><i class="fa-solid fa-circle-check text-[#58BC94]"></i> Kamar Ganti & Toilet</li>
                </ul>
            </div>

            <div class="bg-white p-10 rounded-[30px] border-2 border-[#E88D57] shadow-xl relative space-y-8">
                <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-[#E88D57] text-white text-[10px] font-black py-1.5 px-6 rounded-full uppercase tracking-widest shadow-md">Most Popular</div>
                <div>
                    <h4 class="font-bold text-[#2B2B43]">Package 02</h4>
                    <div class="text-[#E88D57] text-4xl font-black mt-1">Rp 100k <span class="text-xs font-normal text-gray-400">/ Orang</span></div>
                </div>
                <ul class="space-y-4 text-xs font-medium text-gray-500">
                    <li class="flex items-center gap-3 text-brand-navy"><i class="fa-solid fa-circle-check text-[#58BC94]"></i> Semua fasilitas di Paket 01</li>
                    <li class="flex items-center gap-3 text-brand-navy text-red-400"><i class="fa-solid fa-circle-minus"></i> Termasuk Tenda</li>
                </ul>
            </div>

            <div class="bg-white p-10 rounded-[30px] border border-gray-100 shadow-sm space-y-8">
                <div>
                    <h4 class="font-bold text-[#2B2B43]">Package 03</h4>
                    <div class="text-[#E88D57] text-4xl font-black mt-1">Rp 150k <span class="text-xs font-normal text-gray-400">/ Orang</span></div>
                </div>
                <ul class="space-y-4 text-xs font-medium text-gray-500">
                    <li class="flex items-center gap-3 text-brand-navy"><i class="fa-solid fa-circle-check text-[#58BC94]"></i> Semua fasilitas di Paket 02</li>
                    <li class="flex items-center gap-3 text-brand-navy text-red-400"><i class="fa-solid fa-circle-minus"></i> Makan Malam</li>
                    <li class="flex items-center gap-3 text-brand-navy text-red-400"><i class="fa-solid fa-circle-minus"></i> Snack Pagi</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="max-w-[1200px] mx-auto py-20 px-6">
        <h2 class="text-xl font-bold text-[#2B2B43] mb-12 flex items-center gap-3">
            <i class="fa-solid fa-house text-[#E88D57]"></i> Sewa Gazebo
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-[25px] overflow-hidden shadow-sm border border-gray-100">
                <div class="bg-[#E88D57] p-6 text-center text-white">
                    <h4 class="font-bold text-lg">Gazebo 1-6</h4>
                    <p class="text-[10px] opacity-80 font-medium">Kapasitas: 12 orang</p>
                </div>
                <div class="p-8 space-y-4">
                    <div class="flex justify-between items-center text-sm font-bold text-[#2B2B43]">
                        <span class="text-gray-400 font-medium">&lt; 4 Jam</span>
                        <span>Rp 100k</span>
                    </div>
                    <div class="flex justify-between items-center text-sm font-bold text-[#2B2B43]">
                        <span class="text-gray-400 font-medium">&gt; 4 Jam</span>
                        <span>Rp 200k</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[25px] overflow-hidden shadow-sm border border-gray-100">
                <div class="bg-[#E88D57] p-6 text-center text-white">
                    <h4 class="font-bold text-lg">Gazebo 7-20</h4>
                    <p class="text-[10px] opacity-80 font-medium">Kapasitas: 9 orang</p>
                </div>
                <div class="p-8 space-y-4">
                    <div class="flex justify-between items-center text-sm font-bold text-[#2B2B43]">
                        <span class="text-gray-400 font-medium">&lt; 4 Jam</span>
                        <span>Rp 75k</span>
                    </div>
                    <div class="flex justify-between items-center text-sm font-bold text-[#2B2B43]">
                        <span class="text-gray-400 font-medium">&gt; 4 Jam</span>
                        <span>Rp 150k</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[25px] overflow-hidden shadow-sm border border-gray-100">
                <div class="bg-[#E88D57] p-6 text-center text-white">
                    <h4 class="font-bold text-lg">Gazebo 21</h4>
                    <p class="text-[10px] opacity-80 font-medium">Kapasitas: 30 orang</p>
                </div>
                <div class="p-8 space-y-4">
                    <div class="flex justify-between items-center text-sm font-bold text-[#2B2B43]">
                        <span class="text-gray-400 font-medium">&lt; 4 Jam</span>
                        <span>Rp 300k</span>
                    </div>
                    <div class="flex justify-between items-center text-sm font-bold text-[#2B2B43]">
                        <span class="text-gray-400 font-medium">&gt; 4 Jam</span>
                        <span>Rp 500k</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection