@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-10">
    {{-- Tombol Kembali --}}
    <a href="{{ route('penjualan-ayam.index') }}" class="inline-block text-white bg-black px-3 py-1 rounded mb-4">
        ← Kembali 
    </a>

    <h2 class="text-xl font-bold mb-4">Edit Penjualan Ayam</h2>

    <form id="form-edit" action="{{ route('penjualan-ayam.update', $penjualanAyam->id) }}" method="POST" class="relative pb-24">
        @csrf
        @method('PUT')

        {{-- Form Fields --}}
        <div class="mb-3">
            <label for="tanggal" class="block">Tanggal</label>
            <input type="date" name="tanggal" value="{{ old('tanggal', $penjualanAyam->tanggal) }}" class="w-full border rounded px-2 py-1" required>
        </div>

        <div class="mb-3">
            <label for="pembeli" class="block">Nama Pembeli</label>
            <input type="text" name="pembeli" value="{{ old('pembeli', $penjualanAyam->pembeli) }}" class="w-full border rounded px-2 py-1" required>
        </div>

        <div class="mb-3">
            <label for="jenis" class="block">Jenis Ayam</label>
            <select name="jenis" class="w-full border rounded px-2 py-1" required>
                @foreach(['Broiler', 'Baby', 'Red', 'Hibro', 'Lainnya'] as $jenis)
                    <option value="{{ $jenis }}" {{ old('jenis', $penjualanAyam->jenis) === $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="bagian" class="block">Bagian Ayam</label>
            <select name="bagian" class="w-full border rounded px-2 py-1" required>
                @foreach(['Ayam Utuh', 'Dada', 'Paha', 'Kepala', 'Ceker', 'Jeroan'] as $bagian)
                    <option value="{{ $bagian }}" {{ old('bagian', $penjualanAyam->bagian) === $bagian ? 'selected' : '' }}>{{ $bagian }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="jumlah_kg" class="block">Jumlah (kg)</label>
            <input type="number" name="jumlah_kg" step="0.01" value="{{ old('jumlah_kg', $penjualanAyam->jumlah_kg) }}" class="w-full border rounded px-2 py-1" required>
        </div>

        <div class="mb-3">
            <label for="harga_per_kg" class="block">Harga per kg</label>
            <input type="number" name="harga_per_kg" step="0.01" value="{{ old('harga_per_kg', $penjualanAyam->harga_per_kg) }}" class="w-full border rounded px-2 py-1" required>
        </div>

        <div class="mb-3">
            <label for="keterangan" class="block">Keterangan (opsional)</label>
            <input type="text" name="keterangan" value="{{ old('keterangan', $penjualanAyam->keterangan) }}" class="w-full border rounded px-2 py-1">
        </div>

        {{-- Tombol Aksi --}}
        <div class="absolute bottom-0 left-0 right-0 flex justify-between px-2 pb-4">
            {{-- Tombol Hapus pakai JS --}}
            <button type="button" id="btn-hapus" class="bg-red-800 text-white px-4 py-2 rounded flex items-center gap-1">
                🗑 Hapus
            </button>

            {{-- Tombol Perbarui --}}
            <button type="submit" class="bg-green-800 text-white px-4 py-2 rounded flex items-center gap-1">
                💾 Perbarui
            </button>
        </div>
    </form>

    {{-- Form Hapus tersembunyi --}}
    <form id="form-hapus" action="{{ route('penjualan-ayam.destroy', $penjualanAyam->id) }}" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('btn-hapus').addEventListener('click', function () {
        Swal.fire({
            title: 'Yakin ingin menghapus data ini?',
            text: "Data akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#b91c1c',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('form-hapus').submit();
            }
        });
    });
</script>
@endsection
