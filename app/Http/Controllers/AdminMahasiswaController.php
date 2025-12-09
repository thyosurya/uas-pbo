<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminMahasiswaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    /**
     * Store new Mahasiswa.
     * Assumption: Initial password is the student's NIM (hashed).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nim' => ['required', 'string', 'max:15', 'unique:mahasiswas,nim'],
            'nama' => ['required', 'string', 'max:100'],
            'prodi' => ['required', 'string', 'max:50'],
            'angkatan' => ['required', 'integer', 'min:2000', 'max:2100'],
            'email' => ['required', 'email', 'max:100', 'unique:mahasiswas,email'],
            'password' => ['required', 'string', 'min:6'],
        ]);
        // Hash password yang diinput admin
        $data['password'] = Hash::make($data['password']);

        Mahasiswa::create($data);

        return back()->with('status', 'Mahasiswa berhasil ditambahkan.');
    }

    /**
     * Update Mahasiswa.
     */
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'prodi' => ['required', 'string', 'max:50'],
            'angkatan' => ['required', 'integer', 'min:2000', 'max:2100'],
            'email' => ['required', 'email', 'max:100', 'unique:mahasiswas,email,' . $mahasiswa->nim . ',nim'],
        ]);

        // Jika admin mengirim password baru (opsional), update juga
        if ($request->filled('password')) {
            $request->validate([
                'password' => ['string', 'min:6']
            ]);
            $data['password'] = Hash::make($request->password);
        }

        $mahasiswa->update($data);

        return back()->with('status', 'Mahasiswa berhasil diperbarui.');
    }

    /**
     * Delete Mahasiswa.
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();
        return back()->with('status', 'Mahasiswa berhasil dihapus.');
    }
}
