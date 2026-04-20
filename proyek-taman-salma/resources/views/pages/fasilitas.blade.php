@extends('layouts.landing')

@section('title', 'Fasilitas & Layanan - Taman Salma Shofa')

@section('content')
{{-- Pembungkus Utama --}}
<div class="bg-white min-h-screen w-full">
    
    <section class="relative w-full h-[350px] overflow-hidden">
        <img src="{{ asset('assets/hero.png') }}" class="w-full h-full object-cover" alt="Hero Fasilitas">
        <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
            <div class="text-center text-white">
                <h1 class="text-4xl md:text-5xl font-bold uppercase tracking-widest">Fasilitas & Layanan</h1>
            </div>
        </div>
    </section>

    <div class="max-w-[1200px] mx-auto px-6 py-16">
        
        <section class="mb-24">
            <h2 class="text-3xl font-bold text-[#2B2B43] mb-2 flex items-center gap-3">
                <span class="w-1.5 h-8 bg-[#E88D57] rounded-full"></span> Fasilitas Kami
            </h2>
            <p class="text-gray-400 text-sm mb-12">Nikmati berbagai fasilitas menarik untuk rekreasi dan bersantai bersama keluarga.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($fasilitas_utama as $f)
                <div class="rounded-[35px] overflow-hidden shadow-lg border border-gray-50 flex flex-col h-full group">
                    <div class="h-64 overflow-hidden">
                        <img src="{{ asset($f->gambar ?? 'assets/hero.png') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    </div>
                    <div class="bg-[#E88D57] p-8 flex-grow text-white">
                        <h3 class="text-2xl font-bold mb-4">{{ $f->nama }}</h3>
                        <p class="text-xs leading-relaxed opacity-90">{{ $f->deskripsi }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        <section class="mb-24">
            <h2 class="text-2xl font-bold text-[#2B2B43] mb-12 flex items-center gap-3">
                <span class="w-1.5 h-6 bg-[#E88D57] rounded-full"></span> Fasilitas Lainnya
            </h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
                @foreach($fasilitas_pendukung as $p)
                <div class="text-center group">
                    <div class="w-full h-44 rounded-[30px] overflow-hidden mb-4 shadow-md border border-gray-100">
                        <img src="{{ asset($p->gambar ?? 'assets/hero.png') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    </div>
                    <h4 class="font-bold text-[#2B2B43] text-[13px] uppercase tracking-wide">{{ $p->nama }}</h4>
                </div>
                @endforeach
            </div>
        </section>

        <section class="mb-10">
            <div class="bg-[#2B2B43] rounded-[45px] p-8 md:p-16 flex flex-col md:flex-row items-center gap-12 shadow-2xl relative overflow-hidden text-left">
                <div class="md:w-1/2 text-white space-y-6 z-10">
                    <span class="text-[#E88D57] text-[10px] font-black uppercase tracking-[0.3em]">Layanan Spesial</span>
                    <h2 class="text-4xl md:text-6xl font-black leading-tight uppercase">Sewa Baju <br>Tradisional</h2>
                    <p class="text-gray-300 text-base leading-relaxed max-w-sm">
                        Abadikan momen tak terlupakan dengan mengenakan busana tradisional mancanegara.
                    </p>
                    <div class="bg-white/10 border border-white/20 rounded-3xl p-6 w-max">
                        <p class="text-[10px] text-gray-400 uppercase font-bold mb-1 tracking-widest text-left">Harga Sewa Flat</p>
                        <p class="text-3xl font-bold text-left">Rp 30.000 <span class="text-sm font-normal opacity-50">/ kostum</span></p>
                    </div>
                </div>
                
                <div class="md:w-1/2 grid grid-cols-2 gap-4 h-full">
                    <div class="space-y-4">
                        <div class="rounded-3xl overflow-hidden h-44 shadow-xl border-4 border-white/5">
                            <img src="{{ asset('assets/hero.png') }}" class="w-full h-full object-cover">
                        </div>
                        <div class="rounded-3xl overflow-hidden h-64 shadow-xl border-4 border-white/5">
                            <img src="{{ asset('assets/hero.png') }}" class="w-full h-full object-cover">
                        </div>
                    </div>
                    <div class="flex items-center">
                        <div class="rounded-3xl overflow-hidden h-full w-full shadow-xl border-4 border-white/5">
                            <img src="{{ asset('assets/hero.png') }}" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection