<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Manajemen Menu') }}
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
                
                {{-- Tombol Tambah Menu --}}
                <div class="flex justify-end mb-6">
                    {{-- Tombol diubah ke bg-pink-700 dan hover-pink-800 --}}
                    <a href="{{ route('admin.menus.create') }}" class="px-4 py-2 bg-pink-700 text-white font-semibold rounded-lg shadow-md hover:bg-pink-800 transition duration-300">
                        {{ __('TAMBAH MENU BARU') }}
                    </a>
                </div>

                <div class="overflow-x-auto">
                    {{-- Table --}}
                    <table class="min-w-full divide-y divide-slate-700">
                        <thead>
                            <tr>
                                {{-- Header Tabel (Warna Biru Tua Gelap & Teks Pink) --}}
                                <th class="px-6 py-3 text-left text-xs font-medium text-pink-100 uppercase tracking-wider bg-slate-900">
                                    NAMA
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-pink-100 uppercase tracking-wider bg-slate-900">
                                    DESKRIPSI
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-pink-100 uppercase tracking-wider bg-slate-900">
                                    HARGA
                                </th>
                            
                                <th class="px-6 py-3 text-right text-xs font-medium text-pink-100 uppercase tracking-wider bg-slate-900">
                                    AKSI
                                </th>
                            </tr>
                        </thead>
                        
                        {{-- Isi Tabel --}}
                        <tbody class="divide-y divide-slate-700">
                            @forelse ($menus as $menu)
                                {{-- Background baris diubah ke slate-800 dan hover-slate-700 --}}
                                <tr class="bg-slate-800 hover:bg-slate-700 transition duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-white">
                                        {{ $menu->name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-pink-200">
                                        {{ Str::limit($menu->description, 50) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-green-400">
                                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                                    </td>
                                   
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ route('admin.menus.edit', $menu) }}" class="text-blue-400 hover:text-blue-300 transition duration-150 mr-3">
                                            Edit
                                        </a>
                                        
                                        {{-- Tombol Hapus --}}
                                        <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-400 hover:text-red-300 transition duration-150">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    {{-- Teks notif diubah ke pink-400 --}}
                                    <td colspan="5" class="px-6 py-10 text-center text-lg text-pink-400">
                                        Belum ada menu yang ditambahkan.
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