@extends('layouts.app')

@section('content')
    <div class="flex flex-col md:flex-row min-h-[90vh]">
        <!-- Left Side -->
        <div
            class="w-full md:w-1/2 bg-base-paper px-6 py-24 md:py-32 border-r border-base-black flex flex-col justify-between" data-reveal-group>
            <div>
                <h1 data-reveal
                    class="text-[3.5rem] md:text-[8rem] font-display font-bold leading-[0.85] tracking-tighter uppercase mb-12">
                    Hubungi<br>Kami</h1>

                <div class="space-y-12">
                    <div data-reveal>
                        <h3 class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-2">Lokasi</h3>
                        <p class="text-2xl font-light">Jl. Jamrud 2 No. 19 PPS<br>Gresik, Jawa Timur</p>
                    </div>

                    <div data-reveal>
                        <h3 class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-2">Kontak</h3>
                        <p class="text-2xl font-light">(+62) 856-0782-5590<br>hello@studiogrooming.com</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Contact Form -->
        <div class="w-full md:w-1/2 bg-base-white px-6 py-24 md:py-32 flex items-center justify-center">
            <div class="w-full max-w-xl" data-reveal-group>
                <h2 data-reveal class="text-4xl font-display font-bold uppercase tracking-tight mb-12">Kirim Pesan</h2>
                <form class="space-y-12">
                    <div data-reveal class="border-b border-base-black pb-2 focus-within:border-b-2 transition-[border] duration-200">
                        <label for="contact_name" class="block text-xs uppercase tracking-widest text-gray-500 mb-2">Nama</label>
                        <input id="contact_name" type="text" name="name" autocomplete="name"
                            class="w-full bg-transparent text-xl focus:outline-none placeholder-gray-300">
                    </div>

                    <div data-reveal class="border-b border-base-black pb-2 focus-within:border-b-2 transition-[border] duration-200">
                        <label for="contact_email" class="block text-xs uppercase tracking-widest text-gray-500 mb-2">Email</label>
                        <input id="contact_email" type="email" name="email" autocomplete="email"
                            class="w-full bg-transparent text-xl focus:outline-none placeholder-gray-300">
                    </div>

                    <div data-reveal class="border-b border-base-black pb-2 focus-within:border-b-2 transition-[border] duration-200">
                        <label for="contact_message" class="block text-xs uppercase tracking-widest text-gray-500 mb-2">Pesan</label>
                        <textarea id="contact_message" name="message" rows="4"
                            class="w-full bg-transparent text-xl focus:outline-none placeholder-gray-300 resize-none"></textarea>
                    </div>

                    <div data-reveal class="pt-8">
                        <button type="button" data-magnetic
                            class="w-full bg-base-black text-white font-bold text-lg uppercase tracking-widest py-6 px-8 hover-invert border border-base-black cursor-pointer transition inline-block">
                            Kirim Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection