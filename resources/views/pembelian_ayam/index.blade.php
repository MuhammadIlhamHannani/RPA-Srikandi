@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-10"> {{-- diubah dari max-w-5xl --}}
    <h2 class="text-xl font-bold mb-1">Daftar Pembelian Ayam</h2>

    @php
        $tanggalDari = request('dari', now()->toDateString());
        $tanggalSampai = request('sampai', now()->toDateString());
        $isTodayView = $tanggalDari == now()->toDateString() && $tanggalSampai == now()->toDateString();
    @endphp

    @if ($isTodayView)
        <p class="text-gray-600 mb-3">
            📅 Menampilkan pembelian ayam hari ini ({{ \Carbon\Carbon::today()->translatedFormat('l, d M Y') }})
        </p>
    @endif

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 mb-3">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('pembelian-ayam.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
        + Tambah Pembelian
    </a>

    {{-- FORM FILTER GET --}}
    <form method="GET" action="{{ route('pembelian-ayam.index') }}">
        <div class="mb-4 flex flex-wrap items-center gap-2">
            <label for="dari" class="font-semibold">Dari:</label>
            <input type="date" name="dari" value="{{ request('dari', now()->toDateString()) }}" class="border rounded px-2 py-1">

            <label for="sampai" class="font-semibold">Sampai:</label>
            <input type="date" name="sampai" value="{{ request('sampai', now()->toDateString()) }}" class="border rounded px-2 py-1">

            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded transition duration-200">Terapkan</button>
            <a href="{{ route('pembelian-ayam.index') }}" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded ml-2 transition duration-200">Reset</a>



        </div>

        {{-- TABEL --}}
        <table class="w-full border-collapse border text-sm">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border px-2 py-1" style="min-width: 120px;">Tanggal</th>
                    <th class="border px-2 py-1">Asal Ayam</th>
                    <th class="border px-2 py-1" style="min-width: 120px;">Jenis Ayam</th>
                    <th class="border px-2 py-1">Jumlah (kg)</th>
                    <th class="border px-2 py-1">Harga/kg</th>
                    <th class="border px-2 py-1">Total</th>
                    <th class="border px-2 py-1">Keterangan</th>
                    <th class="border px-2 py-1">Aksi</th>
                </tr>
                
                <tr>
                    <td class="border px-2 py-1 text-center text-gray-500 text-sm">Filter</td>
                    <td class="border px-2 py-1">
                        <input type="text" name="asal_ayam" value="{{ request('asal_ayam') }}" class="w-full text-sm border px-1 py-0.5">
                    </td>
                    <td class="border px-2 py-1">
                        <select name="jenis_ayam" class="w-full text-sm border px-1 py-0.5">
                            <option value="">-- Semua --</option>
                            @foreach (['Broiler', 'Baby', 'Red', 'Hibro', 'Lainnya'] as $jenis)
                                <option value="{{ $jenis }}" {{ request('jenis_ayam') == $jenis ? 'selected' : '' }}>
                                    {{ $jenis }}
                                </option>
                            @endforeach
                        </select>
                    </td>
                    <td class="border px-2 py-1">
                        <div class="flex gap-1">
                            <input type="number" step="0.01" name="jumlah_min" value="{{ request('jumlah_min') }}" class="w-1/2 text-sm border px-1 py-0.5" placeholder="Min">
                            <input type="number" step="0.01" name="jumlah_max" value="{{ request('jumlah_max') }}" class="w-1/2 text-sm border px-1 py-0.5" placeholder="Max">
                        </div>
                    </td>
                    <td class="border px-2 py-1">
                        <div class="flex gap-1">
                            <input type="number" name="harga_min" value="{{ request('harga_min') }}" class="w-1/2 text-sm border px-1 py-0.5" placeholder="Min">
                            <input type="number" name="harga_max" value="{{ request('harga_max') }}" class="w-1/2 text-sm border px-1 py-0.5" placeholder="Max">
                        </div>
                    </td>
                    <td class="border px-2 py-1">
                        <div class="flex gap-1">
                            <input type="number" name="total_min" value="{{ request('total_min') }}" class="w-1/2 text-sm border px-1 py-0.5" placeholder="Min">
                            <input type="number" name="total_max" value="{{ request('total_max') }}" class="w-1/2 text-sm border px-1 py-0.5" placeholder="Max">
                        </div>
                    </td>
                    <td class="border px-2 py-1">
                        <input type="text" name="keterangan" value="{{ request('keterangan') }}" class="w-full text-sm border px-1 py-0.5">
                    </td>
                    <td class="border px-2 py-1 text-center text-gray-400">↓</td>
                </tr>
                <tr class="bg-white font-semibold">
    <td class="border px-2 py-1 text-center">
        <a href="{{ route('pembelian-ayam.index', array_merge(request()->all(), ['sort' => 'tanggal', 'direction' => request('direction') === 'asc' && request('sort') === 'tanggal' ? 'desc' : 'asc'])) }}"
           class="text-blue-600 text-xs hover:underline">
            Urutkan {{ request('sort') === 'tanggal' ? (request('direction') === 'asc' ? '⬆' : '⬇') : '' }}
        </a>
    </td>
    <td class="border px-2 py-1 text-center">
        <a href="{{ route('pembelian-ayam.index', array_merge(request()->all(), ['sort' => 'asal_ayam', 'direction' => request('direction') === 'asc' && request('sort') === 'asal_ayam' ? 'desc' : 'asc'])) }}"
           class="text-blue-600 text-xs hover:underline">
            Urutkan {{ request('sort') === 'asal_ayam' ? (request('direction') === 'asc' ? '⬆' : '⬇') : '' }}
        </a>
    </td>
    <td class="border px-2 py-1 text-center">
        <a href="{{ route('pembelian-ayam.index', array_merge(request()->all(), ['sort' => 'jenis_ayam', 'direction' => request('direction') === 'asc' && request('sort') === 'jenis_ayam' ? 'desc' : 'asc'])) }}"
           class="text-blue-600 text-xs hover:underline">
            Urutkan {{ request('sort') === 'jenis_ayam' ? (request('direction') === 'asc' ? '⬆' : '⬇') : '' }}
        </a>
    </td>
    <td class="border px-2 py-1 text-center">
        <a href="{{ route('pembelian-ayam.index', array_merge(request()->all(), ['sort' => 'jumlah_kg', 'direction' => request('direction') === 'asc' && request('sort') === 'jumlah_kg' ? 'desc' : 'asc'])) }}"
           class="text-blue-600 text-xs hover:underline">
            Urutkan {{ request('sort') === 'jumlah_kg' ? (request('direction') === 'asc' ? '⬆' : '⬇') : '' }}
        </a>
    </td>
    <td class="border px-2 py-1 text-center">
        <a href="{{ route('pembelian-ayam.index', array_merge(request()->all(), ['sort' => 'harga_per_kg', 'direction' => request('direction') === 'asc' && request('sort') === 'harga_per_kg' ? 'desc' : 'asc'])) }}"
           class="text-blue-600 text-xs hover:underline">
            Urutkan {{ request('sort') === 'harga_per_kg' ? (request('direction') === 'asc' ? '⬆' : '⬇') : '' }}
        </a>
    </td>
    <td class="border px-2 py-1 text-center">
        <a href="{{ route('pembelian-ayam.index', array_merge(request()->all(), ['sort' => 'total_pembelian', 'direction' => request('direction') === 'asc' && request('sort') === 'total_pembelian' ? 'desc' : 'asc'])) }}"
           class="text-blue-600 text-xs hover:underline">
            Urutkan {{ request('sort') === 'total_pembelian' ? (request('direction') === 'asc' ? '⬆' : '⬇') : '' }}
        </a>
    </td>
    <td class="border px-2 py-1 text-center">
        <a href="{{ route('pembelian-ayam.index', array_merge(request()->all(), ['sort' => 'keterangan', 'direction' => request('direction') === 'asc' && request('sort') === 'keterangan' ? 'desc' : 'asc'])) }}"
           class="text-blue-600 text-xs hover:underline">
            Urutkan {{ request('sort') === 'keterangan' ? (request('direction') === 'asc' ? '⬆' : '⬇') : '' }}
        </a>
    </td>
    <td class="border px-2 py-1"></td>
