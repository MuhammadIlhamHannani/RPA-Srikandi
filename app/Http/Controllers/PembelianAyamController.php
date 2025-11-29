<?php

namespace App\Http\Controllers;

use App\Models\PembelianAyam;
use Illuminate\Http\Request;

class PembelianAyamController extends Controller
{
    public function index(Request $request)
    {
        $query = PembelianAyam::where('user_id', auth()->id());

        // Filter tanggal
        $tanggalDiisi = $request->filled('dari') || $request->filled('sampai');

        if ($request->filled('dari')) {
            $query->whereDate('tanggal', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('tanggal', '<=', $request->sampai);
        }

        // Default tampilkan hari ini
        $isTodayView = false;
        if (!$tanggalDiisi) {
            $query->whereDate('tanggal', now()->toDateString());
            $isTodayView = true;
        }

        // Filter kolom lainnya
        if ($request->filled('asal_ayam')) {
            $query->where('asal_ayam', 'like', '%' . $request->asal_ayam . '%');
        }

        if ($request->filled('jenis_ayam')) {
            $query->where('jenis_ayam', $request->jenis_ayam);
        }

        if (is_numeric($request->jumlah_min)) {
            $query->where('jumlah_kg', '>=', floatval($request->jumlah_min));
        }

        if (is_numeric($request->jumlah_max)) {
            $query->where('jumlah_kg', '<=', floatval($request->jumlah_max));
        }

        if (is_numeric($request->harga_min)) {
            $query->where('harga_per_kg', '>=', floatval($request->harga_min));
        }

        if (is_numeric($request->harga_max)) {
            $query->where('harga_per_kg', '<=', floatval($request->harga_max));
        }

        if (is_numeric($request->total_min)) {
            $query->where('total_pembelian', '>=', floatval($request->total_min));
        }

        if (is_numeric($request->total_max)) {
            $query->where('total_pembelian', '<=', floatval($request->total_max));
        }

        if ($request->filled('keterangan')) {
            $query->where('keterangan', 'like', '%' . $request->keterangan . '%');
        }

        $sort = $request->get('sort');
$direction = $request->get('direction', 'asc');

$allowedSorts = [
    'tanggal', 'asal_ayam', 'jenis_ayam',
    'jumlah_kg', 'harga_per_kg', 'total_pembelian', 'keterangan'
];

if (in_array($sort, $allowedSorts)) {
    $query->orderBy($sort, $direction);
} else {
    $query->orderBy('tanggal', 'desc');
}

        $data = $query->orderBy('tanggal', 'desc')->paginate(15)->withQueryString();

        return view('pembelian_ayam.index', compact('data', 'isTodayView'));
    }

    public function create()
    {
        return view('pembelian_ayam.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'asal_ayam' => 'required|string|max:100',
            'jenis_ayam' => 'required|string|max:50',
            'jumlah_kg' => 'required|numeric|min:0.01',
            'harga_per_kg' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $validated['total_pembelian'] = $validated['jumlah_kg'] * $validated['harga_per_kg'];
        $validated['user_id'] = auth()->id();

        PembelianAyam::create($validated);

        return redirect()->route('pembelian-ayam.index')->with('success', 'Data pembelian ayam berhasil disimpan!');
    }

    public function edit(PembelianAyam $pembelianAyam)
    {
        abort_if($pembelianAyam->user_id !== auth()->id(), 403);
        return view('pembelian_ayam.edit', compact('pembelianAyam'));
    }

    public function update(Request $request, PembelianAyam $pembelianAyam)
    {
        abort_if($pembelianAyam->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'asal_ayam' => 'required|string|max:100',
            'jenis_ayam' => 'required|string|max:50',
            'jumlah_kg' => 'required|numeric|min:0.01',
            'harga_per_kg' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $validated['total_pembelian'] = $validated['jumlah_kg'] * $validated['harga_per_kg'];
        $validated['user_id'] = auth()->id();

        $pembelianAyam->update($validated);

        return redirect()->route('pembelian-ayam.index')->with('success', 'Data pembelian ayam berhasil diupdate!');
    }

    public function destroy(PembelianAyam $pembelianAyam)
    {
        abort_if($pembelianAyam->user_id !== auth()->id(), 403);
        $pembelianAyam->delete();

        return redirect()->route('pembelian-ayam.index')->with('success', 'Data pembelian ayam berhasil dihapus!');
    }
}
