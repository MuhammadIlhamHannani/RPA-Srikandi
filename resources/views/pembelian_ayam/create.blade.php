@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-10">
    {{-- Tombol Kembali --}}
    <a href="{{ route('pembelian-ayam.index') }}" class="inline-block bg-black text-white px-4 py-2 rounded mb-4">
        ← Kembali
    </a>

    <h2 class="text-xl font-bold mb-4">Tambah Pembelian Ayam</h2>

    <form action="{{ route('pembelian-ayam.store') }}" method="POST" class="relative pb-24">
        @csrf

        <div class="mb-3">
            <label for="tanggal" class="block">Tanggal</label>
            <input type="date" name="tanggal" value="{{ old('tanggal', \Carbon\Carbon::now()->toDateString()) }}" class="w-full border rounded px-2 py-1" required>

        </div>

        <div class="mb-3">
            <label for="asal_ayam" class="block">Asal Ayam</label>
            <input type="text" name="asal_ayam" value="{{ old('asal_ayam') }}" class="w-full border rounded px-2 py-1" required>
        </div>

        <div class="mb-3">
            <label for="jenis_ayam" class="block">Jenis Ayam</label>
            <select name="jenis_ayam" class="w-full border rounded px-2 py-1" required>
                <option value="">-- Pilih Jenis --</option>
                @foreach (['Broiler', 'Baby', 'Red', 'Hibro', 'Lainnya'] as $jenis)
                    <option value="{{ $jenis }}" {{ old('jenis_ayam') == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="jumlah_kg" class="block">Jumlah (kg)</label>
            <input type="number" step="0.01" name="jumlah_kg" value="{{ old('jumlah_kg') }}" class="w-full border rounded px-2 py-1" required>
        </div>

        <div class="mb-3">
            <label for="harga_per_kg" class="block">Harga per kg</label>
            <input type="number" step="0.01" name="harga_per_kg" value="{{ old('harga_per_kg') }}" class="w-full border rounded px-2 py-1" required>
        </div>

        <div class="mb-3">
            <label for="keterangan" class="block">Keterangan (opsional)</label>
            <input type="text" name="keterangan" value="{{ old('keterangan') }}" class="w-full border rounded px-2 py-1">
        </div>

        {{-- Tombol Simpan --}}
        <div class="absolute bottom-0 right-0 px-2 pb-4">
            <button type="submit" class="bg-green-800 text-white px-4 py-2 rounded flex items-center gap-1">
                💾 Simpan
            </button>
        </div>
    </form>
</div>
@endsection
