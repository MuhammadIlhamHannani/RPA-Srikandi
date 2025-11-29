@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-10">
    {{-- Tombol Kembali --}}
    <a href="{{ route('operasional.index') }}" 
       class="inline-block bg-black text-white px-4 py-2 rounded mb-4 hover:bg-gray-800">
       ← Kembali
    </a>

    <h2 class="text-xl font-bold mb-4">Tambah Biaya Operasional</h2>

    <form action="{{ route('operasional.store') }}" method="POST" class="relative pb-20">
        @csrf

        <div class="mb-3">
            <label for="tanggal" class="block">Tanggal</label>
            <input type="date" name="tanggal" value="{{ old('tanggal', \Carbon\Carbon::now()->toDateString()) }}" 
                   class="w-full border rounded px-2 py-1" required>
        </div>

        <div class="mb-3">
            <label for="operasional" class="block">Jenis Operasional</label>
            <input type="text" name="operasional" value="{{ old('operasional') }}" 
                   class="w-full border rounded px-2 py-1" required>
        </div>

        <div class="mb-3">
            <label for="keterangan" class="block">Keterangan (opsional)</label>
            <input type="text" name="keterangan" value="{{ old('keterangan') }}" 
                   class="w-full border rounded px-2 py-1">
        </div>

        <div class="mb-3">
            <label for="jumlah" class="block">Jumlah Unit</label>
            <input type="number" name="jumlah" value="{{ old('jumlah') }}" 
                   class="w-full border rounded px-2 py-1" required>
        </div>

        <div class="mb-3">
            <label for="harga_per_unit" class="block">Harga per Unit</label>
            <input type="number" name="harga_per_unit" value="{{ old('harga_per_unit') }}" 
                   class="w-full border rounded px-2 py-1" required>
        </div>

        {{-- Tombol Simpan fixed bawah kanan --}}
        <div class="absolute bottom-0 right-0 mb-4 mr-4">
            <button type="submit" class="bg-green-800 text-white px-4 py-2 rounded flex items-center gap-2">
                💾 Simpan
            </button>
        </div>
    </form>
</div>
@endsection
