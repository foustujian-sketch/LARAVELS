@extends('layouts.landing')

@section('title', 'Login Administrator - Taman Salma Shofa')

@section('content')
<div class="min-h-screen w-full bg-[#FAFAFB] flex items-center justify-center p-4 md:p-10 relative">
    
    <a href="{{ route('home') }}" class="absolute top-10 left-10 w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-md hover:shadow-lg transition-all text-gray-400 hover:text-[#E88D57] z-50">
        <i class="fa-solid fa-arrow-left"></i>
    </a>

    <div class="w-full max-w-[1100px] h-auto md:h-[650px] bg-[#1A1A24] rounded-[50px] overflow-hidden shadow-2xl flex flex-col md:flex-row">
        
        <div class="md:w-1/2 relative h-64 md:h-full">
            <img src="{{ asset('assets/hero.png') }}" class="w-full h-full object-cover opacity-80">
            <div class="absolute inset-0 bg-gradient-to-t from-[#1A1A24] via-transparent to-transparent"></div>
            <div class="absolute bottom-12 left-12 right-12 text-white">
                <h2 class="text-4xl font-black leading-tight uppercase">Taman <br>Salma Shofa</h2>
                <p class="text-white/60 text-sm mt-2 tracking-wide font-medium">Sistem Manajemen Portal Administrator</p>
            </div>
        </div>

        <div class="md:w-1/2 flex flex-col justify-center px-10 md:px-20 py-16">
            
            <div class="w-14 h-14 bg-[#E88D57]/20 rounded-2xl flex items-center justify-center mb-8">
                <i class="fa-solid fa-shield-halved text-[#E88D57] text-2xl"></i>
            </div>

            <div class="mb-10">
                <h1 class="text-white text-3xl font-extrabold mb-2">Selamat Datang Kembali</h1>
                <p class="text-white/40 text-sm">Silakan masuk menggunakan kredensial Anda.</p>
            </div>

            <form action="{{ route('login.process') }}" method="POST" class="space-y-6">
                @csrf
                
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-white/40 uppercase tracking-[0.2em]">Username</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-5 flex items-center text-white/20">
                            <i class="fa-regular fa-user text-lg"></i>
                        </span>
                        <input type="text" name="username" placeholder="Masukkan username" required
                            class="w-full bg-[#2B2B38] border border-transparent focus:border-[#E88D57]/50 rounded-2xl py-4 pl-14 pr-6 text-white text-sm outline-none transition-all shadow-inner">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-white/40 uppercase tracking-[0.2em]">Kata Sandi</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-5 flex items-center text-white/20">
                            <i class="fa-solid fa-lock text-lg"></i>
                        </span>
                        <input type="password" name="password" placeholder="••••••••" required
                            class="w-full bg-[#2B2B38] border border-transparent focus:border-[#E88D57]/50 rounded-2xl py-4 pl-14 pr-6 text-white text-sm outline-none transition-all shadow-inner">
                    </div>
                </div>

                @if($errors->any())
                    <div class="bg-red-500/10 border border-red-500/50 p-4 rounded-xl">
                        <p class="text-red-500 text-xs font-bold italic text-center">
                            Username atau Password salah!
                        </p>
                    </div>
                @endif

                <button type="submit" class="w-full bg-[#E88D57] hover:bg-[#D97C45] text-white font-bold py-4 rounded-2xl shadow-lg flex items-center justify-center gap-3 transition-all hover:translate-y-[-2px] uppercase text-sm tracking-widest">
                    Masuk ke Sistem
                    <i class="fa-solid fa-right-to-bracket"></i>
                </button>
            </form>

            <div class="mt-12 text-center opacity-10">
                <p class="text-[10px] font-black text-white uppercase tracking-[0.4em]">
                    Secured Access Only
                </p>
            </div>
        </div>
    </div>
</div>

<style>
    nav, footer { display: none !important; }
</style>
@endsection