<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Riwayat Pesanan Anda') }}
        </h2>
    </x-slot>

    {{-- Latar Belakang Halaman --}}
    <div class="py-12 bg-slate-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Card Utama Riwayat Pesanan --}}
            <div class="bg-slate-800 overflow-hidden shadow-xl sm:rounded-xl p-6 text-white">
                
                <h3 class="text-2xl font-bold mb-6 text-pink-200">Daftar Pesanan Sebelumnya</h3>

                @forelse ($orders as $order)
                    {{-- Card per Pesanan --}}
                    <div class="bg-slate-700 rounded-lg shadow-md mb-6 p-5 border border-pink-700">
                        <div class="flex justify-between items-start mb-3 border-b border-pink-700 pb-3">
                            <div>
                                <h4 class="text-lg font-bold text-white">Pesanan #{{ $order->id }} (Meja {{ $order->table_number ?? '-' }})</h4>
                                <p class="text-sm text-pink-200">Tanggal: {{ $order->created_at->format('d M Y H:i') }}</p>
                            </div>
                            
                            {{-- Badge Status --}}
                            @php
                                $statusClasses = [
                                    'completed' => 'bg-green-600 text-green-100',
                                    'pending' => 'bg-yellow-600 text-yellow-100',
                                    'cancelled' => 'bg-red-600 text-red-100',
                                ];
                                $currentStatus = strtolower($order->status);
                            @endphp
                            <span class="px-3 py-1 text-sm font-semibold rounded-full self-start {{ $statusClasses[$currentStatus] ?? 'bg-gray-600 text-white' }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>

                        <h5 class="font-semibold text-pink-300 mb-2">Item:</h5>
                        <ul class="list-disc ml-5 space-y-1 text-sm text-white">
                            @foreach ($order->orderItems as $item)
                                <li>
                                    {{ $item->menu->name ?? 'Menu Dihapus' }} ({{ $item->quantity }}x) - 
                                    <span class="text-green-400">Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}</span>
                                </li>
                            @endforeach
                        </ul>
                        
                        <div class="mt-4 pt-3 border-t border-pink-700">
                            <p class="text-xl font-bold text-right">
                                TOTAL: <span class="text-green-400">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10">
                        <p class="text-lg text-pink-200">Anda belum memiliki riwayat pesanan.</p>
                        {{-- Tombol diubah ke bg-pink-700 dan hover-pink-800 --}}
                        <a href="{{ route('user.menus.index') }}" class="mt-4 inline-block px-4 py-2 bg-pink-700 text-white font-semibold rounded-lg hover:bg-pink-800 transition duration-300">
                            Pesan Sekarang
                        </a>
                    </div>
                @endforelse
                
            </div>
        </div>
    </div>
</x-app-layout>