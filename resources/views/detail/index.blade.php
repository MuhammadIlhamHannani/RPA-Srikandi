@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-10 ">
    <h2 class="text-xl font-bold mb-1">Detail Harian Ayam</h2>

    @php
        $tanggalDari = request('dari', now()->toDateString());
        $tanggalSampai = request('sampai', now()->toDateString());
        $isTodayView = $tanggalDari == now()->toDateString() && $tanggalSampai == now()->toDateString();

        $urutanJenis = ['Broiler', 'Baby', 'Red', 'Hibro'];
        $urutanBagian = ['Ayam Utuh', 'Dada', 'Paha', 'Kepala', 'Ceker', 'Jeroan'];

        $pembelian = $pembelian->sortBy(function($item) use ($urutanJenis) {
            return array_search($item->jenis_ayam, $urutanJenis) ?? PHP_INT_MAX;
        });

        $penjualan = collect($penjualan)->sortBy(function($_, $key) use ($urutanJenis) {
            return array_search($key, $urutanJenis) ?? PHP_INT_MAX;
        });
    @endphp

    @if ($isTodayView)
        <p class="text-gray-600 mb-3">
            📅 Menampilkan data ringkasan hari ini ({{ \Carbon\Carbon::today()->translatedFormat('l, d M Y') }})
        </p>
    @endif

    {{-- Filter Tanggal --}}
    <form method="GET" class="mb-4 flex flex-wrap items-center gap-2">
        <label for="dari" class="font-semibold">Dari:</label>
        <input type="date" name="dari" value="{{ request('dari', now()->toDateString()) }}" class="border px-2 py-1 rounded">
        <label for="sampai" class="font-semibold">Sampai:</label>
        <input type="date" name="sampai" value="{{ request('sampai', now()->toDateString()) }}" class="border px-2 py-1 rounded">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded transition duration-200">Terapkan</button>
        <a href="{{ route('detail-harian.index') }}" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded ml-2 transition duration-200">Reset</a>


    </form>

    {{-- Pembelian Ayam --}}
    <h4 class="text-md font-semibold mt-6 mb-2">🐔 Pembelian Ayam</h3>
