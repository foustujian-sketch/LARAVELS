@extends('layouts.app') {{-- Menggunakan layout utama kamu --}}

@section('title', 'Edit Fasilitas - Taman Salma Shofa')

@section('content')
<div class="bg-[#FAFAFB] min-h-screen p-8">
    <div class="max-w-[800px] mx-auto">
        {{-- Header Page --}}
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('admin.fasilitas') }}" class="w-10 h-10 rounded-full bg-white border border-gray-100 flex items-center justify-center text-gray-400 hover:text-[#E88D57] transition-all shadow-sm">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-[#1A1A24]">Edit Fasilitas</h1>
                <p class="text-sm text-gray-500">Ubah detail data untuk {{ $fasilitas->nama }}</p>
            </div>
        </div>

        <div class="bg-white rounded-[32px] p-10 shadow-sm border border-gray-100">
            <form action="{{ route('admin.fasilitas.update', $fasilitas->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT') {{-- Laravel menggunakan method PUT untuk update --}}

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[12px] font-bold text-gray-700 mb-2 uppercase">Nama Fasilitas</label>
                        <input type="text" name="nama" value="{{ old('nama', $fasilitas->nama) }}" class="w-full bg-[#F8F9FA] border border-gray-200 text-gray-800 text-sm rounded-xl py-3 px-4 outline-none focus:ring-1 focus:ring-[#E88D57]" required>
                    </div>
                    <div>
                        <label class="block text-[12px] font-bold text-gray-700 mb-2 uppercase">Kategori</label>
                        <select id="input-kategori" name="kategori" class="w-full bg-[#F8F9FA] border border-gray-200 text-gray-800 text-sm rounded-xl py-3 px-4 outline-none focus:ring-1 focus:ring-[#E88D57] cursor-pointer">
                            <option value="utama" {{ $fasilitas->kategori == 'utama' ? 'selected' : '' }}>Fasilitas Utama</option>
                            <option value="pendukung" {{ $fasilitas->kategori == 'pendukung' ? 'selected' : '' }}>Fasilitas Pendukung</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-[12px] font-bold text-gray-700 mb-2 uppercase">Deskripsi</label>
                    <textarea id="input-deskripsi" name="deskripsi" class="w-full min-h-[120px] bg-[#F8F9FA] border border-gray-200 text-gray-800 text-sm rounded-xl py-3 px-4 outline-none focus:ring-1 focus:ring-[#E88D57] resize-none">{{ old('deskripsi', $fasilitas->deskripsi) }}</textarea>
                    <div class="flex justify-end mt-1">
                        <span id="counter-deskripsi" class="text-[11px] font-medium text-gray-400">0 / 140 Karakter</span>
                    </div>
                </div>

                <div class="border-t border-gray-50 pt-6 mt-6">
                    <label class="block text-[12px] font-bold text-gray-700 mb-4 uppercase">Foto Fasilitas</label>
                    <div class="w-full md:w-1/3">
                        <div class="border border-gray-100 p-3 rounded-xl bg-white hover:border-gray-300 transition-colors group">
                            <p class="text-[10px] font-bold text-gray-500 group-hover:text-[#E88D57] uppercase mb-2 transition-colors">Foto Saat Ini</p>
                            @if($fasilitas->gambar)
                                <img src="{{ asset($fasilitas->gambar) }}" class="w-full h-32 object-cover rounded-lg border border-gray-200 shadow-sm mb-2">
                            @else
                                <div class="w-full h-32 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 text-xs mb-2">Kosong</div>
                            @endif
                            <input type="file" name="gambar" class="w-full text-[9px] text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:bg-gray-100 file:text-gray-600 hover:file:bg-orange-50 hover:file:text-[#E88D57] cursor-pointer outline-none">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-4 pt-6 border-t border-gray-50">
                    <button type="submit" class="bg-[#E88D57] hover:bg-[#D97C45] text-white font-bold px-10 py-3 rounded-xl shadow-md transition-all">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const kategoriSelect = document.getElementById('input-kategori');
    const deskripsiInput = document.getElementById('input-deskripsi');
    const deskripsiCounter = document.getElementById('counter-deskripsi');

    const batasUtama = 140; 
    const batasPendukung = 70;  

    function updateCounter() {
        if(!deskripsiInput || !kategoriSelect) return;
        const kategoriValue = kategoriSelect.value.toLowerCase();
        const batasSaatIni = (kategoriValue.includes('utama')) ? batasUtama : batasPendukung;
        deskripsiInput.maxLength = batasSaatIni;
        if (deskripsiInput.value.length > batasSaatIni) {
            deskripsiInput.value = deskripsiInput.value.substring(0, batasSaatIni);
        }
        const jumlahKetikan = deskripsiInput.value.length;
        deskripsiCounter.textContent = `${jumlahKetikan} / ${batasSaatIni} Karakter`;
        if (batasSaatIni - jumlahKetikan <= 10) {
            deskripsiCounter.classList.add('text-[#E88D57]'); 
            deskripsiCounter.classList.remove('text-gray-400');
        } else {
            deskripsiCounter.classList.remove('text-[#E88D57]');
            deskripsiCounter.classList.add('text-gray-400');
        }
    }

    deskripsiInput.addEventListener('input', updateCounter);
    kategoriSelect.addEventListener('change', updateCounter);
    updateCounter();
</script>
@endsection