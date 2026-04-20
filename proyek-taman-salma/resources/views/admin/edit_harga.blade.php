@extends('layouts.app')

@section('content')
<div class="p-6 max-w-2xl mx-auto">
    <div class="bg-white rounded-[30px] shadow-xl overflow-hidden border border-gray-100">
        <div class="bg-brand-orange p-8 text-white">
            <h3 class="text-xl font-bold">Ubah Harga Layanan</h3>
            <p class="text-white/80 text-sm">Sesuaikan tarif untuk {{ $fasilitas->nama }}</p>
        </div>
        
        <form action="{{ route('admin.kelola_harga.update', $fasilitas->id) }}" method="POST" class="p-8 space-y-6">
            @csrf
            @method('PUT') {{-- Wajib untuk proses update --}}

            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-2">Nama Fasilitas</label>
                <input type="text" value="{{ $fasilitas->nama }}" disabled 
                       class="w-full bg-gray-50 border-gray-100 rounded-xl py-4 px-5 text-gray-400 cursor-not-allowed">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-2">Harga Baru (Rp)</label>
                <input type="number" name="harga" value="{{ $fasilitas->harga }}" required
                       class="w-full bg-gray-50 border-gray-100 focus:border-brand-orange focus:ring-0 rounded-xl py-4 px-5 transition-all font-bold text-brand-navy text-lg">
            </div>

            <div class="flex gap-4 pt-4">
                <a href="{{ route('admin.kelola_harga') }}" class="flex-1 text-center py-4 text-gray-400 font-bold text-sm uppercase">Batal</a>
                <button type="submit" class="flex-1 bg-brand-navy text-white font-bold py-4 rounded-xl shadow-lg hover:bg-black transition-all uppercase text-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection