@extends('layouts.app')

@section('content')
<div class="p-6 max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold text-brand-navy mb-8">Pengaturan Akun</h2>

    <div class="grid md:grid-cols-3 gap-8">
        <div class="md:col-span-1 text-center">
            <div class="w-32 h-32 bg-brand-orange rounded-full mx-auto flex items-center justify-center text-white text-4xl font-bold mb-4 shadow-lg">
                {{ strtoupper(substr($username, 0, 1)) }}
            </div>
            <h4 class="font-bold text-brand-navy">{{ $username }}</h4>
            <p class="text-xs text-gray-400">Administrator Utama</p>
        </div>

        <div class="md:col-span-2 bg-white rounded-3xl p-8 border border-gray-100 shadow-sm">
            <form action="{{ route('admin.akun.update') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-400 mb-2">Username Baru</label>
                    <input type="text" name="username" value="{{ $username }}" 
                           class="w-full bg-gray-50 border-gray-100 rounded-xl py-4 px-5">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-400 mb-2">Ganti Password</label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak ingin ganti"
                           class="w-full bg-gray-50 border-gray-100 rounded-xl py-4 px-5">
                </div>
                <button class="bg-brand-orange text-white px-8 py-3 rounded-xl font-bold text-sm shadow-md">
                    Update Profil
                </button>
            </form>
        </div>
    </div>
</div>
@endsection