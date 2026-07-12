@extends('layouts.app')

@section('content')
<!-- Hero -->
<section data-hero class="relative min-h-[92vh] md:min-h-screen flex flex-col overflow-hidden bg-base-black border-b border-base-black">

    <!-- Masthead row -->
    <div class="relative z-20 flex justify-between items-center px-6 pt-6 text-white/70 text-xs uppercase tracking-[0.2em]">
        <span data-hero-anim data-hero-eyebrow>Est. 2026 &mdash; Gresik</span>
        <span data-hero-anim data-hero-eyebrow class="hidden sm:inline">Reservasi Wajib</span>
    </div>

    <!-- Scissors photo: stacked above text on mobile, bleeds off the right edge on large screens -->
    <div data-hero-anim data-hero-bg class="relative order-first h-72 sm:h-[26rem] w-full z-0 lg:order-none lg:absolute lg:inset-y-0 lg:right-0 lg:-mr-16 xl:-mr-28 lg:h-full lg:w-3/5">
        <img data-hero-photo src="{{ asset('images/hero-scissors.webp') }}" alt="Gunting cukur profesional STUDIO Grooming"
            class="absolute inset-0 w-full h-full object-contain p-6 lg:p-12">
        <div class="absolute inset-0 bg-gradient-to-t from-base-black to-transparent lg:bg-gradient-to-r lg:from-base-black lg:via-transparent lg:via-20% lg:to-transparent"></div>
    </div>

    <!-- Text column -->
    <div class="relative z-10 flex-1 flex flex-col justify-center px-6 py-14 lg:py-0 lg:w-1/2">
        <h1 class="font-display font-bold uppercase text-white leading-[0.85] tracking-tighter text-[clamp(2.75rem,10vw,6rem)] lg:text-[clamp(2.25rem,5vw,4rem)] drop-shadow-[0_4px_24px_rgba(0,0,0,0.6)]">
            <span class="block overflow-hidden"><span data-hero-anim data-hero-line class="block">Presisi</span></span>
            <span class="block overflow-hidden"><span data-hero-anim data-hero-line class="block">Di Atas</span></span>
            <span class="block overflow-hidden"><span data-hero-anim data-hero-line class="block">Segalanya</span></span>
        </h1>
        <div data-hero-anim data-hero-sub class="text-white mt-8 max-w-md">
            <p class="text-lg md:text-xl font-light leading-relaxed mb-8">Grooming modern yang berfokus pada arsitektur, simetri, dan eksekusi tanpa cacat. Tanpa distraksi.</p>
            <a data-hero-anim data-hero-cta data-magnetic href="{{ route('book.create') }}"
                class="group inline-flex items-center gap-3 border border-white text-white px-8 py-4 uppercase tracking-widest text-sm font-medium hover:bg-white hover:text-base-black transition-colors duration-300 cursor-pointer">
                Pesan Kursi
                <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" />
                    <path d="M13 6l6 6-6 6" />
                </svg>
            </a>
        </div>
    </div>

    <!-- Scroll cue -->
    <div data-hero-anim data-hero-scroll class="relative z-10 hidden md:flex justify-center pb-6">
        <div class="flex flex-col items-center gap-2 text-white/60 text-[10px] uppercase tracking-[0.3em]">
            <span>Scroll</span>
            <span class="w-px h-8 bg-white/40 motion-safe:animate-bounce"></span>
        </div>
    </div>
</section>

<!-- Intro / Manifesto -->
<div class="px-6 py-24 md:py-32 border-b border-base-line">
    <div class="max-w-3xl mx-auto text-center" data-reveal-group>
        <span data-reveal class="block text-xs uppercase tracking-[0.3em] text-gray-500 mb-8">Filosofi</span>
        <p data-reveal class="font-display text-2xl md:text-4xl leading-snug tracking-tight">
            Kami percaya bahwa memotong rambut adalah sebuah seni arsitektur. Dengan membuang hal yang tidak perlu, kami berfokus sepenuhnya pada struktur dan bentuk rambut Anda.
        </p>
    </div>
</div>

<!-- Value points -->
<div class="px-6 py-20 md:py-28 border-b border-base-line">
    <div class="max-w-5xl mx-auto grid sm:grid-cols-3 gap-12" data-reveal-group>
        <div data-reveal>
            <span class="block text-xs uppercase tracking-[0.3em] text-gray-400 mb-3">01</span>
            <h3 class="font-display text-xl font-bold uppercase tracking-tight mb-2">Presisi</h3>
            <p class="text-gray-600 font-light leading-relaxed">Setiap potongan diukur dengan simetri dan struktur wajah Anda.</p>
        </div>
        <div data-reveal>
            <span class="block text-xs uppercase tracking-[0.3em] text-gray-400 mb-3">02</span>
            <h3 class="font-display text-xl font-bold uppercase tracking-tight mb-2">Konsultasi</h3>
            <p class="text-gray-600 font-light leading-relaxed">Diskusi personal sebelum setiap sesi untuk hasil yang sesuai.</p>
        </div>
        <div data-reveal>
            <span class="block text-xs uppercase tracking-[0.3em] text-gray-400 mb-3">03</span>
            <h3 class="font-display text-xl font-bold uppercase tracking-tight mb-2">Reservasi</h3>
            <p class="text-gray-600 font-light leading-relaxed">Wajib reservasi untuk menjaga kualitas dan waktu setiap pelanggan.</p>
        </div>
    </div>
</div>

<!-- Closing CTA -->
<div class="px-6 py-24 md:py-32 bg-base-black text-white text-center" data-reveal-group>
    <h2 data-reveal class="font-display text-3xl md:text-5xl font-bold uppercase tracking-tight mb-8">Siap Untuk Tampil Presisi?</h2>
    <a data-reveal data-magnetic href="{{ route('book.create') }}"
        class="inline-block border border-white px-10 py-4 uppercase tracking-widest text-sm font-medium hover:bg-white hover:text-base-black transition-colors duration-300">
        Pesan Kursi Sekarang</a>
</div>
@endsection