<table class="w-full text-sm border-collapse border">
    <thead class="bg-gray-100">
        <tr>
            <th class="border px-2 py-1 w-1/3">Jenis Ayam</th>
            <th class="border px-2 py-1 w-1/3">Jumlah (kg)</th>
            <th class="border px-2 py-1 w-1/3">Total Pembelian</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($pembelian as $item)
            <tr>
                <td class="border px-2 py-1 w-1/3">{{ $item->jenis_ayam }}</td>
                <td class="border px-2 py-1 w-1/3">{{ number_format($item->total_kg, 2) }} kg</td>
                <td class="border px-2 py-1 w-1/3">Rp{{ number_format($item->total_uang, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="text-center text-gray-500 border px-2 py-2">Tidak ada data pembelian.</td>
            </tr>
        @endforelse
        @if ($pembelian->count())
            <tr class="font-semibold bg-gray-100">
                <td class="border px-2 py-1 w-1/3">Total</td>
                <td class="border px-2 py-1 w-1/3">{{ number_format($total_kg, 2) }} kg</td>
                <td class="border px-2 py-1 w-1/3">Rp{{ number_format($total_uang, 0, ',', '.') }}</td>
            </tr>
        @endif
    </tbody>
</table>

{{-- Penjualan Ayam --}}
<h4 class="text-md font-semibold mt-6 mb-2">💸 Penjualan Ayam</h3>
@forelse ($penjualan as $jenis => $items)
    <div class="mb-4">
        <h4 class="font-semibold text-gray-700 mb-1">Jenis: {{ $jenis }}</h4>
        @php
            $items = collect($items)->sortBy(fn($item) => array_search($item->bagian, $urutanBagian) ?? PHP_INT_MAX);
            $subtotal_kg = 0;
            $subtotal_uang = 0;
        @endphp
        <table class="w-full text-sm border-collapse border mb-2">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-2 py-1 w-1/3">Bagian</th>
                    <th class="border px-2 py-1 w-1/3">Jumlah (kg)</th>
                    <th class="border px-2 py-1 w-1/3">Total Penjualan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td class="border px-2 py-1 w-1/3">{{ $item->bagian }}</td>
                        <td class="border px-2 py-1 w-1/3">{{ number_format($item->total_kg, 2) }} kg</td>
                        <td class="border px-2 py-1 w-1/3">Rp{{ number_format($item->total_uang, 0, ',', '.') }}</td>
                    </tr>
                    @php
                        $subtotal_kg += $item->total_kg;
                        $subtotal_uang += $item->total_uang;
                    @endphp
                @endforeach
                <tr class="bg-gray-100 font-semibold">
                    <td class="border px-2 py-1 w-1/3">Subtotal {{ $jenis }}</td>
                    <td class="border px-2 py-1 w-1/3">{{ number_format($subtotal_kg, 2) }} kg</td>
                    <td class="border px-2 py-1 w-1/3">Rp{{ number_format($subtotal_uang, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
    </div>
@empty
    <p class="text-gray-500">Tidak ada data penjualan ayam.</p>
@endforelse

{{-- Total Penjualan --}}
@if ($penjualan->count())
    <h4 class="text-md font-semibold mt-6 mb-2">💰 Total Penjualan Keseluruhan</h4>
    <table class="w-full text-sm border-collapse border">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-2 py-1 w-1/3"></th>
                <th class="border px-2 py-1 w-1/3">Jumlah (kg)</th>
                <th class="border px-2 py-1 w-1/3">Total Penjualan</th>
            </tr>
        </thead>
        <tbody>
            <tr class="font-semibold">
                <td class="border px-2 py-1 w-1/3"></td>
                <td class="border px-2 py-1 w-1/3">{{ number_format($totalPenjualanKg, 2) }} kg</td>
                <td class="border px-2 py-1 w-1/3">Rp{{ number_format($totalPenjualanUang, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
@endif

    {{-- Biaya Operasional --}}
    <h4 class="text-md font-semibold mt-6 mb-2">⚙️ Total Biaya Operasional</h4>
    <table class="w-full text-sm border-collapse border">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-2 py-1 text-center">Total Biaya</th>
            </tr>
        </thead>
        <tbody>
            <tr class="font-semibold">
                <td class="border px-2 py-1 text-center">Rp{{ number_format($total_operasional, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    {{-- Ringkasan Total --}}
    <h4 class="text-md font-semibold mt-6 mb-2">🧾 Ringkasan Total Keseluruhan</h4>
    <table class="w-full text-sm border-collapse border">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-2 py-1">Kategori</th>
                <th class="border px-2 py-1 text-center">Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr><td class="border px-2 py-1">Total Pembelian Ayam</td><td class="border px-2 py-1 text-center">Rp{{ number_format($total_uang, 0, ',', '.') }}</td></tr>
            <tr><td class="border px-2 py-1">Total Penjualan Ayam</td><td class="border px-2 py-1 text-center">Rp{{ number_format($totalPenjualanUang, 0, ',', '.') }}</td></tr>
            <tr><td class="border px-2 py-1">Total Biaya Operasional</td><td class="border px-2 py-1 text-center">Rp{{ number_format($total_operasional, 0, ',', '.') }}</td></tr>
            @php $selisih = $totalPenjualanUang - ($total_uang + $total_operasional); @endphp
            <tr class="bg-gray-100 font-semibold">
                <td class="border px-2 py-1">Selisih (Laba/Rugi)</td>
                <td class="border px-2 py-1 text-center {{ $selisih < 0 ? 'text-red-600' : 'text-green-600' }}">
                    Rp{{ number_format($selisih, 0, ',', '.') }}
                </td>
            </tr>
        </tbody>
    </table>
    
    {{-- Grafik Pembelian Ayam --}}
    <h4 class="text-md font-semibold mt-6 mb-2">📊 Grafik Pembelian Ayam (Jenis, berat, total pembelian)</h3>
    <div class="bg-white p-4 rounded shadow">
    <canvas id="pembelianChart" height="100"></canvas>
    </div>

    {{-- Grafik Penjualan Utuh vs Eceran --}}
    <h4 class="text-md font-semibold mt-6 mb-2">📊 Grafik Penjualan per Jenis: Ayam Utuh vs Eceran (KG)</h3>
    <div class="bg-white p-4 rounded shadow">
    <canvas id="penjualanChartUtuhEceran" height="100"></canvas>
    </div>

    {{-- Grafik Penjualan --}}
    <h4 class="text-md font-semibold mt-6 mb-2">📊 Grafik Penjualan Ayam (Jenis, Bagian, total penjualan ayam)</h3>
    <div class="bg-white p-4 rounded shadow">
        <canvas id="penjualanChart" height="100"></canvas>
    </div>
    </div>
    <div class="h-20"></div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>



@php
    $warnaBagian = [
        'Ayam Utuh' => '#6b7280',
        'Dada' => '#ef4444',
        'Paha' => '#f59e0b',
        'Kepala' => '#10b981',
        'Ceker' => '#3b82f6',
        'Jeroan' => '#8b5cf6',
    ];
@endphp
<script>
    const ctxPembelian = document.getElementById('pembelianChart').getContext('2d');

    const dataPembelian = {
        labels: @json($pembelianChart['labels']),
        datasets: [
            {
                label: 'Jumlah (kg)',
                data: @json($pembelianChart['kg']),
                backgroundColor: '#3b82f6',
                yAxisID: 'y_kg'
            },
            {
                label: 'Total Pembelian (Rp)',
                data: @json($pembelianChart['uang']),
                backgroundColor: '#10b981',
                yAxisID: 'y_rp'
            }
        ]
    };

    new Chart(ctxPembelian, {
        type: 'bar',
        data: dataPembelian,
        options: {
            responsive: true,
            plugins: {
                tooltip: {
                    mode: 'index',
                    intersect: false
                },
                legend: {
                    position: 'top'
                }
            },
            scales: {
                y_kg: {
                    type: 'linear',
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Jumlah (kg)'
                    },
                    ticks: {
                        callback: function(value) {
                            return value + ' kg';
                        }
                    }
                },
                y_rp: {
                    type: 'linear',
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Total Pembelian (Rp)'
                    },
                    ticks: {
                        callback: function(value) {
                            return 'Rp' + value.toLocaleString('id-ID');
                        }
                    },
                    grid: {
                        drawOnChartArea: false // biar garis kanan gak numpuk kiri
                    }
                },
                x: {
                    stacked: false
                }
            }
        }
    });
</script>


<script>
    const ctxUtuhEceran = document.getElementById('penjualanChartUtuhEceran').getContext('2d');

    const dataUtuhEceran = {
        labels: @json(array_keys(reset($penjualanChartEceranUtuh) ?? [])), // ['Broiler', 'Baby', ...]
        datasets: [
            {
                label: 'Ayam Utuh',
                data: @json(array_values($penjualanChartEceranUtuh['Ayam Utuh'])),
                backgroundColor: '#6b7280' // abu-abu
            },
            {
                label: 'Eceran',
                data: @json(array_values($penjualanChartEceranUtuh['Eceran'])),
                backgroundColor: '#10b981' // hijau
            }
        ]
    };

    new Chart(ctxUtuhEceran, {
        type: 'bar',
        data: dataUtuhEceran,
        options: {
            responsive: true,
            plugins: {
                tooltip: { mode: 'index', intersect: false },
                legend: { position: 'top' }
            },
            scales: {
                x: { stacked: false },
                y: {
                    stacked: false,
                    ticks: {
                        callback: function(value) {
                            return value + ' kg';
                        }
                    }
                }
            }
        }
    });
</script>
<script>
    const ctx = document.getElementById('penjualanChart').getContext('2d');

    const data = {
        labels: @json(array_keys(reset($penjualanChart) ?? [])), // Jenis ayam
        datasets: [
            @foreach($penjualanChart as $bagian => $dataPerJenis)
                {
                    label: '{{ $bagian }}',
                    data: @json(array_values($dataPerJenis)),
                    backgroundColor: '{{ $warnaBagian[$bagian] ?? '#9ca3af' }}',
                },
            @endforeach
        ]
    };

    new Chart(ctx, {
        type: 'bar',
        data: data,
        options: {
            responsive: true,
            plugins: {
                tooltip: { mode: 'index', intersect: false },
                legend: { position: 'top' }
            },
            scales: {
                x: { stacked: false },
                y: {
                    stacked: false,
                    ticks: {
                        callback: function(value) {
                            return 'Rp' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
</script>
@endsection
