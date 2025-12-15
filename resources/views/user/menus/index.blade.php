<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Menu WHYBurjo') }}
        </h2>
    </x-slot>

    {{-- Latar Belakang Halaman --}}
    <div class="py-12 bg-slate-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="bg-green-500 text-white p-4 rounded-lg mb-6 shadow-md">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Tambahkan Alert Error --}}
            @if (session('error'))
                <div class="bg-red-500 text-white p-4 rounded-lg mb-6 shadow-md">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Card Utama Pemesanan dengan Warna Biru Tua Sedang --}}
            <div class="bg-slate-800 overflow-hidden shadow-xl sm:rounded-xl p-6 text-white">
                <form id="order-form" action="{{ route('user.orders.place') }}" method="POST">
                    @csrf
                    
                    {{-- Input Nomor Meja --}}
                    <div class="mb-6 max-w-sm">
                        <label for="table_number" class="block text-sm font-medium text-pink-200 mb-2">Nomor Meja Anda:</label>
                        {{-- Input diubah ke bg-slate-700, border-pink-700, placeholder-pink-400, focus-pink-500 --}}
                        <input type="text" id="table_number" name="table_number" required
                               class="block w-full bg-slate-700 border-pink-700 text-white placeholder-pink-400 focus:ring-pink-500 focus:border-pink-500 rounded-md shadow-sm"
                               placeholder="Contoh: Meja 1, A5"
                               value="{{ old('table_number') }}">
                        @error('table_number')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <h3 class="text-xl font-bold mb-4 text-pink-200">Pilih Pesanan Anda:</h3>
                    
                    {{-- Daftar Menu dalam Grid --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                        @forelse ($menus as $menu)
                            {{-- Card Menu diubah ke bg-slate-700 --}}
                            <div class="bg-slate-700 rounded-lg shadow-lg overflow-hidden transition duration-300 hover:shadow-2xl">
                                @if ($menu->image)
                                    <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-full h-40 object-cover">
                                @else
                                    {{-- Placeholder diubah ke bg-slate-900, text-pink-400 --}}
                                    <div class="w-full h-40 bg-slate-900 flex items-center justify-center text-pink-400 text-lg font-semibold">No Image</div>
                                @endif
                                
                                <div class="p-4">
                                    <h4 class="text-lg font-bold text-white mb-1 truncate">{{ $menu->name }}</h4>
                                    <p class="text-xs text-pink-200 mb-2">{{ Str::limit($menu->description, 50) }}</p>
                                    <p class="text-xl font-bold text-green-400 mb-3">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                                    
                                    {{-- Input Jumlah Pesanan SELALU MUNCUL (Tanpa Pengecekan Ketersediaan) --}}
                                    <div class="flex items-center justify-between">
                                        <label for="quantity_{{ $menu->id }}" class="text-sm text-pink-200">Jumlah:</label>
                                        <input type="number" id="quantity_{{ $menu->id }}" name="quantities[{{ $menu->id }}]" min="0" 
                                               value="{{ old('quantities.' . $menu->id, 0) }}"
                                               data-price="{{ $menu->price }}"
                                               data-menu-id="{{ $menu->id }}"
                                               class="menu-quantity w-20 p-1 text-center bg-slate-900 border border-pink-700 text-white rounded-md focus:ring-pink-500 focus:border-pink-500">
                                    </div>
                                    {{-- END Perubahan --}}
                                </div>
                            </div>
                        @empty
                            <p class="text-lg text-pink-400 col-span-full">Belum ada menu yang tersedia saat ini.</p>
                        @endforelse
                    </div>

                    <hr class="border-pink-700 my-8">

                    {{-- Total Harga dan Tombol Pesan --}}
                    <div class="flex justify-between items-center mt-6">
                        <div class="text-2xl font-bold text-white">
                            Total Harga: <span id="total-price" class="text-green-400">Rp 0</span>
                        </div>
                        {{-- Tombol diubah ke bg-pink-700 dan hover-pink-800 --}}
                        <button type="submit" class="px-8 py-3 bg-pink-700 text-white font-bold rounded-lg shadow-md hover:bg-pink-800 transition duration-300 transform hover:scale-105">
                            PESAN SEKARANG
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Script KRITIS untuk memformat data ke 'items' (Tidak diubah, karena fungsinya benar) --}}
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('order-form');
            const quantityInputs = document.querySelectorAll('.menu-quantity');
            const totalPriceElement = document.getElementById('total-price');

            // Fungsi perhitungan total harga (fungsionalitas tampilan)
            function calculateTotal() {
                let total = 0;
                quantityInputs.forEach(input => {
                    const price = parseFloat(input.getAttribute('data-price'));
                    const quantity = parseInt(input.value) || 0;
                    total += price * quantity;
                });
                totalPriceElement.textContent = 'Rp ' + total.toLocaleString('id-ID');
            }

            quantityInputs.forEach(input => {
                input.addEventListener('input', calculateTotal);
            });

            calculateTotal(); 
            
            // FUNGSI KRITIS: Mengubah format data dari 'quantities' ke 'items'
            form.addEventListener('submit', function (e) {
                // Hapus semua input 'items' yang mungkin ada dari submit sebelumnya
                form.querySelectorAll('input[name^="items"]').forEach(input => input.remove());

                let itemIndex = 0;
                let hasOrder = false;

                quantityInputs.forEach(input => {
                    const quantity = parseInt(input.value);
                    const menuId = input.getAttribute('data-menu-id');

                    // Hanya proses item jika kuantitas > 0
                    if (quantity > 0) {
                        hasOrder = true;
                        
                        // Buat input tersembunyi untuk items[n][menu_id]
                        const menuIdInput = document.createElement('input');
                        menuIdInput.type = 'hidden';
                        menuIdInput.name = `items[${itemIndex}][menu_id]`;
                        menuIdInput.value = menuId;
                        form.appendChild(menuIdInput);

                        // Buat input tersembunyi untuk items[n][quantity]
                        const quantityInput = document.createElement('input');
                        quantityInput.type = 'hidden';
                        quantityInput.name = `items[${itemIndex}][quantity]`;
                        quantityInput.value = quantity;
                        form.appendChild(quantityInput);

                        itemIndex++;
                    }
                });

                // Jika tidak ada item yang dipesan, batalkan submit
                if (!hasOrder) {
                    e.preventDefault();
                    alert('Anda harus memesan minimal 1 item.');
                    return false;
                }
            });
        });
    </script>
    @endpush
</x-app-layout>