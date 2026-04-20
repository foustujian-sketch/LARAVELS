@extends('layouts.landing')

@section('title', 'Beranda - Taman Salma Shofa')

@section('content')
<div class="w-full h-[400px] md:h-[550px] relative">
    <img src="{{ asset('assets/hero.png') }}" class="w-full h-full object-cover" alt="Hero Salma Shofa">
    <div class="absolute inset-0 bg-black/20"></div>
</div>

<section class="py-16 bg-white w-full">
    <div class="max-w-[1200px] mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-[#2B2B43] mb-4">Selamat Datang di Taman Salma Shofa</h1>
        <p class="text-gray-400 italic text-sm md:text-lg leading-relaxed mb-12">
            "Jika bukan karena kasih sayang, bisakah kamu besar seperti sekarang?"
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-[900px] mx-auto">
            <div class="relative h-56 rounded-3xl overflow-hidden shadow-2xl group">
                <img src="{{ asset('assets/hero.png') }}" class="absolute inset-0 w-full h-full object-cover" alt="Info Wisata">
                <div class="absolute inset-0 bg-orange-600/80 p-8 flex flex-col justify-between text-left text-white">
                    <div>
                        <h3 class="text-2xl font-bold">Info Lengkap Wisata</h3>
                        <p class="text-xs mt-2 opacity-90 leading-relaxed">Temukan info lengkap tentang fasilitas dan keseruan di Taman Salma Shofa</p>
                    </div>
                    <a href="{{ route('informasi') }}" class="w-max px-6 py-2 border-2 border-white text-xs rounded-xl hover:bg-white hover:text-orange-600 transition-all font-bold uppercase tracking-wider">Selengkapnya</a>
                </div>
            </div>

            <div class="relative h-56 rounded-3xl overflow-hidden shadow-2xl group">
                <img src="{{ asset('assets/hero.png') }}" class="absolute inset-0 w-full h-full object-cover" alt="Cek Gazebo">
                <div class="absolute inset-0 bg-orange-500/80 p-8 flex flex-col justify-between text-left text-white">
                    <div>
                        <h3 class="text-2xl font-bold">Cek Ketersediaan Gazebo</h3>
                        <p class="text-xs mt-2 opacity-90 leading-relaxed">Lihat dan pantau ketersediaan gazebo secara real-time untuk kunjunganmu</p>
                    </div>
                    <a href="{{ route('gazebo') }}" class="w-max px-6 py-2 border-2 border-white text-xs rounded-xl hover:bg-white hover:text-orange-500 transition-all font-bold uppercase tracking-wider">Cek Sekarang</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-16 border-y border-gray-100 bg-white w-full">
    <div class="max-w-[1200px] mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            <div class="flex gap-5">
                <div class="text-[#E88D57] text-3xl"><i class="fa-regular fa-clock"></i></div>
                <div>
                    <h4 class="font-bold text-[#2B2B43] mb-3 uppercase tracking-widest text-sm">Jam Operasional</h4>
                    <div class="flex justify-between text-gray-700 text-sm gap-4">
                        <span>Selasa - Minggu:</span>
                        <span class="font-bold">08.00 - 17.00</span>
                    </div>
                    <p class="text-red-400 text-[11px] mt-2 italic font-medium">Senin Tutup (kecuali tanggal merah)</p>
                </div>
            </div>

            <div class="flex gap-5 md:border-l md:pl-10 border-gray-100">
                <div class="text-[#E88D57] text-3xl"><i class="fa-solid fa-tags"></i></div>
                <div>
                    <h4 class="font-bold text-[#2B2B43] mb-3 uppercase tracking-widest text-sm">Harga Tiket</h4>
                    <p class="text-[#2B2B43] font-black text-lg">Rp 25.000 <span class="text-xs font-normal text-gray-400">/ orang</span></p>
                    <p class="text-gray-400 text-[11px] mt-2 leading-relaxed">Berlaku untuk anak-anak dan dewasa. Harga sewa alat renang opsional.</p>
                </div>
            </div>

            <div class="flex gap-5 md:border-l md:pl-10 border-gray-100">
                <div class="text-[#E88D57] text-3xl"><i class="fa-solid fa-circle-info"></i></div>
                <div>
                    <h4 class="font-bold text-[#2B2B43] mb-3 uppercase tracking-widest text-sm">Ketentuan</h4>
                    <ul class="text-gray-600 text-[11px] space-y-2 list-disc pl-4 leading-relaxed">
                        <li>Tiket berlaku mulai usia 1,5 tahun.</li>
                        <li>Tiket sudah termasuk akses kolam renang.</li>
                        <li>Pengunjung boleh membawa makanan dari luar.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection