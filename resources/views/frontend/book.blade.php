@extends('layouts.app')

@php
    $serviceOptions = $services->map(fn ($s) => [
        'id' => (string) $s->id,
        'name' => $s->name,
        'price' => (float) $s->price,
        'duration' => $s->duration,
    ])->values()->all();

    $barberOptions = $barbers->map(fn ($b) => [
        'id' => (string) $b->id,
        'name' => $b->name,
    ])->values()->all();

    $bookingFormPayload = [
        'services' => $serviceOptions,
        'barbers' => $barberOptions,
        'old' => [
            'serviceId' => (string) old('service_id', ''),
            'barberId' => (string) request('barber', old('barber_id', '')),
            'date' => (string) old('appointment_date', ''),
            'time' => (string) old('start_time', ''),
        ],
    ];
@endphp

@section('content')
{{-- JSON lives in a script tag (not an HTML attribute) so it can never collide with attribute-quote parsing. --}}
<script type="application/json" id="booking-form-data">@json($bookingFormPayload)</script>

<div class="flex flex-col md:flex-row min-h-[90vh]" x-data="bookingForm()">
    <!-- Left Side: Sticky Intro + Live Summary -->
    <div class="w-full md:w-1/3 bg-base-black text-white px-6 py-24 border-r border-base-black relative flex-col justify-between hidden md:flex">
        <div>
            <h1 class="text-6xl font-display font-bold uppercase tracking-tight leading-[0.9] mb-8">Amankan<br>Sesi<br>Anda</h1>
            <p class="font-light text-gray-400">Silakan lengkapi detail Anda di bawah ini. Kami beroperasi secara eksklusif dengan janji temu untuk memastikan kualitas dan presisi.</p>
        </div>

        <div class="mt-16 pt-8 border-t border-gray-800">
            <h3 class="text-xs uppercase tracking-widest text-gray-500 mb-6">Ringkasan Sesi</h3>
            <dl class="space-y-4 text-sm">
                <div class="flex justify-between gap-4">
                    <dt class="text-gray-500 uppercase tracking-wide">Layanan</dt>
                    <dd class="text-right" x-text="selectedService ? selectedService.name : '—'"></dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-gray-500 uppercase tracking-wide">Barber</dt>
                    <dd class="text-right" x-text="selectedBarber ? selectedBarber.name : 'Siapa saja'"></dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-gray-500 uppercase tracking-wide">Jadwal</dt>
                    <dd class="text-right" x-text="(date || '—') + (time ? ' &middot; ' + time : '')"></dd>
                </div>
                <div class="flex justify-between gap-4 pt-4 border-t border-gray-800">
                    <dt class="text-gray-500 uppercase tracking-wide">Estimasi Biaya</dt>
                    <dd class="text-right font-display text-xl" x-text="formattedPrice"></dd>
                </div>
            </dl>
        </div>

        <div class="uppercase tracking-widest text-xs text-gray-500 mt-16">
            Kebijakan pembatalan berlaku dalam kurun 24 jam.
        </div>
    </div>

    <!-- Right Side: The Form -->
    <div class="w-full md:w-2/3 bg-base-white px-6 py-16 md:py-24 flex items-center justify-center">
        <div class="w-full max-w-2xl">
            <div class="md:hidden mb-10">
                <h1 class="text-5xl font-display font-bold uppercase tracking-tight leading-none mb-4">Amankan Sesi</h1>
                <p class="font-light text-gray-500">Silakan lengkapi detail Anda di bawah ini.</p>
                <p class="mt-4 text-sm uppercase tracking-widest border-t border-gray-200 pt-4" x-show="selectedService || date">
                    <span x-text="selectedService ? selectedService.name : ''"></span>
                    <span x-show="selectedService && date"> &middot; </span>
                    <span x-text="date"></span>
                    <span class="float-right font-display text-base" x-text="formattedPrice"></span>
                </p>
            </div>

            <form action="{{ route('book.store') }}" method="POST">
                @csrf

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-600 p-6 mb-12 text-sm uppercase tracking-widest">
                        <ul class="list-disc pl-5 space-y-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="space-y-12">
                    <!-- Selects -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-8">
                        <div class="border-b border-base-black pb-2 focus-within:border-b-2 transition-[border] duration-200">
                            <label for="service_id" class="block text-xs uppercase tracking-widest text-gray-500 mb-2">Pilihan Layanan</label>
                            <select id="service_id" name="service_id" x-model="serviceId"
                                class="select-plain w-full bg-transparent text-xl focus:outline-none appearance-none cursor-pointer pr-6">
                                <option value="">-- Pilih --</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}">{{ $service->name }} ({{ $service->duration }}mnt)</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="border-b border-base-black pb-2 focus-within:border-b-2 transition-[border] duration-200">
                            <label for="barber_id" class="block text-xs uppercase tracking-widest text-gray-500 mb-2">Pilihan Barber</label>
                            <select id="barber_id" name="barber_id" x-model="barberId"
                                class="select-plain w-full bg-transparent text-xl focus:outline-none appearance-none cursor-pointer pr-6">
                                <option value="">-- Siapa Saja --</option>
                                @foreach($barbers as $barber)
                                    <option value="{{ $barber->id }}">{{ $barber->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Date -->
                    <div class="border-b border-base-black pb-2 focus-within:border-b-2 transition-[border] duration-200">
                        <label for="appointment_date" class="block text-xs uppercase tracking-widest text-gray-500 mb-2">Tanggal</label>
                        <input id="appointment_date" type="date" name="appointment_date" x-model="date" min="{{ date('Y-m-d') }}" class="w-full bg-transparent text-xl focus:outline-none cursor-pointer">
                    </div>

                    <!-- Time slots -->
                    <div>
                        <label class="block text-xs uppercase tracking-widest text-gray-500 mb-3">Waktu <span class="normal-case text-gray-400">(09.00 &ndash; 21.00)</span></label>

                        <p x-show="!barberId || !date" class="text-sm text-gray-400">Pilih barber dan tanggal terlebih dahulu.</p>

                        <div x-show="barberId && date">
                            <p x-show="loadingSlots" class="text-sm text-gray-400">Memuat jadwal tersedia&hellip;</p>

                            <div x-show="!loadingSlots" class="grid grid-cols-3 sm:grid-cols-4 gap-2">
                                <template x-for="slot in timeSlots" :key="slot.value">
                                    <button type="button" @click="selectTime(slot)" :disabled="slot.disabled"
                                        :class="time === slot.value
                                            ? 'bg-base-black text-white border-base-black'
                                            : slot.disabled
                                                ? 'border-base-line text-gray-300 bg-base-gray cursor-not-allowed line-through'
                                                : 'border-base-line text-base-black hover:border-base-black'"
                                        class="border px-3 py-2.5 text-sm tracking-wide transition-colors duration-200"
                                        x-text="slot.label"></button>
                                </template>
                            </div>

                            <p x-show="!loadingSlots && timeSlots.length === 0" class="text-sm text-gray-400">Tidak ada jam tersedia untuk layanan ini pada tanggal tersebut.</p>
                        </div>

                        <input type="hidden" id="start_time" name="start_time" x-model="time">
                    </div>

                    <!-- Personal Info -->
                    <div class="grid grid-cols-1 gap-12 md:gap-8 pt-8">
                        <div class="border-b border-base-black pb-2 focus-within:border-b-2 transition-[border] duration-200">
                            <label for="customer_name" class="block text-xs uppercase tracking-widest text-gray-500 mb-2">Nama Lengkap</label>
                            <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name') }}" autocomplete="name" placeholder="Masukkan nama" class="w-full bg-transparent text-xl focus:outline-none placeholder-gray-300">
                        </div>

                        <div class="border-b border-base-black pb-2 focus-within:border-b-2 transition-[border] duration-200">
                            <label for="customer_phone" class="block text-xs uppercase tracking-widest text-gray-500 mb-2">Nomor Telepon</label>
                            <input id="customer_phone" type="tel" name="customer_phone" value="{{ old('customer_phone') }}" autocomplete="tel" placeholder="Masukkan nomor telepon" class="w-full bg-transparent text-xl focus:outline-none placeholder-gray-300">
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="pt-8">
                        <button type="submit" data-magnetic class="w-full bg-base-black text-white font-bold text-lg uppercase tracking-widest py-6 px-8 hover-invert border border-base-black cursor-pointer group flex justify-between items-center transition inline-block">
                            <span>Konfirmasi Sesi</span>
                            <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14" />
                                <path d="M13 6l6 6-6 6" />
                            </svg>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
