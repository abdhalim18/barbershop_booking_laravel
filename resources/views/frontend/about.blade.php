@extends('layouts.app')

@section('content')
    <div class="px-6 py-24 md:py-32 max-w-3xl mx-auto text-center" data-reveal-group>
        <span data-reveal class="block text-xs uppercase tracking-[0.3em] text-gray-500 mb-6">Tentang Kami</span>
        <h1 data-reveal class="text-4xl md:text-6xl font-display font-bold leading-tight tracking-tight uppercase mb-6">
            Sang Capster</h1>
        <p data-reveal class="text-lg md:text-xl font-light leading-relaxed text-gray-600">Keahlian kami dilatih dengan
            prinsip struktural desain rambut. Presisi, geometri, dan konsultasi personal menjadi fondasi dari setiap
            sesi.</p>
    </div>

    <div class="px-6 pb-24 md:pb-32">
        @if($barbers->isEmpty())
            <div class="max-w-3xl mx-auto py-24 text-center border border-base-line">
                <p class="font-display text-2xl text-gray-400">Pembaruan Basis Data</p>
            </div>
        @else
            <div class="max-w-5xl mx-auto grid sm:grid-cols-2 gap-6" data-reveal-group>
                @foreach($barbers as $barber)
                    <div data-reveal
                        class="group border border-base-line p-8 md:p-10 hover:border-base-black transition-colors duration-300">
                        <div
                            class="w-12 h-12 rounded-full bg-base-black text-white flex items-center justify-center font-display text-lg mb-6">
                            {{ strtoupper(substr($barber->name, 0, 1)) }}</div>
                        <h2 class="text-2xl md:text-3xl font-display font-bold uppercase tracking-tight mb-3">
                            {{ $barber->name }}</h2>
                        <p class="text-base text-gray-600 font-light leading-relaxed mb-6">{{ $barber->bio }}</p>
                        <a href="{{ route('book.create') }}?barber={{ $barber->id }}"
                            class="inline-flex items-center gap-2 text-sm uppercase tracking-widest font-medium border-b border-base-black pb-1 group-hover:gap-3 transition-all duration-300">
                            Reservasi {{ explode(' ', $barber->name)[0] }}
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14" />
                                <path d="M13 6l6 6-6 6" />
                            </svg>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection