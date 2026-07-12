@extends('layouts.app')

@section('content')
    <div class="min-h-[85vh] flex flex-col justify-center items-center bg-base-paper px-6 border-b border-base-black">
        <div class="max-w-2xl text-center" data-reveal-group>
            <svg data-reveal class="w-14 h-14 mx-auto mb-8" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <path d="M8 12.5l2.5 2.5L16 9" />
            </svg>
            <h1 data-reveal
                class="text-[3.5rem] md:text-[8rem] font-display font-bold leading-[0.85] tracking-tighter uppercase mb-8">
                Terkonfirmasi</h1>
            <p data-reveal class="text-xl md:text-2xl font-light text-gray-600 mb-16">Sesi Anda telah tercatat dengan aman.
                Mohon datang lima menit lebih awal.</p>

            <div data-reveal class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-8">
                <a href="/"
                    class="border-b-2 border-base-black hover:text-gray-500 hover:border-gray-500 font-bold uppercase tracking-widest pb-1 transition">Kembali
                    ke Beranda</a>
            </div>
        </div>
    </div>
@endsection