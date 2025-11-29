@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-10 space-y-6">
    {{-- Ucapan Selamat Datang --}}
    <div class="text-xl font-semibold text-gray-800">
        Selamat datang, {{ Auth::user()->name }} 👋
    </div>

    {{-- Peringatan --}}
    @if ($belumPembelian)
    <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-3 mb-3 rounded">
        ⚠️ Anda belum mencatat <strong>pembelian ayam</strong> hari ini.
    </div>
@endif

@if ($belumPenjualan)
    <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-3 mb-3 rounded">
        ⚠️ Anda belum mencatat <strong>penjualan ayam</strong> hari ini.
    </div>
@endif

@if ($belumOperasional)
    <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-3 mb-3 rounded">
        ⚠️ Anda belum mencatat <strong>biaya operasional</strong> hari ini.
    </div>
@endif


    {{-- Tombol Pintasan --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
        <a href="{{ route('pembelian-ayam.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white rounded p-3 text-center shadow-md transition">
            🐔 Pembelian Ayam
        </a>
        <a href="{{ route('penjualan-ayam.create') }}" class="bg-green-600 hover:bg-green-700 text-white rounded p-3 text-center shadow-md transition">
            💰 Penjualan Ayam
        </a>
        <a href="{{ route('operasional.create') }}" class="bg-yellow-500 hover:bg-yellow-600 text-white rounded p-3 text-center shadow-md transition">
            ⚙️ Operasional
        </a>
        <a href="{{ route('detail-harian.index') }}" class="bg-purple-600 hover:bg-purple-700 text-white rounded p-3 text-center shadow-md transition">
            📊 Detail Harian
        </a>
        <a href="{{ route('ringkasan.index') }}" class="bg-gray-700 hover:bg-gray-800 text-white rounded p-3 text-center shadow-md transition">
            📅 Ringkasan
        </a>
    </div>

    {{-- Grafik Ringkasan Harian --}}
<div class="bg-white shadow rounded p-4">
    <h3 class="text-lg font-semibold mb-3">Ringkasan 7 Hari Terakhir</h3>
    <div class="h-72">
        <canvas id="ringkasanChart"></canvas>
    </div>
</div>

    {{-- Grafik Keuntungan 7 Hari --}}
    <div class="bg-white shadow rounded p-4">
        <h3 class="text-lg font-semibold mb-3">Keuntungan 7 Hari Terakhir</h3>
        <div class="h-72">
            <canvas id="keuntunganChart"></canvas>
        </div>
    </div>
</div>
<div class="h-20"></div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ringkasanChartData = @json($ringkasanChart);
    const keuntunganChartData = @json($keuntunganChart);

    const ringkasanChart = new Chart(document.getElementById('ringkasanChart'), ringkasanChartData);
    const keuntunganChart = new Chart(document.getElementById('keuntunganChart'), keuntunganChartData);
</script>
@endsection
