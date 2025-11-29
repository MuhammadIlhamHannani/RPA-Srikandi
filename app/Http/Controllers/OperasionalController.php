<?php

namespace App\Http\Controllers;

use App\Models\Operasional;
use Illuminate\Http\Request;

class OperasionalController extends Controller
{
    public function index(Request $request)
    {
        $query = Operasional::where('user_id', auth()->id());
        $isTodayView = false;

        // Deteksi filter
        $hasTanggalFilter = $request->filled('dari') || $request->filled('sampai');
        $hasKolomFilter = $request->filled('operasional') || $request->filled('keterangan') ||
                          $request->filled('jumlah_min') || $request->filled('jumlah_max') ||
                          $request->filled('harga_min') || $request->filled('harga_max') ||
                          $request->filled('total_min') || $request->filled('total_max');

        // Jika tidak ada filter apapun → tampilkan hari ini
        if (!$hasTanggalFilter && !$hasKolomFilter) {
            $query->whereDate('tanggal', today());
            $isTodayView = true;
        }

        // Jika hanya isi filter kolom → tetap hari ini
        if ($hasKolomFilter && !$hasTanggalFilter) {
            $query->whereDate('tanggal', today());
            $isTodayView = true;
        }

        // Filter tanggal
        if ($request->filled('dari')) {
            $query->whereDate('tanggal', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('tanggal', '<=', $request->sampai);
        }

        // Filter kolom lainnya
        if ($request->filled('operasional')) {
            $query->where('operasional', 'like', '%' . $request->operasional . '%');
        }

        if ($request->filled('keterangan')) {
            $query->where('keterangan', 'like', '%' . $request->keterangan . '%');
        }

        if ($request->filled('jumlah_min')) {
            $query->where('jumlah', '>=', $request->jumlah_min);
        }

        if ($request->filled('jumlah_max')) {
            $query->where('jumlah', '<=', $request->jumlah_max);
        }

        if ($request->filled('harga_min')) {
            $query->where('harga_per_unit', '>=', $request->harga_min);
        }

        if ($request->filled('harga_max')) {
            $query->where('harga_per_unit', '<=', $request->harga_max);
        }

        if ($request->filled('total_min')) {
            $query->where('total_biaya', '>=', $request->total_min);
        }

        if ($request->filled('total_max')) {
            $query->where('total_biaya', '<=', $request->total_max);
        }

        $sort = $request->get('sort');
    $direction = $request->get('direction', 'asc');
    $allowedSorts = ['tanggal', 'operasional', 'keterangan', 'jumlah', 'harga_per_unit', 'total_biaya'];

    if (in_array($sort, $allowedSorts)) {
        $query->orderBy($sort, $direction);
    } else {
        $query->orderBy('tanggal', 'desc'); // default
    }

        $data = $query->orderBy('tanggal', 'desc')->get();

        return view('operasional.index', compact('data', 'isTodayView'));
    }

    public function create()
    {
        return view('operasional.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'operasional' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'harga_per_unit' => 'required|numeric|min:0',
        ]);

        $validated['total_biaya'] = $validated['jumlah'] * $validated['harga_per_unit'];
        $validated['user_id'] = auth()->id();
        Operasional::create($validated);

        return redirect()->route('operasional.index')->with('success', 'Data operasional berhasil disimpan!');
    }

    public function edit(Operasional $operasional)
    {
        return view('operasional.edit', compact('operasional'));
    }

    public function update(Request $request, Operasional $operasional)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'operasional' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'harga_per_unit' => 'required|numeric|min:0',
        ]);

        $validated['total_biaya'] = $validated['jumlah'] * $validated['harga_per_unit'];

        $operasional->update($validated);

        return redirect()->route('operasional.index')->with('success', 'Data operasional berhasil diperbarui!');
    }

    public function destroy(Operasional $operasional)
    {
        
        $operasional->delete();

         return redirect()->route('operasional.index')->with('success', 'Data berhasil dihapus.');
    }
}
