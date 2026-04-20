@extends('layouts.landing')

@section('title', 'Informasi Umum - Taman Salma Shofa')

@section('content')
{{-- Pembungkus Utama agar layout tidak hancur --}}
<div class="bg-white min-h-screen w-full">
    
    <section class="max-w-[1200px] mx-auto py-20 px-6">
        <div class="flex flex-col md:flex-row items-center gap-16">
            <div class="md:w-1/2 space-y-6">
                <span class="bg-[#FEEFD9] text-[#E88D57] px-4 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest text-center inline-block">Sejarah & Rekreasi</span>
                <h1 class="text-[#2B2B43] text-5xl font-extrabold leading-tight uppercase">Tentang <br>Taman Salma Shofa</h1>
                <p class="text-gray-500 text-base leading-relaxed">
                    Taman Salma Shofa merupakan tempat rekreasi keluarga yang telah beroperasi sejak tahun 2006. Awalnya tempat ini merupakan area kebun dan ruang pamer tanaman hias yang kemudian berkembang menjadi tempat rekreasi kolam renang...
                </p>
                <div class="flex gap-8 pt-4">
                    <div class="flex items-center gap-2 text-xs font-bold text-[#2B2B43]"><i class="fa-solid fa-circle-check text-[#E88D57]"></i> Beroperasi Sejak 2006</div>
                    <div class="flex items-center gap-2 text-xs font-bold text-[#2B2B43]"><i class="fa-solid fa-users text-[#E88D57]"></i> Ramah Keluarga</div>
                </div>
            </div>
            <div class="md:w-1/2">
                <img src="{{ asset('assets/hero.png') }}" class="rounded-[50px] shadow-2xl w-full h-[450px] object-cover">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-24">
            <div class="bg-white p-10 rounded-[35px] shadow-sm border border-gray-100 flex gap-6 items-start">
                <div class="bg-[#FEEFD9] p-4 rounded-2xl text-[#E88D57] shrink-0"><i class="fa-regular fa-lightbulb text-xl"></i></div>
                <div>
                    <h3 class="text-xl font-bold text-[#2B2B43] mb-4 uppercase">Visi Kami</h3>
                    <p class="text-gray-500 text-sm leading-relaxed italic">"Menjadi rahim lahirnya ide-ide produktif, kreatif & inovatif demi kemajuan kota Samarinda."</p>
                </div>
            </div>
            <div class="bg-white p-10 rounded-[35px] shadow-sm border border-gray-100 flex gap-6 items-start">
                <div class="bg-[#F1F3F5] p-4 rounded-2xl text-[#2B2B43] shrink-0"><i class="fa-solid fa-users text-xl"></i></div>
                <div>
                    <h3 class="text-xl font-bold text-[#2B2B43] mb-4 uppercase">Nilai Kami</h3>
                    <p class="text-gray-500 text-sm leading-relaxed italic">"Dibangun di atas semangat kekeluargaan, gotong royong, dan rasa memiliki kolektif."</p>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-[1200px] mx-auto py-10 px-6">
        <h2 class="text-2xl font-bold text-[#2B2B43] mb-10 flex items-center gap-3">
            <span class="w-1.5 h-6 bg-[#E88D57] rounded-full"></span> Galeri
        </h2>
        <div class="rounded-[50px] overflow-hidden shadow-2xl h-[550px]">
            <img src="{{ asset('assets/hero.png') }}" class="w-full h-full object-cover">
        </div>
        <div class="flex justify-center gap-2 mt-6">
            <div class="w-2 h-2 rounded-full bg-[#E88D57]"></div>
            <div class="w-2 h-2 rounded-full bg-gray-300"></div>
        </div>
    </section>

    <section class="max-w-[1200px] mx-auto py-20 px-6 grid grid-cols-1 lg:grid-cols-2 gap-16 border-t border-gray-50">
        <div>
            <h2 class="text-lg font-black text-[#2B2B43] mb-10 uppercase tracking-[0.2em] flex items-center gap-4">
                <span class="w-10 h-[2px] bg-[#E88D57]"></span> Keunggulan Kami
            </h2>
            <div class="grid grid-cols-2 gap-6">
                <div class="bg-[#949CAF] p-10 rounded-[35px] text-white shadow-lg">
                    <i class="fa-regular fa-face-smile text-3xl mb-6"></i>
                    <h4 class="font-bold text-sm mb-2 uppercase">Ramah Semua Usia</h4>
                    <p class="text-[10px] opacity-80 leading-relaxed">Fasilitas dirancang aman untuk anak-anak hingga lansia.</p>
                </div>
                <div class="bg-[#949CAF] p-10 rounded-[35px] text-white shadow-lg">
                    <i class="fa-solid fa-utensils text-3xl mb-6"></i>
                    <h4 class="font-bold text-sm mb-2 uppercase">Bawa Makanan</h4>
                    <p class="text-[10px] opacity-80 leading-relaxed">Bebas membawa bekal favorit keluarga dari luar.</p>
                </div>
            </div>
        </div>
        <div class="flex flex-col justify-end">
            <div class="bg-[#949CAF] rounded-[40px] p-12 text-white shadow-xl">
                <h4 class="text-lg font-bold mb-8 italic uppercase text-xs tracking-widest border-b border-white/20 pb-4">Aktivitas & Pengalaman</h4>
                <ul class="space-y-6 text-sm">
                    <li class="flex items-center gap-4"><i class="fa-solid fa-check-circle"></i> Berenang di berbagai kolam</li>
                    <li class="flex items-center gap-4"><i class="fa-solid fa-check-circle"></i> Berkumpul bersama keluarga</li>
                    <li class="flex items-center gap-4"><i class="fa-solid fa-check-circle"></i> Berfoto di spot estetik</li>
                </ul>
            </div>
        </div>
    </section>

</div> {{-- Penutup container utama --}}
@endsection