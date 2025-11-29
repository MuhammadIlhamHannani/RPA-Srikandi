@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-10">
    {{-- Tombol Kembali --}}
    <a href="{{ route('operasional.index') }}" class="inline-block bg-black text-white px-4 py-2 rounded mb-4">
        ← Kembali
    </a>

    <h2 class="text-xl font-bold mb-4">Edit Biaya Operasional</h2>

    <form id="form-operasional" action="{{ route('operasional.update', $operasional->id) }}" method="POST" class="relative pb-24">
        @csrf
        @method('PUT')

        {{-- Form Fields --}}
        <div class="mb-3">
            <label for="tanggal" class="block">Tanggal</label>
            <input type="date" name="tanggal" value="{{ old('tanggal', $operasional->tanggal) }}" class="w-full border rounded px-2 py-1" required>
        </div>

        <div class="mb-3">
            <label for="operasional" class="block">Jenis Operasional</label>
            <input type="text" name="operasional" value="{{ old('operasional', $operasional->operasional) }}" class="w-full border rounded px-2 py-1" required>
        </div>

        <div class="mb-3">
            <label for="keterangan" class="block">Keterangan (opsional)</label>
            <input type="text" name="keterangan" value="{{ old('keterangan', $operasional->keterangan) }}" class="w-full border rounded px-2 py-1">
        </div>

        <div class="mb-3">
            <label for="jumlah" class="block">Jumlah Unit</label>
            <input type="number" name="jumlah" value="{{ old('jumlah', $operasional->jumlah) }}" class="w-full border rounded px-2 py-1" required>
        </div>

        <div class="mb-3">
            <label for="harga_per_unit" class="block">Harga per Unit</label>
            <input type="number" name="harga_per_unit" value="{{ old('harga_per_unit', $operasional->harga_per_unit) }}" class="w-full border rounded px-2 py-1" required>
        </div>

        {{-- Tombol Aksi --}}
        <div class="absolute bottom-0 left-0 right-0 flex justify-between px-2 pb-4">
            {{-- Tombol Hapus --}}
            <button type="button" class="bg-red-800 text-white px-4 py-2 rounded flex items-center gap-1" onclick="confirmDelete()">
                🗑 Hapus
            </button>

            {{-- Tombol Perbarui --}}
            <button type="submit" class="bg-green-800 text-white px-4 py-2 rounded flex items-center gap-1">
                💾 Perbarui
            </button>
        </div>
    </form>

    {{-- Form untuk hapus --}}
    <form id="form-delete" action="{{ route('operasional.destroy', $operasional->id) }}" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
</div>
@endsection

@section('scripts')
<script>
function confirmDelete() {
    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: "Data akan dihapus secara permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#b91c1c',
        cancelButtonColor: '#6b7280',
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
