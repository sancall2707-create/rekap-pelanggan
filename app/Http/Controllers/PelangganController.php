<?php

namespace App\Http\Controllers;

use App\Exports\PelangganTemplateExport;
use App\Imports\PelangganImport;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $query = Pelanggan::with('creator');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nama_pelanggan', 'like', "%$s%")
                    ->orWhere('kode_pelanggan', 'like', "%$s%")
                    ->orWhere('email', 'like', "%$s%")
                    ->orWhere('nomor_telepon', 'like', "%$s%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status_pelanggan', $request->status);
        }

        $perPage = in_array($request->per_page, [10, 25, 50]) ? $request->per_page : 10;
        $pelanggan = $query->latest()->paginate($perPage)->withQueryString();

        $role = Auth::user()->role;
        return view("$role.pelanggan.index", compact('pelanggan'));
    }

    public function create()
    {
        $kode = Pelanggan::generateKode();
        return view('admin.pelanggan.create', compact('kode'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'alamat' => 'required|string',
            'nomor_telepon' => 'required|digits_between:10,15',
            'email' => 'required|email|unique:pelanggan,email',
            'status_pelanggan' => 'required|in:Aktif,Tidak Aktif',
        ], [
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'nama_pelanggan.max' => 'Nama pelanggan maksimal 100 karakter.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'alamat.required' => 'Alamat wajib diisi.',
            'nomor_telepon.required' => 'Nomor telepon wajib diisi.',
            'nomor_telepon.digits_between' => 'Nomor telepon harus antara 10-15 digit.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
        ]);

        Pelanggan::create([
            'kode_pelanggan' => Pelanggan::generateKode(),
            'nama_pelanggan' => $request->nama_pelanggan,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'nomor_telepon' => $request->nomor_telepon,
            'email' => $request->email,
            'status_pelanggan' => $request->status_pelanggan,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $pelanggan = Pelanggan::with(['rekapitulasi' => function ($q) {
            $q->latest();
        }, 'creator'])->findOrFail($id);

        $role = Auth::user()->role;
        return view("$role.pelanggan.show", compact('pelanggan'));
    }

    public function edit(string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        return view('admin.pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'alamat' => 'required|string',
            'nomor_telepon' => 'required|digits_between:10,15',
            'email' => ['required', 'email', Rule::unique('pelanggan', 'email')->ignore($pelanggan->id)],
            'status_pelanggan' => 'required|in:Aktif,Tidak Aktif',
        ], [
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'nomor_telepon.digits_between' => 'Nomor telepon harus antara 10-15 digit.',
            'email.unique' => 'Email sudah digunakan pelanggan lain.',
        ]);

        $pelanggan->update($request->only([
            'nama_pelanggan', 'jenis_kelamin', 'alamat',
            'nomor_telepon', 'email', 'status_pelanggan',
        ]));

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $pelanggan = Pelanggan::withCount('rekapitulasi')->findOrFail($id);

        if ($pelanggan->rekapitulasi_count > 0) {
            return redirect()->route('admin.pelanggan.index')
                ->with('warning', 'Pelanggan memiliki data rekapitulasi. Hapus rekapitulasi terlebih dahulu.');
        }

        $pelanggan->delete();

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Data pelanggan berhasil dihapus.');
    }

    public function importForm()
    {
        return view('admin.pelanggan.import');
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

        $import = new PelangganImport(Auth::id());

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
            $imported = $import->getRowCount() - $failures->count();
            return redirect()->route('admin.pelanggan.index')
                ->with('import_errors', $errors)
                ->with('warning', "$imported data berhasil diimpor, {$failures->count()} baris dilewati karena error.");
        }

        $count = $import->getRowCount();
        return redirect()->route('admin.pelanggan.index')
            ->with('success', "$count data pelanggan berhasil diimpor.");
    }

    public function downloadTemplate()
    {
        return Excel::download(new PelangganTemplateExport, 'template_pelanggan.xlsx');
    }
}
