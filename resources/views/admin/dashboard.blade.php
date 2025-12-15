<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    {{-- Background halaman menjadi Biru Tua Gelap (bg-slate-900) --}}
    <div class="py-12 bg-slate-900"> 
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Welcome Card with Coffee Theme --}}
            {{-- Warna Card: slate-700/80, Teks Info: pink-100 --}}
            <div class="bg-slate-700/80 overflow-hidden shadow-xl sm:rounded-xl p-6 mb-8">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-bold text-white"> 
                        ☕ Selamat Datang di Dashboard Kedai Kopi Anda, Admin!
                    </h1>
                    <p class="text-sm text-pink-100">
                        Pantau kinerja penjualan real-time.
                    </p>
                </div>
            </div>

            {{-- START: CARD RINGKASAN DATA (Tema Slate/Pink) --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                {{-- Card 1: Total Revenue --}}
                {{-- Warna Card: slate-800, Border: pink-700, Teks Judul: pink-300, Ikon: pink-700 --}}
                <div class="bg-slate-800 p-6 rounded-xl shadow-lg border-l-4 border-pink-700 transition duration-300 hover:shadow-xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-semibold text-pink-300 uppercase tracking-wider">TOTAL REVENUE (NET)</h3>
                            <p class="text-3xl font-extrabold text-green-400 mt-1">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</p>
                        </div>
                        <div class="text-pink-700 text-4xl">💰</div>
                    </div>
                </div>
                
                {{-- Card 2: Total Pesanan --}}
                {{-- Warna Card: slate-800, Border: blue-600, Teks Judul: pink-300 --}}
                <div class="bg-slate-800 p-6 rounded-xl shadow-lg border-l-4 border-blue-600 transition duration-300 hover:shadow-xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-semibold text-pink-300 uppercase tracking-wider">TOTAL PESANAN</h3>
                            <p class="text-3xl font-extrabold text-blue-400 mt-1">{{ $totalOrders ?? 0 }}</p>
                        </div>
                        <div class="text-blue-600 text-4xl">📋</div>
                    </div>
                </div>
                
                {{-- Card 3: Pesanan Tertunda --}}
                {{-- Warna Card: slate-800, Border: yellow-600, Teks Judul: pink-300 --}}
                <div class="bg-slate-800 p-6 rounded-xl shadow-lg border-l-4 border-yellow-600 transition duration-300 hover:shadow-xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-semibold text-pink-300 uppercase tracking-wider">PESANAN PENDING</h3>
                            <p class="text-3xl font-extrabold text-yellow-400 mt-1">{{ $pendingOrders ?? 0 }}</p>
                        </div>
                        <div class="text-yellow-600 text-4xl">🕒</div>
                    </div>
                </div>
            </div>
            {{-- END: CARD RINGKASAN DATA --}}

            <div class="grid grid-cols-1 gap-6 mt-6">

                {{-- START: AREA GRAFIK HARIAN BULANAN (Tema Slate) --}}
                <div class="bg-slate-800 overflow-hidden shadow-lg sm:rounded-xl p-6">
                    <h3 class="text-xl font-bold mb-4 text-white">Penjualan Harian (Bulan {{ $currentMonthName ?? 'Saat Ini' }})</h3>
                    <canvas id="dailySalesChart" style="max-height: 400px;"></canvas>
                </div>
                {{-- END: AREA GRAFIK HARIAN BULANAN --}}
                
                {{-- START: AREA GRAFIK BULANAN TAHUNAN (Tema Slate) --}}
                <div class="bg-slate-800 overflow-hidden shadow-lg sm:rounded-xl p-6">
                    <h3 class="text-xl font-bold mb-4 text-white">Tren Penjualan Bulanan (Tahun {{ $currentYear ?? date('Y') }})</h3>
                    <canvas id="monthlySalesChart" style="max-height: 400px;"></canvas>
                </div>
                {{-- END: AREA GRAFIK BULANAN TAHUNAN --}}
            </div>

        </div>
    </div>

    {{-- Script untuk Chart.js (Warna diatur agar serasi dengan tema Biru Tua/Pink) --}}
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Data dari Controller
            const monthlySalesData = @json($salesDataMonthly ?? []);
            const months = @json($months ?? []);
            const dailySalesData = @json($salesDataDaily ?? []);
            const dailyLabels = @json($dailyLabels ?? []);
            
            // FIX: Warna label Chart.js disesuaikan untuk latar belakang gelap/slate
            const readableTextColor = '#F3F4F6'; // text-gray-100
            // WARNA GRID disesuaikan menjadi pink-700
            const gridColor = 'rgba(190, 24, 93, 0.4)'; // RGB pink-700 (190, 24, 93) dengan transparansi

            // FUNGSI UNTUK MEMBUAT GRAFIK
            const createChart = (elementId, labels, data, labelText, color, type) => {
                if (data.length > 0) {
                    const ctx = document.getElementById(elementId).getContext('2d');
                    new Chart(ctx, {
                        type: type, 
                        data: {
                            labels: labels,
                            datasets: [{
                                label: labelText,
                                data: data,
                                // Warna disesuaikan dengan tema slate/pink/blue
                                backgroundColor: `rgba(${color}, 0.6)`,
                                borderColor: `rgba(${color}, 1)`,
                                borderWidth: 2,
                                tension: (type === 'line' ? 0.4 : 0),
                                fill: true
                            }]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    title: {
                                        display: true,
                                        text: 'Total Penjualan (Rp)',
                                        color: readableTextColor 
                                    },
                                    ticks: {
                                        color: readableTextColor, 
                                        callback: function(value, index, values) {
                                            return 'Rp ' + value.toLocaleString('id-ID');
                                        }
                                    },
                                    grid: {
                                        color: gridColor, 
                                    }
                                },
                                x: {
                                    title: {
                                        display: true,
                                        text: (elementId === 'monthlySalesChart' ? 'Bulan' : 'Tanggal'),
                                        color: readableTextColor 
                                    },
                                    ticks: {
                                        color: readableTextColor 
                                    },
                                    grid: {
                                        display: false
                                    }
                                }
                            },
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            let label = context.dataset.label || '';
                                            if (label) {
                                                label += ': ';
                                            }
                                            if (context.parsed.y !== null) {
                                                label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                                            }
                                            return label;
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            };

            // Panggil fungsi untuk Grafik Harian (Bar Chart) - Dark Blue (#123C69)
            createChart(
                'dailySalesChart', 
                dailyLabels, 
                dailySalesData, 
                'Total Penjualan Harian (Rp)', 
                '18, 60, 105', // RGB untuk #123C69
                'bar'
            );

            // Panggil fungsi untuk Grafik Bulanan (Line Chart) - Dark Pink (#AC3B61)
            createChart(
                'monthlySalesChart', 
                months, 
                monthlySalesData, 
                'Total Penjualan Bulanan (Rp)', 
                '172, 59, 97', // RGB untuk #AC3B61
                'line'
            );
        });
    </script>
    @endpush
    
</x-app-layout>