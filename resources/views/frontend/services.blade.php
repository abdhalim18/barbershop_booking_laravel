@extends('layouts.app')

@section('content')
    <div class="px-6 py-24 md:py-32 max-w-3xl mx-auto text-center" data-reveal-group>
        <span data-reveal class="block text-xs uppercase tracking-[0.3em] text-gray-500 mb-6">Layanan Kami</span>
        <h1 data-reveal class="text-4xl md:text-6xl font-display font-bold leading-tight tracking-tight uppercase mb-6">
            Presisi di Setiap Detail</h1>
        <p data-reveal class="text-lg md:text-xl font-light leading-relaxed text-gray-600">Semua layanan termasuk cuci
            &amp; penataan rambut.</p>
    </div>

    <div class="px-6 pb-24 md:pb-32">
        @if($services->isEmpty())
            <div class="max-w-3xl mx-auto py-24 text-center border border-base-line">
                <p class="font-display text-2xl text-gray-400">Pembaruan Basis Data</p>
            </div>
        @else
            <div class="max-w-5xl mx-auto grid sm:grid-cols-2 gap-6" data-reveal-group>
                @foreach($services as $service)
                    <div data-reveal
                        class="group flex flex-col border border-base-line p-8 hover:border-base-black transition-colors duration-300">
                        <div class="flex items-start justify-between gap-4 mb-4">
                            <h2 class="text-2xl font-display font-bold uppercase tracking-tight">{{ $service->name }}</h2>
                            <span
                                class="shrink-0 text-xs uppercase tracking-widest text-gray-500 border border-base-line px-3 py-1.5 whitespace-nowrap">{{ $service->duration }}
                                mnt</span>
                        </div>
                        <p class="flex-grow text-base text-gray-600 font-light leading-relaxed mb-6">
                            {{ $service->description }}</p>
                        <div class="flex items-center justify-between pt-6 border-t border-base-line">
                            <span class="text-2xl font-display font-bold">Rp{{ number_format($service->price, 0, ',', '.') }}</span>
                            <a href="{{ route('book.create') }}"
                                class="inline-flex items-center gap-2 text-sm uppercase tracking-widest font-medium group-hover:gap-3 transition-all duration-300">
                                Pesan
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14" />
                                    <path d="M13 6l6 6-6 6" />
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection