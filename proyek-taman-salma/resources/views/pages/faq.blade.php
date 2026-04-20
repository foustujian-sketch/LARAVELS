@extends('layouts.landing')

@section('title', 'FAQ - Taman Salma Shofa')

@section('content')
<div class="bg-white min-h-screen">
    
    <section class="bg-[#E88D57] py-24 px-6">
        <div class="max-w-[1200px] mx-auto text-center text-white">
            <h1 class="text-4xl md:text-5xl font-black mb-6 uppercase tracking-tight">FAQ – Taman Salma Shofa</h1>
            <p class="text-white/90 text-sm md:text-base max-w-2xl mx-auto leading-relaxed">
                Temukan jawaban untuk pertanyaan umum seputar kunjungan Anda di taman rekreasi keluarga kami.
            </p>
        </div>
    </section>

    <section class="max-w-[800px] mx-auto py-20 px-6 space-y-4">
        
        <details class="group bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden" open>
            <summary class="flex justify-between items-center p-6 cursor-pointer list-none">
                <span class="font-bold text-[#2B2B43] text-sm md:text-base tracking-tight">Berapa harga tiket masuk?</span>
                <i class="fa-solid fa-chevron-down text-[#E88D57] group-open:rotate-180 transition-transform"></i>
            </summary>
            <div class="px-6 pb-6 text-xs md:text-sm text-gray-500 leading-relaxed border-t border-gray-50 pt-4">
                Harga tiket masuk adalah <span class="text-[#E88D57] font-bold">Rp 25.000 per orang</span> untuk pengunjung dengan usia di atas 1,5 tahun.
            </div>
        </details>

        <details class="group bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
            <summary class="flex justify-between items-center p-6 cursor-pointer list-none">
                <span class="font-bold text-[#2B2B43] text-sm md:text-base tracking-tight">Fasilitas apa saja yang sudah termasuk?</span>
                <i class="fa-solid fa-chevron-down text-[#E88D57] group-open:rotate-180 transition-transform"></i>
            </summary>
            <div class="px-6 pb-6 text-xs md:text-sm text-gray-500 border-t border-gray-50 pt-4">
                Tiket masuk sudah termasuk akses ke seluruh area taman, kolam renang, dan area bersantai umum.
            </div>
        </details>

        <details class="group bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
            <summary class="flex justify-between items-center p-6 cursor-pointer list-none">
                <span class="font-bold text-[#2B2B43] text-sm md:text-base tracking-tight">Bolehkah membawa makanan dari luar?</span>
                <i class="fa-solid fa-chevron-down text-[#E88D57] group-open:rotate-180 transition-transform"></i>
            </summary>
            <div class="px-6 pb-6 text-xs md:text-sm text-gray-500 border-t border-gray-50 pt-4">
                Tentu saja boleh! Kami membebaskan pengunjung untuk membawa bekal makanan sendiri dari rumah.
            </div>
        </details>

        <details class="group bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
            <summary class="flex justify-between items-center p-6 cursor-pointer list-none">
                <span class="font-bold text-[#2B2B43] text-sm md:text-base tracking-tight">Kapan jam operasionalnya?</span>
                <i class="fa-solid fa-chevron-down text-[#E88D57] group-open:rotate-180 transition-transform"></i>
            </summary>
            <div class="px-6 pb-6 text-xs md:text-sm text-gray-500 border-t border-gray-50 pt-4">
                Kami buka setiap hari mulai pukul 08:00 WITA hingga 17:30 WITA.
            </div>
        </details>

        <details class="group bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
            <summary class="flex justify-between items-center p-6 cursor-pointer list-none">
                <span class="font-bold text-[#2B2B43] text-sm md:text-base tracking-tight">Bagaimana cara cek ketersediaan Gazebo?</span>
                <i class="fa-solid fa-chevron-down text-[#E88D57] group-open:rotate-180 transition-transform"></i>
            </summary>
            <div class="px-6 pb-6 text-xs md:text-sm text-gray-500 border-t border-gray-50 pt-4">
                Anda dapat mengecek ketersediaan gazebo secara real-time di halaman "Gazebo" pada website ini.
            </div>
        </details>

        <details class="group bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
            <summary class="flex justify-between items-center p-6 cursor-pointer list-none">
                <span class="font-bold text-[#2B2B43] text-sm md:text-base tracking-tight">Apakah tersedia tempat parkir?</span>
                <i class="fa-solid fa-chevron-down text-[#E88D57] group-open:rotate-180 transition-transform"></i>
            </summary>
            <div class="px-6 pb-6 text-xs md:text-sm text-gray-500 border-t border-gray-50 pt-4">
                Ya, kami menyediakan area parkir yang luas untuk motor maupun mobil.
            </div>
        </details>

        <div class="mt-16 bg-[#FFF9F0] border border-[#FEEFD9] rounded-[30px] p-8 md:p-12 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="text-center md:text-left">
                <h4 class="text-xl font-black text-[#2B2B43] mb-2">Masih punya pertanyaan lain?</h4>
                <p class="text-gray-400 text-xs md:text-sm leading-relaxed">
                    Hubungi tim kami melalui WhatsApp untuk respon cepat mengenai rencana kunjungan Anda.
                </p>
            </div>
            <a href="https://wa.me/6285347352729" target="_blank" class="bg-[#1AB471] hover:bg-[#169a61] text-white px-8 py-4 rounded-2xl font-bold flex items-center gap-3 transition-all shadow-lg text-sm shrink-0">
                <i class="fa-brands fa-whatsapp text-xl"></i>
                Chat WhatsApp
            </a>
        </div>
    </section>

</div>
@endsection