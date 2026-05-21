<?php

namespace App\Http\Controllers;

use App\Exports\RekapitulasiTemplateExport;
use App\Imports\RekapitulasiImport;
use App\Models\Pelanggan;
use App\Models\Rekapitulasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class RekapitulasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Rekapitulasi::with('pelanggan');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('pelanggan', fn($q) => $q->where('nama_pelanggan', 'like', "%$s%"))
                ->orWhere('keterangan', 'like', "%$s%");
        }

        if ($request->filled('bulan')) {
            $query->where('periode_bulan', $request->bulan);
        }

        if ($request->filled('tahun')) {
            $query->where('periode_tahun', $request->tahun);
        }

        if ($request->filled('pelanggan')) {
            $query->whereHas('pelanggan', fn($q) => $q->where('nama_pelanggan', 'like', '%' . $request->pelanggan . '%'));
        }

        $perPage = in_array($request->per_page, [10, 25, 50]) ? $request->per_page : 10;
        $rekapitulasi = $query->latest()->paginate($perPage)->withQueryString();

        $role = Auth::user()->role;
        return view("$role.rekapitulasi.index", compact('rekapitulasi'));
    }

    public function create()
    {
        $pelanggan = Pelanggan::where('status_pelanggan', 'Aktif')->orderBy('nama_pelanggan')->get();
        $tahunList = range(now()->year, now()->year - 5);
        return view('admin.rekapitulasi.create', compact('pelanggan', 'tahunList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id',
            'jumlah_transaksi' => 'required|integer|min:1',
            'total_nilai' => 'nullable|numeric|min:0',
            'keterangan' => 'nullable|string|max:500',
            'tanggal_rekap' => 'required|date|before_or_equal:today',
            'periode_bulan' => 'required|integer|between:1,12',
            'periode_tahun' => 'required|integer|min:2000',
        ], [
            'id_pelanggan.required' => 'Pelanggan wajib dipilih.',
            'id_pelanggan.exists' => 'Pelanggan tidak ditemukan.',
            'jumlah_transaksi.required' => 'Jumlah transaksi wajib diisi.',
            'jumlah_transaksi.min' => 'Jumlah transaksi minimal 1.',
            'tanggal_rekap.before_or_equal' => 'Tanggal rekap tidak boleh masa depan.',
            'periode_bulan.between' => 'Periode bulan harus antara 1-12.',
        ]);

        Rekapitulasi::create([
            'id_pelanggan' => $request->id_pelanggan,
            'jumlah_transaksi' => $request->jumlah_transaksi,
            'total_nilai' => $request->total_nilai,
            'keterangan' => $request->keterangan,
            'tanggal_rekap' => $request->tanggal_rekap,
            'periode_bulan' => $request->periode_bulan,
            'periode_tahun' => $request->periode_tahun,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.rekapitulasi.index')
            ->with('success', 'Data rekapitulasi berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $rekap = Rekapitulasi::findOrFail($id);
        $tahunList = range(now()->year, now()->year - 5);
        return view('admin.rekapitulasi.edit', compact('rekap', 'tahunList'));
    }

    public function update(Request $request, string $id)
    {
        $rekap = Rekapitulasi::findOrFail($id);

        $request->validate([
            'jumlah_transaksi' => 'required|integer|min:1',
            'total_nilai' => 'nullable|numeric|min:0',
            'keterangan' => 'nullable|string|max:500',
            'tanggal_rekap' => 'required|date|before_or_equal:today',
            'periode_bulan' => 'required|integer|between:1,12',
            'periode_tahun' => 'required|integer|min:2000',
        ]);

        $rekap->update($request->only([
            'jumlah_transaksi', 'total_nilai', 'keterangan',
            'tanggal_rekap', 'periode_bulan', 'periode_tahun',
        ]));

        return redirect()->route('admin.rekapitulasi.index')
            ->with('success', 'Data rekapitulasi berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $rekap = Rekapitulasi::findOrFail($id);
        $rekap->delete();

        return redirect()->route('admin.rekapitulasi.index')
            ->with('success', 'Data rekapitulasi berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ], [
            'file.required' => 'File wajib dipilih.',
            'file.mimes'    => 'Format file harus xlsx, xls, atau csv.',
            'file.max'      => 'Ukuran file maksimal 5 MB.',
        ]);

        $import = new RekapitulasiImport(Auth::id());

        try {
            $import->import($request->file('file'));
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $errors = collect($e->failures())->map(
                fn($f) => "Baris {$f->row()}: " . implode(', ', $f->errors())
            )->toArray();
            return back()->with('import_errors', $errors)
                         ->with('error', 'Import gagal karena ada kesalahan validasi.');
        }

        $failures = $import->failures();

        if ($failures->isNotEmpty()) {
            $errors = $failures->map(
                fn($f) => "Baris {$f->row()} ({$f->attribute()}): " . implode(', ', $f->errors())
            )->toArray();
            return redirect()->route('admin.rekapitulasi.index')
                ->with('import_errors', $errors)
                ->with('warning', "{$failures->count()} baris dilewati karena error. Sisanya berhasil diimpor.");
        }

        return redirect()->route('admin.rekapitulasi.index')
            ->with('success', 'Data rekapitulasi berhasil diimpor.');
    }

    public function downloadTemplate()
    {
        return Excel::download(new RekapitulasiTemplateExport, 'template_rekapitulasi.xlsx');
    }
}