</tr>

            </thead>
            <tbody>
                @forelse ($data as $item)
                    <tr>
                        <td class="border px-2 py-1">{{ $item->tanggal }}</td>
                        <td class="border px-2 py-1">{{ $item->asal_ayam }}</td>
                        <td class="border px-2 py-1">{{ $item->jenis_ayam }}</td>
                        <td class="border px-2 py-1">{{ number_format($item->jumlah_kg, 2) }} kg</td>
                        <td class="border px-2 py-1">Rp{{ number_format($item->harga_per_kg, 0, ',', '.') }}</td>
                        <td class="border px-2 py-1">Rp{{ number_format($item->total_pembelian, 0, ',', '.') }}</td>
                        <td class="border px-2 py-1">{{ $item->keterangan ?? '-' }}</td>
                        <td class="border px-2 py-1 whitespace-nowrap">
                            <a href="{{ route('pembelian-ayam.edit', $item->id) }}" class="text-blue-600">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="border px-2 py-3 text-center text-gray-500">
                            @if ($isTodayView)
                                Anda belum mencatat pembelian ayam hari ini.
                            @else
                                Tidak ada data ditemukan.
                            @endif
                        </td>
                    </tr>
                @endforelse

                @if ($data->count())
                    <tr class="bg-gray-100 font-semibold">
                        <td class="border px-2 py-1">Total</td>
                        <td class="border px-2 py-1"></td>
                        <td class="border px-2 py-1"></td>
                        <td class="border px-2 py-1">
                            {{ number_format($data->sum('jumlah_kg'), 2, ',', '.') }} kg
                        </td>
                        <td class="border px-2 py-1"></td>
                        <td class="border px-2 py-1">
                            Rp{{ number_format($data->sum('total_pembelian'), 0, ',', '.') }}
                        </td>
                        <td class="border px-2 py-1"></td>
                        <td class="border px-2 py-1"></td>
                    </tr>
                @endif
            </tbody>
        </table>
    </form>
</div>
@endsection
