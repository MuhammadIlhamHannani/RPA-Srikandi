@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-10"> {{-- sebelumnya max-w-5xl --}}
    <h2 class="text-xl font-bold mb-1">Daftar Biaya Operasional</h2>

    @php
        $tanggalDari = request('dari', now()->toDateString());
        $tanggalSampai = request('sampai', now()->toDateString());
        $isTodayView = $tanggalDari == now()->toDateString() && $tanggalSampai == now()->toDateString();
    @endphp

    @if ($isTodayView)
        <p class="text-gray-600 mb-3">
            📅 Menampilkan data operasional hari ini ({{ \Carbon\Carbon::today()->translatedFormat('l, d M Y') }})
        </p>
    @endif

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tombol Tambah --}}
    <a href="{{ route('operasional.create') }}" class="bg-yellow-500 text-white px-4 py-2 rounded mb-4 inline-block">
        + Tambah Biaya
    </a>

    {{-- Form Filter --}}
    <form method="GET" action="{{ route('operasional.index') }}">
        {{-- Filter tanggal --}}
        <div class="mb-4 flex flex-wrap items-center gap-2">
            <label for="dari" class="font-semibold">Dari:</label>
            <input type="date" name="dari" id="dari" value="{{ request('dari', now()->toDateString()) }}" class="border rounded px-2 py-1">

            <label for="sampai" class="font-semibold">Sampai:</label>
            <input type="date" name="sampai" id="sampai" value="{{ request('sampai', now()->toDateString()) }}" class="border rounded px-2 py-1">

            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded transition duration-200">Terapkan</button>
            <a href="{{ route('operasional.index') }}" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded ml-2 transition duration-200">Reset</a>



        </div>

        {{-- Tabel --}}
        <table class="w-full border-collapse border text-sm">
            <thead>
            <tr class="bg-gray-200">
                <th class="border px-2 py-1" style="min-width: 120px;">Tanggal</th>
                <th class="border px-2 py-1">Operasional</th>
                <th class="border px-2 py-1">Keterangan</th>
                <th class="border px-2 py-1">Jumlah</th>
                <th class="border px-2 py-1">Harga/unit</th>
                <th class="border px-2 py-1">Total</th>
                <th class="border px-2 py-1">Aksi</th>
            </tr>
            <tr>
                <td class="border px-2 py-1 text-center text-gray-500 text-sm">Filter</td>
                <td class="border px-2 py-1">
                    <input type="text" name="operasional" value="{{ request('operasional') }}" class="w-full text-sm border px-1 py-0.5">
                </td>
                <td class="border px-2 py-1">
                    <input type="text" name="keterangan" value="{{ request('keterangan') }}" class="w-full text-sm border px-1 py-0.5">
                </td>
                <td class="border px-2 py-1">
                    <div class="flex gap-1">
                        <input type="number" name="jumlah_min" value="{{ request('jumlah_min') }}" class="w-1/2 text-sm border px-1 py-0.5" placeholder="Min">
                        <input type="number" name="jumlah_max" value="{{ request('jumlah_max') }}" class="w-1/2 text-sm border px-1 py-0.5" placeholder="Max">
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
                <td class="border px-2 py-1 text-center text-gray-400">↓</td>
            </tr>
            <tr class="bg-white font-semibold">
    <td class="border px-2 py-1 text-center">
        <a href="{{ route('operasional.index', array_merge(request()->all(), ['sort' => 'tanggal', 'direction' => request('direction') === 'asc' && request('sort') === 'tanggal' ? 'desc' : 'asc'])) }}"
           class="text-blue-600 text-xs hover:underline">
            Urutkan {{ request('sort') === 'tanggal' ? (request('direction') === 'asc' ? '⬆' : '⬇') : '' }}
        </a>
    </td>
    <td class="border px-2 py-1 text-center">
        <a href="{{ route('operasional.index', array_merge(request()->all(), ['sort' => 'operasional', 'direction' => request('direction') === 'asc' && request('sort') === 'operasional' ? 'desc' : 'asc'])) }}"
           class="text-blue-600 text-xs hover:underline">
            Urutkan {{ request('sort') === 'operasional' ? (request('direction') === 'asc' ? '⬆' : '⬇') : '' }}
        </a>
    </td>
    <td class="border px-2 py-1 text-center">
        <a href="{{ route('operasional.index', array_merge(request()->all(), ['sort' => 'keterangan', 'direction' => request('direction') === 'asc' && request('sort') === 'keterangan' ? 'desc' : 'asc'])) }}"
           class="text-blue-600 text-xs hover:underline">
            Urutkan {{ request('sort') === 'keterangan' ? (request('direction') === 'asc' ? '⬆' : '⬇') : '' }}
        </a>
    </td>
    <td class="border px-2 py-1 text-center">
        <a href="{{ route('operasional.index', array_merge(request()->all(), ['sort' => 'jumlah', 'direction' => request('direction') === 'asc' && request('sort') === 'jumlah' ? 'desc' : 'asc'])) }}"
           class="text-blue-600 text-xs hover:underline">
            Urutkan {{ request('sort') === 'jumlah' ? (request('direction') === 'asc' ? '⬆' : '⬇') : '' }}
        </a>
    </td>
    <td class="border px-2 py-1 text-center">
        <a href="{{ route('operasional.index', array_merge(request()->all(), ['sort' => 'harga_per_unit', 'direction' => request('direction') === 'asc' && request('sort') === 'harga_per_unit' ? 'desc' : 'asc'])) }}"
           class="text-blue-600 text-xs hover:underline">
            Urutkan {{ request('sort') === 'harga_per_unit' ? (request('direction') === 'asc' ? '⬆' : '⬇') : '' }}
        </a>
    </td>
    <td class="border px-2 py-1 text-center">
        <a href="{{ route('operasional.index', array_merge(request()->all(), ['sort' => 'total_biaya', 'direction' => request('direction') === 'asc' && request('sort') === 'total_biaya' ? 'desc' : 'asc'])) }}"
           class="text-blue-600 text-xs hover:underline">
            Urutkan {{ request('sort') === 'total_biaya' ? (request('direction') === 'asc' ? '⬆' : '⬇') : '' }}
        </a>
    </td>
    <td class="border px-2 py-1"></td>
