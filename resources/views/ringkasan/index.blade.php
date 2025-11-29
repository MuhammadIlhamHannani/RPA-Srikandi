@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-10 "> {{-- Ubah dari max-w-5xl ke max-w-6xl --}}
    <h2 class="text-xl font-bold mb-1">Ringkasan Harian Ayam</h2>

    @php
    use Carbon\Carbon;

        $tanggalDari = request('dari', Carbon::now()->startOfMonth()->toDateString());
        $tanggalSampai = request('sampai', Carbon::now()->endOfMonth()->toDateString());

        $defaultDari = Carbon::now()->startOfMonth()->toDateString();
        $defaultSampai = Carbon::now()->endOfMonth()->toDateString();

        $isThisMonthView = $tanggalDari === $defaultDari && $tanggalSampai === $defaultSampai;
    @endphp

@if ($isThisMonthView)
    <p class="text-gray-600 mb-3">
        📅 Menampilkan data bulan ini ({{ Carbon::now()->translatedFormat('F Y') }})
    </p>
@endif

<form method="GET" action="{{ route('ringkasan.index') }}">
    <div class="mb-4 flex flex-wrap items-center gap-2">
        <label for="dari" class="font-semibold">Dari:</label>
        <input type="date" name="dari" id="dari" value="{{ $tanggalDari }}" class="border rounded px-2 py-1">

        <label for="sampai" class="font-semibold">Sampai:</label>
        <input type="date" name="sampai" id="sampai" value="{{ $tanggalSampai }}" class="border rounded px-2 py-1">

        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded transition duration-200">Terapkan</button>
        <a href="{{ route('ringkasan.index') }}" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded ml-2 transition duration-200">Reset</a>


    </div>
</form>

    {{-- Tabel Ringkasan --}}
    <table class="w-full border-collapse border text-sm">
        <thead>
            <tr class="bg-gray-200 text-center">
                <th class="border px-2 py-1">Tanggal</th>
                <th class="border px-2 py-1">Pembelian Ayam</th>
                <th class="border px-2 py-1">Penjualan Ayam</th>
                <th class="border px-2 py-1">Operasional</th>
                <th class="border px-2 py-1">Keuntungan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($ringkasan as $item)
                @php
                    $isToday = \Carbon\Carbon::parse($item->tanggal)->isToday();
                @endphp
                <tr class="text-center {{ $isToday ? 'bg-blue-100 font-semibold' : '' }}">
                    <td class="border px-2 py-1">{{ $item->tanggal }}</td>
                    <td class="border px-2 py-1">Rp{{ number_format($item->total_pembelian, 0, ',', '.') }}</td>
                    <td class="border px-2 py-1">Rp{{ number_format($item->total_penjualan, 0, ',', '.') }}</td>
                    <td class="border px-2 py-1">Rp{{ number_format($item->total_operasional, 0, ',', '.') }}</td>
                    <td class="border px-2 py-1 {{ $item->keuntungan < 0 ? 'text-red-600 font-semibold' : 'text-green-700' }}">
                        Rp{{ number_format($item->keuntungan, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center border px-2 py-2">
                        Tidak ada data ringkasan.
                    </td>
                </tr>
            @endforelse

            @if ($totalSemua)
                <tr class="bg-yellow-100 font-semibold text-center">
                    <td class="border px-2 py-1">TOTAL</td>
                    <td class="border px-2 py-1">Rp{{ number_format($totalSemua['total_pembelian'], 0, ',', '.') }}</td>
                    <td class="border px-2 py-1">Rp{{ number_format($totalSemua['total_penjualan'], 0, ',', '.') }}</td>
                    <td class="border px-2 py-1">Rp{{ number_format($totalSemua['total_operasional'], 0, ',', '.') }}</td>
                    <td class="border px-2 py-1 {{ $totalSemua['keuntungan'] < 0 ? 'text-red-600' : 'text-green-700' }}">
                        Rp{{ number_format($totalSemua['keuntungan'], 0, ',', '.') }}
                    </td>
                </tr>
            @endif
        </tbody>
    </table>

    {{-- Grafik --}}
    @if ($ringkasan->count())
    <h3 class="text-lg font-semibold mt-10 mb-2">📈 Grafik Ringkasan Harian</h3>
        <div class="bg-white p-4 rounded shadow h-96">
        <canvas id="ringkasanChart" class="w-full h-full"></canvas>
    </div>

    <h3 class="text-lg font-semibold mt-16 mb-2">📊 Grafik Akumulatif Keuntungan</h3>
        <div class="bg-white p-4 rounded shadow h-96">
        <canvas id="akumulatifChart" class="w-full h-full"></canvas>
    </div>

    @endif
</div>
<div class="h-20"></div>
@endsection

@section('scripts')
@if ($ringkasan->count())
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('ringkasanChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartData['tanggal']),
            datasets: [
                {
                    label: 'Pembelian',
                    data: @json($chartData['pembelian']),
                    borderColor: 'red',
                    backgroundColor: 'rgba(255, 0, 0, 0.1)',
                    fill: false,
                    tension: 0.3
                },
                {
                    label: 'Penjualan',
                    data: @json($chartData['penjualan']),
                    borderColor: 'green',
                    backgroundColor: 'rgba(0, 128, 0, 0.1)',
                    fill: false,
                    tension: 0.3
                },
                {
                    label: 'Operasional',
                    data: @json($chartData['operasional']),
                    borderColor: 'orange',
                    backgroundColor: 'rgba(255, 165, 0, 0.1)',
                    fill: false,
                    tension: 0.3
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: value => 'Rp' + new Intl.NumberFormat('id-ID').format(value)
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: context => context.dataset.label + ': Rp' + new Intl.NumberFormat('id-ID').format(context.raw)
                    }
                }
            }
        }
    });

    const ctxAkumulatif = document.getElementById('akumulatifChart').getContext('2d');
    const keuntunganData = @json($ringkasan->pluck('keuntungan'));
    const labelTanggal = @json($ringkasan->pluck('tanggal'));

    let akumulatif = 0;
    const keuntunganAkumulatif = keuntunganData.map(k => akumulatif += k);

    new Chart(ctxAkumulatif, {
        type: 'line',
        data: {
            labels: labelTanggal,
            datasets: [{
                label: 'Akumulatif Keuntungan',
                data: keuntunganAkumulatif,
                borderColor: 'black',
                backgroundColor: 'rgba(154, 179, 207, 0.18)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    ticks: {
                        callback: value => 'Rp' + value.toLocaleString('id-ID')
                    }
                }
            }
        }
    });
</script>
@endif
@endsection
