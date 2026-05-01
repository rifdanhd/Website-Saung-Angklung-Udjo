@extends('layouts.app')

@section('title', '404 - Halaman Tidak Ditemukan')

@section('content')
<main class="min-h-screen bg-[#F7F7F2] flex items-center justify-center px-6">
    <div class="text-center">
        
        <p class="font-editorial text-8xl font-bold text-indigo-950 mb-4">404</p>
        
        <h1 class="font-editorial text-3xl text-indigo-950 mb-4">
            Halaman Tidak Ditemukan
        </h1>
        
        <p class="text-gray-600 text-base font-light mb-10 max-w-md mx-auto leading-relaxed">
            Halaman yang kamu cari mungkin telah dipindahkan atau tidak tersedia.
        </p>

        <a href="{{ route('home', app()->getLocale()) }}"
           class="inline-block bg-indigo-950 text-white px-10 py-4 
                  text-[11px] font-bold uppercase tracking-widest
                  hover:bg-[#c4a47c] transition-all duration-300">
            Kembali ke Beranda
        </a>

    </div>
</main>
@endsection