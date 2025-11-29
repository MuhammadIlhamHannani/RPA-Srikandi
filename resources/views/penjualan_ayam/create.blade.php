@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-10">
    {{-- Tombol Kembali --}}
    <a href="{{ route('penjualan-ayam.index') }}" class="inline-block bg-black text-white px-4 py-2 rounded mb-4">
        ← Kembali
    </a>

    <h2 class="text-xl font-bold mb-4">Tambah Penjualan Ayam</h2>

    <form action="{{ route('penjualan-ayam.store') }}" method="POST" class="relative pb-24">
        @csrf

        <div class="mb-3">
            <label for="tanggal" class="block">Tanggal</label>
            <input type="date" name="tanggal" value="{{ old('tanggal', \Carbon\Carbon::now()->toDateString()) }}" class="w-full border rounded px-2 py-1" required>

        </div>

        <div class="mb-3">
            <label for="pembeli" class="block">Nama Pembeli</label>
            <input type="text" name="pembeli" value="{{ old('pembeli') }}" class="w-full border rounded px-2 py-1" required>
        </div>

        <div class="mb-3">
            <label for="jenis" class="block">Jenis Ayam</label>
            <select name="jenis" class="w-full border rounded px-2 py-1" required>
                <option value="">-- Pilih Jenis --</option>
                @foreach(['Broiler', 'Baby', 'Red', 'Hibro', 'Lainnya'] as $opt)
                    <option value="{{ $opt }}" {{ old('jenis') == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="bagian" class="block">Bagian Ayam</label>
            <select name="bagian" class="w-full border rounded px-2 py-1" required>
                <option value="">-- Pilih Bagian --</option>
                @foreach(['Ayam Utuh', 'Dada', 'Paha', 'Kepala', 'Ceker', 'Jeroan'] as $opt)
                    <option value="{{ $opt }}" {{ old('bagian') == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="jumlah_kg" class="block">Jumlah (kg)</label>
            <input type="number" name="jumlah_kg" step="0.01" value="{{ old('jumlah_kg') }}" class="w-full border rounded px-2 py-1" required>
        </div>

        <div class="mb-3">
            <label for="harga_per_kg" class="block">Harga per kg</label>
            <input type="number" name="harga_per_kg" step="0.01" value="{{ old('harga_per_kg') }}" class="w-full border rounded px-2 py-1" required>
        </div>

        <div class="mb-3">
            <label for="keterangan" class="block">Keterangan (opsional)</label>
            <input type="text" name="keterangan" value="{{ old('keterangan') }}" class="w-full border rounded px-2 py-1">
        </div>

        {{-- Tombol Simpan di pojok kanan bawah --}}
        <div class="absolute bottom-0 right-0 px-2 pb-4">
            <button type="submit" class="bg-green-800 text-white px-4 py-2 rounded flex items-center gap-1">
                💾 Simpan
            </button>
        </div>
    </form>
</div>
@endsection
