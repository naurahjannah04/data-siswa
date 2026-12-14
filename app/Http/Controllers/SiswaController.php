<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    // Menampilkan daftar siswa dan pencarian
    public function index(Request $request)
    {
        $cari = $request->cari;

        $siswas = Siswa::where('nama_lengkap', 'like', "%$cari%")
            ->orWhere('nomor_induk', 'like', "%$cari%")
            ->get();

        return view('siswa.index', compact('siswas'));
    }

    // Menampilkan form tambah
    public function create()
    {
        return view('siswa.create');
    }

    // Menyimpan data siswa
    public function store(Request $request)
    {
        $request->validate([
            'nomor_induk' => 'required|unique:siswas,nomor_induk',
            'nama_lengkap' => 'required',
            'jenis_kelamin' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            'nomor_telepon' => 'required',
            'email' => 'required|email'
        ]);

        Siswa::create($request->all());

        return redirect('/siswa')->with('pesan', 'Data berhasil ditambahkan!');
    }

    // Menampilkan detail siswa
    public function show($id)
    {
        $siswa = Siswa::findOrFail($id);

        return view('siswa.show', compact('siswa'));
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);

        return view('siswa.edit', compact('siswa'));
    }

    // Mengubah data siswa
    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'nomor_induk' => 'required|unique:siswas,nomor_induk,' . $id,
            'nama_lengkap' => 'required',
            'jenis_kelamin' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            'nomor_telepon' => 'required',
            'email' => 'required|email'
        ]);

        $siswa->update($request->all());

        return redirect('/siswa')->with('pesan', 'Data berhasil diubah!');
    }

    // Menghapus data siswa
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect('/siswa')->with('pesan', 'Data berhasil dihapus!');
    }
}