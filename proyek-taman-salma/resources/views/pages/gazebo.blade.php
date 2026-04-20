@extends('layouts.landing')

@section('title', 'Status Gazebo - Taman Salma Shofa')

@section('content')
<section class="py-16 bg-[#FAFAFB]">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-[#2B2B43]">Status Ketersediaan Gazebo</h2>
            <p class="text-gray-500 mt-2">Data real-time untuk kunjungan hari ini ({{ date('d M Y') }})</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
            @foreach($all_gazebos as $gazebo)
                @php
                    // Cek apakah ID gazebo ini ada di dalam daftar yang sudah di-booking
                    $isBooked = in_array($gazebo->id, $booked_gazebos);
                @endphp

                <div class="relative p-6 rounded-2xl shadow-sm border-2 transition-all 
                    {{ $isBooked ? 'bg-red-50 border-red-200' : 'bg-white border-green-200 hover:border-[#E88D57]' }}">
                    
                    <div class="text-center">
                        <span class="block text-sm font-bold text-gray-400 uppercase">Gazebo</span>
                        <span class="text-3xl font-black {{ $isBooked ? 'text-red-500' : 'text-[#2B2B43]' }}">
                            {{ $gazebo->nomor_gazebo }}
                        </span>
                    </div>

                    <div class="mt-4 text-center">
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                            {{ $isBooked ? 'bg-red-500 text-white' : 'bg-green-500 text-white' }}">
                            {{ $isBooked ? 'Terisi' : 'Tersedia' }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-12 flex justify-center gap-8">
            <div class="flex items-center gap-2">
                <div class="w-4 h-4 bg-green-500 rounded-sm"></div>
                <span class="text-sm text-gray-600">Tersedia</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="w-4 h-4 bg-red-500 rounded-sm"></div>
                <span class="text-sm text-gray-600">Sudah Dipesan</span>
            </div>
        </div>
    </div>
</section>
@endsection