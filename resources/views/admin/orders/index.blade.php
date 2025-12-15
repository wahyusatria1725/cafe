<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Manajemen Pesanan') }}
        </h2>
    </x-slot>

    {{-- Gunakan bg-slate-900 --}}
    <div class="py-12 bg-slate-900">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="bg-green-500 text-white p-4 rounded-lg mb-6 shadow-md">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Card Utama dengan Warna Biru Tua Sedang --}}
            <div class="bg-slate-800 overflow-hidden shadow-xl sm:rounded-xl p-6">
                
                <div class="overflow-x-auto">
                    {{-- Table --}}
                    <table class="min-w-full divide-y divide-slate-700">
                        <thead>
                            <tr>
                                {{-- Header Tabel (Warna Biru Tua Gelap & Teks Pink) --}}
                                <th class="px-6 py-3 text-left text-xs font-medium text-pink-100 uppercase tracking-wider bg-slate-900">
                                    ID PESANAN
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-pink-100 uppercase tracking-wider bg-slate-900">
                                    PELANGGAN
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-pink-100 uppercase tracking-wider bg-slate-900">
                                    NOMOR MEJA
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-pink-100 uppercase tracking-wider bg-slate-900">
                                    TOTAL HARGA
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-pink-100 uppercase tracking-wider bg-slate-900">
                                    STATUS
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-pink-100 uppercase tracking-wider bg-slate-900">
                                    WAKTU PESAN
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-pink-100 uppercase tracking-wider bg-slate-900">
                                    AKSI
                                </th>
                            </tr>
                        </thead>
                        
                        {{-- Isi Tabel --}}
                        <tbody class="divide-y divide-slate-700">
                            @forelse ($orders as $order)
                                {{-- Background baris diubah ke slate-800 dan hover-slate-700 --}}
                                <tr class="bg-slate-800 hover:bg-slate-700 transition duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-white">
                                        {{ $order->id }}
                                    </td>
                                    {{-- Teks diubah ke pink-200 --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-pink-200">
                                        {{ $order->user->name ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                                        {{ $order->table_number ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-green-400">
                                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        {{-- Badge Status --}}
                                        @php
                                            $statusClasses = [
                                                'completed' => 'bg-green-600 text-green-100',
                                                'pending' => 'bg-yellow-600 text-yellow-100',
                                                'cancelled' => 'bg-red-600 text-red-100',
                                            ];
                                            $currentStatus = strtolower($order->status);
                                        @endphp
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClasses[$currentStatus] ?? 'bg-gray-600 text-white' }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    {{-- Teks diubah ke pink-200 --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-pink-200">
                                        {{ $order->created_at->format('d M Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium flex items-center justify-end space-x-3">
                                        {{-- Link Lihat Detail --}}
                                        <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-400 hover:text-blue-300 transition duration-150">
                                            Lihat Detail
                                        </a>

                                        {{-- Dropdown Status --}}
                                        <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="inline-flex">
                                            @csrf
                                            @method('PUT')
                                            {{-- Dropdown diubah ke pink --}}
                                            <select name="status" onchange="this.form.submit()" class="bg-slate-900 border border-pink-700 text-white text-sm rounded-lg focus:ring-pink-500 focus:border-pink-500 p-1.5 transition duration-150 ease-in-out">
                                                <option value="pending" @if($currentStatus === 'pending') selected @endif>Pending</option>
                                                <option value="completed" @if($currentStatus === 'completed') selected @endif>Completed</option>
                                                <option value="cancelled" @if($currentStatus === 'cancelled') selected @endif>Cancelled</option>
                                            </select>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    {{-- Teks notif diubah ke pink-400 --}}
                                    <td colspan="7" class="px-6 py-10 text-center text-lg text-pink-400">
                                        Belum ada pesanan yang masuk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>