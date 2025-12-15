<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Selamat Datang di WHYBurjo') }}
        </h2>
    </x-slot>

    {{-- Latar Belakang Halaman --}}
    <div class="py-12 bg-slate-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Welcome Card Aksen Pink/Blue --}}
            <div class="bg-slate-700/80 overflow-hidden shadow-2xl sm:rounded-3xl p-8 mb-10 border-b-4 border-pink-700">
                <div class="flex items-center justify-between">
                    <h1 class="text-3xl font-extrabold text-white"> 
                        Selamat Menikmati, {{ Auth::user()->name }}! ☕
                    </h1>
                    <p class="text-lg text-pink-100 hidden md:block">
                        Siap untuk menemukan kopi terbaik hari ini?
                    </p>
                </div>
            </div>
            
            {{-- Bagian Aksi Cepat (Quick Actions) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                {{-- Card 1: LIHAT MENU & PESAN --}}
                <a href="{{ route('user.menus.index') }}" 
                   class="transform transition duration-500 hover:scale-[1.03] block">
                    {{-- Card diubah ke slate-800 dan border pink-700, teks pink-400/200 --}}
                    <div class="bg-slate-800 p-8 rounded-2xl shadow-xl hover:shadow-2xl border-l-8 border-pink-700 flex items-center space-x-6 h-full">
                        <div class="text-pink-400 text-6xl">📋</div> 
                        <div>
                            <h3 class="text-3xl font-bold text-white mb-2">Lihat Menu & Pesan</h3>
                            <p class="text-pink-200">
                                Jelajahi berbagai pilihan kopi dan makanan kami. Langsung pesan dari meja Anda!
                            </p>
                            <span class="text-pink-400 font-semibold mt-2 inline-block transition duration-300 hover:text-pink-300">
                                Mulai Pesan Sekarang &rarr;
                            </span>
                        </div>
                    </div>
                </a>

                {{-- Card 2: RIWAYAT PESANAN --}}
                <a href="{{ route('user.orders.history') }}" 
                   class="transform transition duration-500 hover:scale-[1.03] block">
                    {{-- Card diubah ke slate-800 dan border pink-700, teks pink-400/200 --}}
                    <div class="bg-slate-800 p-8 rounded-2xl shadow-xl hover:shadow-2xl border-l-8 border-pink-700 flex items-center space-x-6 h-full">
                         <div class="text-pink-400 text-6xl">📜</div> 
                        <div>
                            <h3 class="text-3xl font-bold text-white mb-2">Riwayat Pesanan</h3>
                            <p class="text-pink-200">
                                Cek kembali pesanan Anda yang sebelumnya. Cepat dan mudah untuk memesan ulang.
                            </p>
                            <span class="text-pink-400 font-semibold mt-2 inline-block transition duration-300 hover:text-pink-300">
                                Lihat Histori &rarr;
                            </span>
                        </div>
                    </div>
                </a>

            </div>

            {{-- Promo / Quotes (Tambahan Pemanis) --}}
            <div class="mt-10 p-6 bg-slate-700 rounded-xl shadow-lg text-center">
                <p class="text-xl italic text-pink-100">
                    "Hidup itu seperti kopi, pahit manisnya harus dinikmati."
                </p>
            </div>

        </div>
    </div>
</x-app-layout>