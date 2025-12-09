<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;
use Illuminate\Http\Request;

class AdminPrestasiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    /**
     * Store a newly created Prestasi.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nim' => ['required', 'exists:mahasiswas,nim'],
            'nama_lomba' => ['required', 'string', 'max:255'],
            'tingkat' => ['required', 'in:Lokal,Universitas,Nasional,Internasional'],
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ]);

        // Handle foto upload
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/prestasi'), $filename);
            $data['foto'] = 'images/prestasi/' . $filename;
        }

        Prestasi::create($data);

        return back()->with('status', 'Prestasi berhasil ditambahkan.');
    }

    /**
     * Update an existing Prestasi.
     */
    public function update(Request $request, Prestasi $prestasi)
    {
        $data = $request->validate([
            'nim' => ['required', 'exists:mahasiswas,nim'],
            'nama_lomba' => ['required', 'string', 'max:255'],
            'tingkat' => ['required', 'in:Lokal,Universitas,Nasional,Internasional'],
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ]);

        // Handle foto upload
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($prestasi->foto && file_exists(public_path($prestasi->foto))) {
                unlink(public_path($prestasi->foto));
            }

            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/prestasi'), $filename);
            $data['foto'] = 'images/prestasi/' . $filename;
        }

        $prestasi->update($data);

        return back()->with('status', 'Prestasi berhasil diperbarui.');
    }

    /**
     * Delete a Prestasi.
     */
    public function destroy(Prestasi $prestasi)
    {
        // Hapus foto jika ada
        if ($prestasi->foto && file_exists(public_path($prestasi->foto))) {
            unlink(public_path($prestasi->foto));
        }

        $prestasi->delete();
        return back()->with('status', 'Prestasi berhasil dihapus.');
    }
}