</tr>

            </thead>
            <tbody>
            @forelse ($data as $item)
                <tr>
                    <td class="border px-2 py-1">{{ $item->tanggal }}</td>
                    <td class="border px-2 py-1">{{ $item->operasional }}</td>
                    <td class="border px-2 py-1">{{ $item->keterangan ?? '-' }}</td>
                    <td class="border px-2 py-1">{{ $item->jumlah }}</td>
                    <td class="border px-2 py-1">Rp{{ number_format($item->harga_per_unit, 0, ',', '.') }}</td>
                    <td class="border px-2 py-1">Rp{{ number_format($item->total_biaya, 0, ',', '.') }}</td>
                    <td class="border px-2 py-1 text-center whitespace-nowrap">
                        <a href="{{ route('operasional.edit', $item->id) }}" class="text-blue-600 hover:underline mr-2">Edit</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center border px-2 py-2">
                        @if ($isTodayView)
                            Anda belum mencatat biaya operasional hari ini.
                        @else
                            Tidak ada data operasional.
                        @endif
                    </td>
                </tr>
            @endforelse

            @if ($data->count())
                <tr class="bg-gray-100 font-semibold">
                    <td class="border px-2 py-1">Total</td>
                    <td class="border px-2 py-1"></td>
                    <td class="border px-2 py-1"></td>
                    <td class="border px-2 py-1">{{ number_format($data->sum('jumlah'), 0, ',', '.') }}</td>
                    <td class="border px-2 py-1"></td>
                    <td class="border px-2 py-1">
                        Rp{{ number_format($data->sum('total_biaya'), 0, ',', '.') }}
                    </td>
                    <td class="border px-2 py-1"></td>
                </tr>
            @endif
            </tbody>
        </table>
    </form>
</div>
@endsection
