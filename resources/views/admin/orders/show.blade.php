<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Detail Pesanan #') . $order->id }}
        </h2>
    </x-slot>

    {{-- Gunakan bg-slate-900 --}}
    <div class="py-12 bg-slate-900">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Card Utama Detail Pesanan dengan Warna Biru Tua Sedang --}}
            <div class="bg-slate-800 overflow-hidden shadow-xl sm:rounded-xl p-6 text-white">

                {{-- Detail Pelanggan & Pesanan --}}
                <h3 class="text-xl font-bold mb-4 text-pink-200">Informasi Pesanan</h3>
                <p class="mb-1"><span class="font-semibold text-white">Pelanggan:</span> {{ $order->user->name ?? 'N/A' }}</p>
                <p class="mb-1"><span class="font-semibold text-white">Email:</span> {{ $order->user->email ?? 'N/A' }}</p>
                <p class="mb-1"><span class="font-semibold text-white">Nomor Meja:</span> {{ $order->table_number ?? '-' }}</p>
                
                <p class="mb-4">
                    <span class="font-semibold text-white">Status:</span> 
                    @php
                        $statusClasses = [
                            'completed' => 'bg-green-600 text-green-100',
                            'pending' => 'bg-yellow-600 text-yellow-100',
                            'cancelled' => 'bg-red-600 text-red-100',
                        ];
                        $currentStatus = strtolower($order->status);
                    @endphp
                    <span class="px-2 inline-flex text-sm leading-5 font-semibold rounded-full {{ $statusClasses[$currentStatus] ?? 'bg-gray-600 text-white' }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </p>
                
                <p class="mb-6"><span class="font-semibold text-white">Waktu Pesan:</span> {{ $order->created_at->format('d M Y H:i') }}</p>
                
                <hr class="border-slate-700 my-6">

                {{-- Detail Item Pesanan --}}
                <h3 class="text-xl font-bold mb-4 text-pink-200">Detail Item Pesanan</h3>

                <div class="overflow-x-auto">
                    {{-- Table --}}
                    <table class="min-w-full divide-y divide-slate-700">
                        <thead>
                            <tr>
                                {{-- Header Tabel (Warna Biru Tua Gelap & Teks Pink) --}}
                                <th class="px-6 py-3 text-left text-xs font-medium text-pink-100 uppercase tracking-wider bg-slate-900">
                                    MENU
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-pink-100 uppercase tracking-wider bg-slate-900">
                                    KUANTITAS
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-pink-100 uppercase tracking-wider bg-slate-900">
                                    HARGA SATUAN
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-pink-100 uppercase tracking-wider bg-slate-900">
                                    SUBTOTAL
                                </th>
                            </tr>
                        </thead>
                        
                        {{-- Isi Tabel --}}
                        <tbody class="divide-y divide-slate-700">
                            @foreach ($order->orderItems as $item)
                                {{-- Background baris diubah ke slate-800 dan hover-slate-700 --}}
                                <tr class="bg-slate-800 hover:bg-slate-700 transition duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-white">
                                        {{ $item->menu->name ?? 'Menu Dihapus' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-pink-200">
                                        {{ $item->quantity }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white text-right">
                                        Rp {{ number_format($item->price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-green-400 text-right">
                                        Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                            
                            {{-- Baris Total --}}
                            <tr class="bg-slate-900/50">
                                <td colspan="3" class="px-6 py-4 text-lg font-bold text-right text-white">
                                    TOTAL KESELURUHAN:
                                </td>
                                <td class="px-6 py-4 text-lg font-bold text-right text-green-400">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Tombol Kembali --}}
                <div class="mt-6">
                    {{-- Tombol diubah ke bg-pink-700 dan hover-pink-800 --}}
                    <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 bg-pink-700 text-white font-semibold rounded-lg shadow-md hover:bg-pink-800 transition duration-300">
                        {{ __('Kembali ke Daftar Pesanan') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>