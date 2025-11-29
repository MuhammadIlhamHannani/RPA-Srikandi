@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-10">
    {{-- Tombol Kembali --}}
    <a href="{{ route('pembelian-ayam.index') }}" class="inline-block bg-black text-white px-4 py-2 rounded mb-4">
        ← Kembali 
    </a>

    <h2 class="text-xl font-bold mb-4">Edit Pembelian Ayam</h2>

    <form id="form-update" action="{{ route('pembelian-ayam.update', $pembelianAyam->id) }}" method="POST" class="relative pb-24">
        @csrf
        @method('PUT')

        {{-- Form Fields --}}
        <div class="mb-3">
            <label for="tanggal" class="block">Tanggal</label>
            <input type="date" name="tanggal" value="{{ old('tanggal', $pembelianAyam->tanggal) }}" class="w-full border rounded px-2 py-1" required>
        </div>

        <div class="mb-3">
            <label for="asal_ayam" class="block">Asal Ayam</label>
            <input type="text" name="asal_ayam" value="{{ old('asal_ayam', $pembelianAyam->asal_ayam) }}" class="w-full border rounded px-2 py-1" required>
        </div>

        <div class="mb-3">
            <label for="jenis_ayam" class="block">Jenis Ayam</label>
            <select name="jenis_ayam" class="w-full border rounded px-2 py-1" required>
                @foreach (['Broiler', 'Baby', 'Red', 'Hibro', 'Lainnya'] as $jenis)
                    <option value="{{ $jenis }}" {{ old('jenis_ayam', $pembelianAyam->jenis_ayam) == $jenis ? 'selected' : '' }}>
                        {{ $jenis }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="jumlah_kg" class="block">Jumlah (kg)</label>
            <input type="number" step="0.01" name="jumlah_kg" value="{{ old('jumlah_kg', $pembelianAyam->jumlah_kg) }}" class="w-full border rounded px-2 py-1" required>
        </div>

        <div class="mb-3">
            <label for="harga_per_kg" class="block">Harga per kg</label>
            <input type="number" step="0.01" name="harga_per_kg" value="{{ old('harga_per_kg', $pembelianAyam->harga_per_kg) }}" class="w-full border rounded px-2 py-1" required>
        </div>

        <div class="mb-3">
            <label for="keterangan" class="block">Keterangan (opsional)</label>
            <input type="text" name="keterangan" value="{{ old('keterangan', $pembelianAyam->keterangan) }}" class="w-full border rounded px-2 py-1">
        </div>

        {{-- Tombol Aksi --}}
        <div class="absolute bottom-0 left-0 right-0 flex justify-between px-2 pb-4">
            {{-- Tombol Hapus --}}
            <button type="button" onclick="confirmDelete()" class="bg-red-800 text-white px-4 py-2 rounded flex items-center gap-1">
                🗑 Hapus
            </button>

            {{-- Tombol Perbarui --}}
            <button type="submit" class="bg-green-800 text-white px-4 py-2 rounded flex items-center gap-1">
                💾 Perbarui
            </button>
        </div>
    </form>

    {{-- Form Hapus --}}
    <form id="form-delete" action="{{ route('pembelian-ayam.destroy', $pembelianAyam->id) }}" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>
</div>
@endsection

@section('scripts')
<script>
    function confirmDelete() {
        Swal.fire({
            title: 'Yakin ingin menghapus data ini?',
            text: "Data akan dihapus secara permanen.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#aaa',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('form-delete').submit();
            }
        });
    }
</script>
@endsection
